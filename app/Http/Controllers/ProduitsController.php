<?php

namespace App\Http\Controllers;

use App\Models\Produits;
use Illuminate\Http\Request;

class ProduitsController extends Controller
{

    public function index()
    {
        $produits = Produits::all();
        return view('produits.index', compact('produits'));
    }


    public function create()
    {
        return view('produits.create');
    }


    public function store(Request $request)
    {

        // ✅ Validation + regex
        $validated = $request->validate([

            'nom' => [
                'required',
                'regex:/^[A-Za-z0-9\s\-]{2,100}$/',
                'unique:produits,nom'
            ],

            'prix' => [
                'required',
                'numeric',
                'min:0.01',
                'regex:/^\d+(\.\d{1,2})?$/'
            ],

            'quantite' => [
                'required',
                'integer',
                'min:0',
                'regex:/^[0-9]+$/'
            ],

            'description' => [
                'nullable',
                'string',
                'max:255'
            ]

        ]);


        Produits::create($validated);


        return redirect()->route('produits.index')
                ->with('success','Produit ajouté avec succès');

    }



    public function show(Produits $produit)
    {
        return view('produits.show', compact('produit'));
    }



    public function edit(Produits $produit)
    {
        return view('produits.edit', compact('produit'));
    }



    public function update(Request $request, Produits $produit)
    {

        // ✅ Validation update version
        $validated = $request->validate([

            'nom' => [
                'required',
                'regex:/^[A-Za-z0-9\s\-]{2,100}$/',
                'unique:produits,nom,' . $produit->id
            ],

            'prix' => [
                'required',
                'numeric',
                'min:0.01',
                'regex:/^\d+(\.\d{1,2})?$/'
            ],

            'quantite' => [
                'required',
                'integer',
                'min:0',
                'regex:/^[0-9]+$/'
            ],

            'description' => [
                'nullable',
                'string',
                'max:255'
            ]

        ]);


        $produit->update($validated);


        return redirect()->route('produits.index')
                ->with('success','Produit modifié avec succès');

    }



    public function destroy(Produits $produit)
    {

        // ✅ Prevent deleting product used in facture
        if($produit->invoices()->exists()){

            return redirect()->route('produits.index')
                    ->with('error','Impossible de supprimer ce produit (lié à une facture)');
        }


        $produit->delete();


        return redirect()->route('produits.index')
                ->with('success','Produit supprimé avec succès');

    }

}