@extends('layouts.app')

@section('title', 'Facture #' . $factures->numero)

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('factures.index') }}" class="text-slate-400 hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Facture <span class="text-indigo-600">#{{ $factures->numero }}</span></h1>
                @php
                    $statusClasses = [
                        'Brouillon' => 'bg-slate-100 text-slate-600',
                        'Envoyée' => 'bg-indigo-100 text-indigo-600 border-indigo-200',
                        'Payée' => 'bg-emerald-100 text-emerald-600 border-emerald-200',
                        'Annulée' => 'bg-rose-100 text-rose-600 border-rose-200',
                    ];
                    $class = $statusClasses[$factures->status] ?? 'bg-slate-100 text-slate-600';
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $class }}">
                    {{ $factures->status }}
                </span>
            </div>
            <p class="text-sm text-slate-500 font-medium ml-8">Détails complets et récapitulatif des articles.</p>
        </div>
        <div class="flex gap-3 ml-8 md:ml-0">
            <button onclick="window.print()" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-all">
                <svg class="-ml-1 mr-2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Imprimer
            </button>
            <a href="{{ route('factures.pdf', $factures->id) }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800 transition-all">
                <svg class="-ml-1 mr-2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                PDF
            </a>
            <a href="{{ route('factures.send-email', $factures->id) }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-200 hover:bg-emerald-500 transition-all">
                <svg class="-ml-1 mr-2 h-4 w-4 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Envoyer par Mail
            </a>
            <a href="{{ route('factures.edit', $factures->id) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-500 transition-all">
                Modifier
            </a>
        </div>
    </div>

    <div id="invoice-card" class="bg-white shadow-2xl shadow-slate-200/50 rounded-[2rem] overflow-hidden border border-slate-100 mb-10 print:shadow-none print:border-none">
        <!-- Brand Header -->
        <div class="bg-slate-900 p-12 text-white flex justify-between items-start">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-indigo-500 rounded-2xl flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-indigo-500/20">G</div>
                    <span class="text-3xl font-black italic tracking-tighter">GenFacture</span>
                </div>
                <div class="text-slate-400 space-y-1 text-sm">
                    <p class="font-bold text-white">GENFACTURE SOLUTIONS SARL</p>
                    <p>Technopark, Boulevard Dammam</p>
                    <p>Casablanca, 20150, Maroc</p>
                    <p>ICE: 001548796000054</p>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-6xl font-black text-indigo-500 mb-4 opacity-50 uppercase tracking-tighter">Facture</h2>
                <div class="space-y-1 text-sm">
                    <p class="text-slate-400 font-medium">Référence : <span class="text-white font-bold">{{ $factures->numero }}</span></p>
                    <p class="text-slate-400 font-medium">Date d'émission : <span class="text-white font-bold">{{ \Carbon\Carbon::parse($factures->date_facture)->format('d F Y') }}</span></p>
                </div>
            </div>
        </div>

        <div class="p-12">
            <!-- Client Info -->
            <div class="grid grid-cols-2 gap-12 mb-16">
                <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Destinataire</h3>
                    <div class="text-slate-900">
                        <p class="text-2xl font-black mb-2">{{ $factures->client->nom }} {{ $factures->client->prenom }}</p>
                        <div class="space-y-1 text-slate-600 font-medium">
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $factures->client->adresse }}
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                {{ $factures->client->email }}
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-3.28a1 1 0 01-.948-.684l-1.498-4.493a1 1 0 01.502-1.21l2.257-1.13a11.042 11.042 0 00-5.516-5.516l-1.13 2.257a1 1 0 01-1.21.502l-4.493-1.498a1 1 0 01-.684-.949V5z"></path></svg>
                                {{ $factures->client->telephone }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-12">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b-2 border-slate-900">
                            <th class="py-4 text-left text-xs font-black text-slate-900 uppercase tracking-widest">Désignation</th>
                            <th class="px-4 py-4 text-center text-xs font-black text-slate-900 uppercase tracking-widest w-24">Qté</th>
                            <th class="px-4 py-4 text-right text-xs font-black text-slate-900 uppercase tracking-widest w-32">Prix Unit.</th>
                            <th class="px-4 py-4 text-center text-xs font-black text-slate-900 uppercase tracking-widest w-24">Remise</th>
                            <th class="py-4 text-right text-xs font-black text-slate-900 uppercase tracking-widest w-40">Total Net HT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($factures->produits as $produit)
                        <tr>
                            <td class="py-6">
                                <p class="text-slate-900 font-bold text-lg">{{ $produit->nom }}</p>
                                <p class="text-xs text-slate-400 mt-1 uppercase font-bold">{{ $produit->description }}</p>
                            </td>
                            <td class="px-4 py-6 text-center tabular-nums font-bold text-slate-600 text-lg">
                                {{ $produit->pivot->quantity }}
                            </td>
                            <td class="px-4 py-6 text-right tabular-nums font-bold text-slate-600 text-lg">
                                {{ number_format($produit->pivot->prix_unitaire, 2) }} DH
                            </td>
                            <td class="px-4 py-6 text-center">
                                @if($produit->pivot->remise > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-black bg-rose-100 text-rose-600">
                                        -{{ number_format($produit->pivot->remise, 1) }}%
                                    </span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-6 text-right tabular-nums font-black text-slate-900 text-lg">
                                @php
                                    $rowBrut = $produit->pivot->quantity * $produit->pivot->prix_unitaire;
                                    $rowNet = $rowBrut * (1 - ($produit->pivot->remise ?? 0) / 100);
                                @endphp
                                {{ number_format($rowNet, 2) }} DH
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="flex justify-end pt-8 border-t-4 border-slate-900">
                <div class="w-full max-w-md space-y-4">
                    <div class="flex justify-between items-center px-4">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Total Brut</span>
                        <span class="text-xl font-bold text-slate-900 tabular-nums">{{ number_format($factures->total_ht, 2) }} DH</span>
                    </div>
                    @if($factures->montant_remise > 0)
                    <div class="flex justify-between items-center px-4 text-rose-600">
                        <span class="text-sm font-bold uppercase tracking-widest">Total Remises</span>
                        <span class="text-xl font-bold tabular-nums">-{{ number_format($factures->montant_remise, 2) }} DH</span>
                    </div>
                    <div class="flex justify-between items-center px-4">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Total Net HT</span>
                        <span class="text-xl font-black text-slate-900 tabular-nums">{{ number_format($factures->total_ht_net, 2) }} DH</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center px-4">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">TVA (20%)</span>
                        <span class="text-xl font-bold text-slate-900 tabular-nums">{{ number_format($factures->total_tva, 2) }} DH</span>
                    </div>
                    <div class="bg-indigo-600 rounded-2xl p-6 flex justify-between items-center text-white shadow-xl shadow-indigo-200">
                        <span class="text-lg font-black uppercase tracking-widest">Net à Payer</span>
                        <span class="text-4xl font-black tabular-nums">{{ number_format($factures->total_ttc, 2) }} DH</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Footer -->
        <div class="bg-slate-50 p-12 border-t border-slate-100 grid grid-cols-3 gap-8">
            <div class="col-span-2">
                <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4">Conditions de règlement</h4>
                <p class="text-sm text-slate-500 leading-relaxed italic">
                    Le paiement doit être effectué dans un délai de 30 jours à compter de la date d'émission de la facture. 
                    Pénalités de retard : 10% du montant total par mois de retard commencé.
                    Virement bancaire : BMCE BANK - RIB 007 780 0012345678901234 56.
                </p>
            </div>
            <div class="text-right flex flex-col justify-end">
                <div class="border-t-2 border-indigo-600 pt-4 inline-block ml-auto">
                    <p class="text-xs font-black text-indigo-600 uppercase tracking-[0.3em]">Signature & Cachet</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, button, a, .flex-col.md\:flex-row { display: none !important; }
    body { background-color: white !important; padding: 0 !important; }
    .max-w-5xl { max-width: 100% !important; margin: 0 !important; }
    #invoice-card { box-shadow: none !important; border: 1px solid #eee !important; border-radius: 0 !important; }
    .bg-slate-900 { background-color: #0f172a !important; -webkit-print-color-adjust: exact; }
    .bg-indigo-600 { background-color: #4f46e5 !important; -webkit-print-color-adjust: exact; }
    .text-indigo-500 { color: #6366f1 !important; -webkit-print-color-adjust: exact; }
}
</style>
@endsection
