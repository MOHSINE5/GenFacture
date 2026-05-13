@extends('layouts.app')

@section('title', 'Nouveau Client')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ajouter un Client</h1>
            <p class="mt-2 text-sm text-slate-600">Enregistrez un nouveau partenaire pour commencer à générer ses factures.</p>
        </div>
    </div>

    <div class="bg-white shadow-xl shadow-slate-200/50 rounded-2xl overflow-hidden border border-slate-100">
        <form action="{{ route('clients.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">Nom</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('nom') border-rose-300 ring-rose-300 @enderror" placeholder="Ex: BENNANI">
                    @error('nom') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="prenom" class="block text-sm font-semibold text-slate-700 mb-2">Prénom</label>
                    <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('prenom') border-rose-300 ring-rose-300 @enderror" placeholder="Ex: Ahmed">
                    @error('prenom') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Adresse E-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('email') border-rose-300 ring-rose-300 @enderror" placeholder="client@exemple.ma">
                    @error('email') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telephone" class="block text-sm font-semibold text-slate-700 mb-2">Téléphone</label>
                    <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('telephone') border-rose-300 ring-rose-300 @enderror" placeholder="06XXXXXXXX">
                    @error('telephone') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="adresse" class="block text-sm font-semibold text-slate-700 mb-2">Adresse Postale</label>
                    <textarea name="adresse" id="adresse" rows="3" class="block w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('adresse') border-rose-300 ring-rose-300 @enderror" placeholder="Ex: 12 Rue des Myrtilles, Casablanca">{{ old('adresse') }}</textarea>
                    @error('adresse') <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('clients.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-black text-white shadow-lg shadow-indigo-200 hover:bg-indigo-500 transition-all active:scale-95">
                    ENREGISTRER LE CLIENT
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
