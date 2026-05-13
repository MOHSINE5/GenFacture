@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="{{ route('clients.index') }}" class="text-slate-400 hover:text-indigo-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Fiche Client: <span class="text-indigo-600">{{ strtoupper($client->nom) }} {{ $client->prenom }}</span></h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('clients.edit', $client->id) }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-colors">
                Modifier le profil
            </a>
            <a href="{{ route('factures.create', ['client_id' => $client->id]) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-black text-white shadow-lg shadow-indigo-200 hover:bg-indigo-500 transition-all">
                Générer une facture
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white shadow-xl shadow-slate-200/50 rounded-3xl p-8 border border-slate-100 text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-3xl shadow-inner">
                    {{ substr($client->nom, 0, 1) }}{{ substr($client->prenom, 0, 1) }}
                </div>
                <h2 class="text-2xl font-black text-slate-900 mb-1">{{ strtoupper($client->nom) }} {{ $client->prenom }}</h2>
                <p class="text-indigo-600 font-bold text-sm mb-6">{{ $client->email }}</p>
                
                <div class="space-y-4 pt-6 border-t border-slate-100 text-left">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Téléphone</span>
                        <p class="text-slate-900 font-bold">{{ $client->telephone }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Adresse</span>
                        <p class="text-slate-900 font-bold leading-relaxed">{{ $client->adresse }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoices List -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow-xl shadow-slate-200/50 rounded-3xl border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Historique des Factures</h3>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black">{{ $client->invoices->count() }} facture(s)</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead>
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">N°</th>
                                <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</th>
                                <th class="px-4 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Montant TTC</th>
                                <th class="px-8 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($client->invoices as $invoice)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-4 whitespace-nowrap text-sm font-black text-indigo-600">
                                    {{ $invoice->numero }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">
                                    {{ \Carbon\Carbon::parse($invoice->date_facture)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-right font-black text-slate-900">
                                    {{ number_format($invoice->total_ttc, 2) }} DH
                                </td>
                                <td class="px-8 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('factures.show', $invoice->id) }}" class="text-indigo-600 hover:text-indigo-900 text-xs font-black uppercase tracking-tighter">Voir</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic text-sm">Aucune facture générée pour ce client.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
