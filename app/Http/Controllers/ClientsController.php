<?php

namespace App\Http\Controllers;

use App\Models\Clients;
use Illuminate\Http\Request;

class ClientsController extends Controller
{

    public function index()
    {
        $clients = Clients::all();
        return view('clients.index', compact('clients'));
    }


    public function create()
    {
        return view('clients.create');
    }


    public function store(Request $request)
    {

        // ✅ Validation + regex
        $validated = $request->validate([

            'nom' => [
                'required',
                'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-]{2,50}$/'
            ],

            'prenom' => [
                'required',
                'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-]{2,50}$/'
            ],

            'email' => [
                'required',
                'email',
                'unique:clients,email'
            ],

            'telephone' => [
                'required',
                'regex:/^(?:\+212|0)[5-7]\d{8}$/'
            ],

            'adresse' => [
                'required',
                'string',
                'min:5',
                'max:255'
            ]

        ]);


        Clients::create($validated);


        return redirect()->route('clients.index')
                ->with('success','Client ajouté avec succès');

    }



    public function show(Clients $client)
    {
        return view('clients.show', compact('client'));
    }



    public function edit(Clients $client)
    {
        return view('clients.edit', compact('client'));
    }



    public function update(Request $request, Clients $client)
    {

        // ✅ Same validation with exception for current email
        $validated = $request->validate([

            'nom' => [
                'required',
                'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-]{2,50}$/'
            ],

            'prenom' => [
                'required',
                'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-]{2,50}$/'
            ],

            'email' => [
                'required',
                'email',
                'unique:clients,email,' . $client->id
            ],

            'telephone' => [
                'required',
                'regex:/^(?:\+212|0)[5-7]\d{8}$/'
            ],

            'adresse' => [
                'required',
                'string',
                'min:5',
                'max:255'
            ]

        ]);


        $client->update($validated);


        return redirect()->route('clients.index')
                ->with('success','Client modifié avec succès');

    }



    public function destroy(Clients $client)
    {

        // Optional protection: prevent deleting client used in facture
        if($client->invoices()->exists()){

            return redirect()->route('clients.index')
                    ->with('error','Impossible de supprimer ce client (lié à une facture)');
        }


        $client->delete();


        return redirect()->route('clients.index')
                ->with('success','Client supprimé avec succès');

    }

}