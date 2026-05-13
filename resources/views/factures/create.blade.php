@extends('layouts.app')

@section('title', 'Nouvelle Facture')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Nouvelle Facture Multi-Produits</h1>
            <p class="mt-2 text-sm text-slate-600">Générez une facture complexe avec plusieurs articles et calculs automatiques.</p>
        </div>
    </div>

    <form action="{{ route('factures.store') }}" method="POST" id="invoice-form">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Header Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white shadow-xl shadow-slate-200/50 rounded-2xl p-8 border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mr-3 text-sm">1</span>
                        Informations Générales
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="client_id" class="block text-sm font-semibold text-slate-700 mb-2">Client</label>
                            <select name="client_id" id="client_id" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->nom }} {{ $client->prenom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="numero" class="block text-sm font-semibold text-slate-700 mb-2">Numéro de Facture</label>
                            <input type="text" name="numero" id="numero" value="{{ old('numero', 'INV-' . date('Ymd') . '-' . rand(100, 999)) }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('numero') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="date_facture" class="block text-sm font-semibold text-slate-700 mb-2">Date de Facture</label>
                            <input type="date" name="date_facture" id="date_facture" value="{{ old('date_facture', date('Y-m-d')) }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('date_facture') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Statut</label>
                            <select name="status" id="status" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="Brouillon" {{ old('status') == 'Brouillon' ? 'selected' : '' }}>Brouillon</option>
                                <option value="Envoyée" {{ old('status') == 'Envoyée' ? 'selected' : '' }}>Envoyée</option>
                                <option value="Payée" {{ old('status') == 'Payée' ? 'selected' : '' }}>Payée</option>
                                <option value="Annulée" {{ old('status') == 'Annulée' ? 'selected' : '' }}>Annulée</option>
                            </select>
                            @error('status') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="bg-white shadow-xl shadow-slate-200/50 rounded-2xl p-8 border border-slate-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mr-3 text-sm">2</span>
                            Articles / Produits
                        </h3>
                        <button type="button" id="add-item" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-bold rounded-lg text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Ajouter un produit
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 min-w-[800px]" id="items-table">
                            <thead>
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-slate-500 uppercase min-w-[250px]">Produit</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-slate-500 uppercase w-24">Quantité</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-slate-500 uppercase w-32">Prix Unit.</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-slate-500 uppercase w-24">Remise (%)</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-slate-500 uppercase w-32">Total Net HT</th>
                                    <th class="w-10"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <!-- Items will be added here by JS -->
                                 
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary & Actions -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-indigo-600 shadow-xl shadow-indigo-200/50 rounded-2xl p-8 text-white sticky top-8">
                    <h3 class="text-lg font-bold mb-6">Récapitulatif Financier</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-indigo-100">
                            <span class="text-sm">Total Brut</span>
                            <span id="summary-ht" class="text-lg font-bold">0.00 DH</span>
                        </div>
                        <div class="flex justify-between items-center text-indigo-100">
                            <span class="text-sm">Total Remises</span>
                            <span id="summary-remise-amount" class="text-lg font-bold">0.00 DH</span>
                        </div>
                        <div class="flex justify-between items-center text-white border-t border-indigo-500/30 pt-2">
                            <span class="text-sm font-bold">Total HT Net</span>
                            <span id="summary-ht-net" class="text-lg font-extrabold">0.00 DH</span>
                        </div>
                        <div class="flex justify-between items-center text-indigo-100">
                            <span class="text-sm">TVA (20%)</span>
                            <span id="summary-tva" class="text-lg font-bold">0.00 DH</span>
                        </div>
                        <div class="pt-4 border-t border-indigo-500 flex justify-between items-center">
                            <span class="text-base font-bold">TOTAL TTC</span>
                            <span id="summary-ttc" class="text-2xl font-black">0.00 DH</span>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-white px-4 py-3 text-sm font-black text-indigo-600 shadow-sm hover:bg-indigo-50 transition-all active:scale-95">
                            ENREGISTRER LA FACTURE
                        </button>
                        <a href="{{ route('factures.index') }}" class="w-full inline-flex items-center justify-center rounded-xl bg-indigo-500/50 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-500 transition-all">
                            Annuler
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Template for new row -->
<template id="row-template">
    <tr class="item-row group">
        <td class="px-3 py-4">
            <select name="items[INDEX][produit_id]" class="produit-select block w-full rounded-xl border-slate-200 text-sm font-semibold text-slate-900 focus:ring-indigo-500 min-w-[200px]">
                <option value="">Choisir un produit...</option>
                @foreach($produits as $produit)
                    <option value="{{ $produit->id }}" data-prix="{{ $produit->prix }}">
                        {{ $produit->nom }} ({{ number_format($produit->prix, 2) }} DH)
                    </option>
                @endforeach
            </select>
        </td>
        <td class="px-3 py-4">
            <input type="number" name="items[INDEX][quantity]" value="1" min="1" class="quantity-input block w-full rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
        </td>
        <td class="px-3 py-4">
            <input type="number" name="items[INDEX][prix_unitaire]" step="0.01" class="price-input block w-full rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
        </td>
        <td class="px-3 py-4">
            <input type="number" name="items[INDEX][remise]" value="0" min="0" max="100" step="0.01" class="remise-input block w-full rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
        </td>
        <td class="px-3 py-4 text-right">
            <span class="row-total font-bold text-slate-700">0.00 DH</span>
        </td>
        <td class="px-3 py-4 text-center">
            <button type="button" class="remove-row text-slate-300 hover:text-rose-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        </td>
    </tr>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#items-table tbody');
    const addButton = document.getElementById('add-item');
    const template = document.getElementById('row-template').innerHTML;
    let rowIndex = 0;

    function addRow() {
        const newRow = template.replace(/INDEX/g, rowIndex++);
        tableBody.insertAdjacentHTML('beforeend', newRow);
        attachRowEvents(tableBody.lastElementChild);
        calculateTotal();
    }

    function attachRowEvents(row) {
        const select = row.querySelector('.produit-select');
        const quantity = row.querySelector('.quantity-input');
        const price = row.querySelector('.price-input');
        const remise = row.querySelector('.remise-input');
        const removeBtn = row.querySelector('.remove-row');

        select.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            if (selected.value) {
                price.value = selected.getAttribute('data-prix');
                calculateRow(row);
            }
        });

        [quantity, price, remise].forEach(input => {
            input.addEventListener('input', () => calculateRow(row));
        });

        removeBtn.addEventListener('click', function() {
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                calculateTotal();
            } else {
                alert('La facture doit contenir au moins un article.');
            }
        });
    }

    function calculateRow(row) {
        const qte = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const prx = parseFloat(row.querySelector('.price-input').value) || 0;
        const rem = parseFloat(row.querySelector('.remise-input').value) || 0;
        
        const totalBrut = qte * prx;
        const totalNet = totalBrut * (1 - rem / 100);
        
        row.querySelector('.row-total').textContent = totalNet.toFixed(2) + ' DH';
        calculateTotal();
    }

    function calculateTotal() {
        let grandTotalBrut = 0;
        let grandTotalRemise = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const qte = parseFloat(row.querySelector('.quantity-input').value) || 0;
            const prx = parseFloat(row.querySelector('.price-input').value) || 0;
            const rem = parseFloat(row.querySelector('.remise-input').value) || 0;
            
            const rowBrut = qte * prx;
            const rowRemise = rowBrut * (rem / 100);
            
            grandTotalBrut += rowBrut;
            grandTotalRemise += rowRemise;
        });

        const totalHTNet = grandTotalBrut - grandTotalRemise;
        const tva = totalHTNet * 0.20;
        const ttc = totalHTNet + tva;

        document.getElementById('summary-ht').textContent = grandTotalBrut.toFixed(2) + ' DH';
        document.getElementById('summary-remise-amount').textContent = '-' + grandTotalRemise.toFixed(2) + ' DH';
        document.getElementById('summary-ht-net').textContent = totalHTNet.toFixed(2) + ' DH';
        document.getElementById('summary-tva').textContent = tva.toFixed(2) + ' DH';
        document.getElementById('summary-ttc').textContent = ttc.toFixed(2) + ' DH';
    }

    addButton.addEventListener('click', addRow);

    // Add first row by default
    addRow();
});
</script>
@endsection
