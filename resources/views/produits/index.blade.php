@extends('layouts.app')

@section('title', 'Gestion des Produits')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
<div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Catalogue Produits</h1>
        <p class="mt-2 text-sm text-slate-600">Gérez votre inventaire, vos prix de vente et vos articles.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('produits.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-500 transition-all active:scale-95">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0h-3m-9-4h.01M9 16h.01M9 12h.01M12 12h.01M12 10h.01M12 14h.01M15 12h.01M15 10h.01M15 14h.01M18 12h.01M18 10h.01M18 14h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Ajouter un Produit
        </a>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($produits as $produit)
    <div class="group relative bg-white border border-slate-200 rounded-[2rem] p-8 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 hover:border-indigo-100 transition-all duration-300">
        <div class="flex justify-between items-start mb-6">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <a href="{{ route('produits.edit', $produit->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </a>
                <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>
        </div>
        
        <h3 class="text-xl font-black text-slate-900 mb-2 leading-tight">{{ $produit->nom }}</h3>
        <p class="text-slate-500 text-sm mb-6 line-clamp-2">{{ $produit->description }}</p>
        
        <div class="flex justify-between items-end border-t border-slate-100 pt-6">
            <div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Prix Unitaire</span>
                <span class="text-2xl font-black text-indigo-600 tabular-nums">{{ number_format($produit->prix, 2) }} <span class="text-sm">DH</span></span>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Stock</span>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-black text-slate-800">
                    {{ $produit->quantite }} unités
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <p class="text-slate-400 italic">Aucun produit dans le catalogue.</p>
    </div>
    @endforelse
    </div>
</div>
@endsection
