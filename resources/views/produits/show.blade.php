@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="{{ route('produits.index') }}" class="text-slate-400 hover:text-indigo-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Détails du Produit</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('produits.edit', $produit->id) }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-colors">
                Modifier le produit
            </a>
        </div>
    </div>

    <div class="bg-white shadow-xl shadow-slate-200/50 rounded-[2.5rem] overflow-hidden border border-slate-100">
        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Left: Visual/Price -->
            <div class="bg-slate-900 p-12 text-white flex flex-col justify-between">
                <div class="w-20 h-20 bg-indigo-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-indigo-500/50 mb-8">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                
                <div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-[0.3em] block mb-2">Prix de Vente</span>
                    <h2 class="text-6xl font-black text-indigo-400 tabular-nums mb-4">{{ number_format($produit->prix, 2) }} <span class="text-2xl">DH</span></h2>
                    <p class="text-slate-400 text-sm font-medium italic">Hors taxes (TVA 20% applicable en sus sur facture)</p>
                </div>
            </div>

            <!-- Right: Details -->
            <div class="p-12 space-y-8">
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Désignation</span>
                    <h3 class="text-3xl font-black text-slate-900 leading-tight">{{ $produit->nom }}</h3>
                </div>

                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Description</span>
                    <p class="text-slate-600 leading-relaxed font-medium">{{ $produit->description ?? 'Aucune description disponible pour cet article.' }}</p>
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Stock Actuel</span>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-black text-slate-900">{{ $produit->quantite }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase">Unités</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Status</span>
                        @if($produit->quantite > 0)
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700">EN STOCK</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-black text-rose-700">RUPTURE</span>
                        @endif
                    </div>
                </div>

                <div class="pt-6">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4">Utilisation Récente</span>
                    <div class="bg-slate-50 rounded-2xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <span class="text-sm font-bold text-slate-600">Présent dans {{ $produit->invoices->count() }} factures</span>
                        </div>
                        <a href="{{ route('factures.index') }}" class="text-indigo-600 font-black text-xs uppercase tracking-widest hover:text-indigo-800 transition-colors">Voir tout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
