<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Clients;
use App\Models\Produits;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;

class FacturesController extends Controller
{
    public function sendEmail($id)
    {
        $facture = Invoice::with(['client', 'produits'])->findOrFail($id);
        
        // Generate PDF
        $pdf = Pdf::loadView('factures.pdf', ['facture' => $facture]);
        $pdfData = $pdf->output();

        if (!$facture->client) {
            return back()->with('error', 'Impossible d\'envoyer l\'email : aucun client n\'est associé à cette facture.');
        }

        // Send Email
        Mail::to($facture->client->email)->send(new InvoiceMail($facture, $pdfData));

        // Update status to 'Envoyée' if it was 'Brouillon'
        if ($facture->status == 'Brouillon') {
            $facture->update(['status' => 'Envoyée']);
        }

        return back()->with('success', 'Facture envoyée avec succès par email à ' . $facture->client->email);
    }

    public function downloadPDF($id)
    {
        $facture = Invoice::with(['client', 'produits'])->findOrFail($id);
        
        $pdf = Pdf::loadView('factures.pdf', compact('facture'));
        
        return $pdf->download('facture-' . $facture->numero . '.pdf');
    }

    public function index()
    {
        // Use Invoice model and eager load client and produits (plural)
        $factures = Invoice::with(['client', 'produits'])->latest()->get();
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $clients = Clients::all();
        $produits = Produits::all();

        return view('factures.create', compact('clients', 'produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'numero' => 'required|unique:invoices,numero',
            'date_facture' => 'required|date',
            'status' => 'nullable|string|in:Brouillon,Envoyée,Payée,Annulée',
            'items' => 'required|array|min:1',
            'items.*.produit_id' => 'required|exists:produits,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.prix_unitaire' => 'required|numeric|min:0',
            'items.*.remise' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create the Invoice header
            $invoice = Invoice::create([
                'client_id' => $request->client_id,
                'numero' => $request->numero,
                'date_facture' => $request->date_facture,
                'status' => $request->status ?? 'Brouillon',
                'remise_pourcentage' => 0, // Global discount is now 0 as we use per-product
                'total_ht' => 0,
                'montant_remise' => 0,
                'total_ht_net' => 0,
                'total_tva' => 0,
                'total_ttc' => 0,
            ]);

            $totalHT = 0;
            $totalRemise = 0;

            // 2. Attach products to the pivot table
            foreach ($request->items as $item) {
                $remise = $item['remise'] ?? 0;
                $rowBrut = $item['quantity'] * $item['prix_unitaire'];
                $rowRemise = $rowBrut * ($remise / 100);

                $invoice->produits()->attach($item['produit_id'], [
                    'quantity' => $item['quantity'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'remise' => $remise,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $totalHT += $rowBrut;
                $totalRemise += $rowRemise;
            }

            // 3. Update totals on the header
            $totalHTNet = $totalHT - $totalRemise;
            $totalTVA = $totalHTNet * 0.20; // 20% TVA
            $totalTTC = $totalHTNet + $totalTVA;

            $invoice->update([
                'total_ht' => $totalHT,
                'montant_remise' => $totalRemise,
                'total_ht_net' => $totalHTNet,
                'total_tva' => $totalTVA,
                'total_ttc' => $totalTTC,
            ]);

            DB::commit();

            return redirect()->route('factures.index')
                ->with('success', 'Facture #' . $invoice->numero . ' créée avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $facture = Invoice::with(['client', 'produits'])->findOrFail($id);
        return view('factures.show', ['factures' => $facture]); // Keeping variable name 'factures' for view compatibility
    }

    public function edit($id)
    {
        $facture = Invoice::with('produits')->findOrFail($id);
        $clients = Clients::all();
        $produits = Produits::all();

        return view('factures.edit', [
            'factures' => $facture,
            'clients' => $clients,
            'produits' => $produits
        ]);
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'numero' => 'required|unique:invoices,numero,' . $id,
            'date_facture' => 'required|date',
            'status' => 'required|string|in:Brouillon,Envoyée,Payée,Annulée',
            'items' => 'required|array|min:1',
            'items.*.produit_id' => 'required|exists:produits,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.prix_unitaire' => 'required|numeric|min:0',
            'items.*.remise' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            // 1. Update header
            $invoice->update([
                'client_id' => $request->client_id,
                'numero' => $request->numero,
                'date_facture' => $request->date_facture,
                'status' => $request->status,
                'remise_pourcentage' => 0, // Reset global discount
            ]);

            // 2. Sync products (many-to-many update)
            $syncData = [];
            $totalHT = 0;
            $totalRemise = 0;

            foreach ($request->items as $item) {
                $remise = $item['remise'] ?? 0;
                $rowBrut = $item['quantity'] * $item['prix_unitaire'];
                $rowRemise = $rowBrut * ($remise / 100);

                $syncData[$item['produit_id']] = [
                    'quantity' => $item['quantity'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'remise' => $remise,
                    'updated_at' => now(),
                ];

                $totalHT += $rowBrut;
                $totalRemise += $rowRemise;
            }

            $invoice->produits()->sync($syncData);

            // 3. Update totals
            $totalHTNet = $totalHT - $totalRemise;
            $totalTVA = $totalHTNet * 0.20;
            $totalTTC = $totalHTNet + $totalTVA;

            $invoice->update([
                'total_ht' => $totalHT,
                'montant_remise' => $totalRemise,
                'total_ht_net' => $totalHTNet,
                'total_tva' => $totalTVA,
                'total_ttc' => $totalTTC,
            ]);

            DB::commit();

            return redirect()->route('factures.index')
                ->with('success', 'Facture mise à jour avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->route('factures.index')
            ->with('success', 'Facture supprimée');
    }
}