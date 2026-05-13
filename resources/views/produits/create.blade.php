@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ajouter un Produit</h1>
            <p class="mt-2 text-sm text-slate-600">Enregistrez un nouvel article dans votre catalogue.</p>
        </div>
    </div>

    <div class="bg-white shadow-xl shadow-slate-200/50 rounded-2xl overflow-hidden border border-slate-100">
        <form action="{{ route('produits.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">Nom du Produit / Article</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('nom') border-rose-300 ring-rose-300 @enderror" placeholder="Ex: Ordinateur Portable HP">
                    @error('nom') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="prix" class="block text-sm font-semibold text-slate-700 mb-2">Prix Unitaire (DH)</label>
                    <div class="relative">
                        <input type="number" step="0.01" name="prix" id="prix" value="{{ old('prix') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('prix') border-rose-300 ring-rose-300 @enderror" placeholder="0.00">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <span class="text-slate-400 sm:text-sm">DH</span>
                        </div>
                    </div>
                    @error('prix') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="quantite" class="block text-sm font-semibold text-slate-700 mb-2">Quantité en Stock / Initiale</label>
                    <input type="number" name="quantite" id="quantite" value="{{ old('quantite', 0) }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('quantite') border-rose-300 ring-rose-300 @enderror">
                    @error('quantite') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-rose-300 ring-rose-300 @enderror" placeholder="Détails de l'article...">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('produits.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-black text-white shadow-lg shadow-indigo-200 hover:bg-indigo-500 transition-all active:scale-95">
                    AJOUTER AU CATALOGUE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
