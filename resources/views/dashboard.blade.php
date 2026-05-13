@section('title', 'Tableau de bord')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
            {{ __('Tableau de Bord') }}
            <!-- i18n internalisation et traduction -->
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="mb-10 flex items-center gap-6">
                <!-- <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-40 w-auto"> -->
                <div>
                    <h1 class="text-3xl font-black text-slate-900">Bienvenue, {{ Auth::user()->name }} ! 👋</h1>
                    <p class="text-slate-500 mt-2 text-lg">Gérez votre facturation et votre inventaire en toute simplicité.</p>
                </div>
            </div>

            <!-- Action Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Factures Card -->
                <a href="{{ route('factures.index') }}" class="group relative bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 transition-all hover:-translate-y-2 hover:shadow-indigo-200/50 overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full transition-transform group-hover:scale-150"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-indigo-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">Factures</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">Créez, gérez et envoyez des factures professionnelles à vos clients.</p>
                        <div class="mt-6 flex items-center text-indigo-600 font-bold text-sm">
                            Accéder aux factures
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Produits Card -->
                <a href="{{ route('produits.index') }}" class="group relative bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 transition-all hover:-translate-y-2 hover:shadow-emerald-200/50 overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-50 rounded-full transition-transform group-hover:scale-150"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-emerald-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">Produits</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">Gérez votre catalogue d'articles, les prix et les descriptions.</p>
                        <div class="mt-6 flex items-center text-emerald-600 font-bold text-sm">
                            Gérer le catalogue
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- Clients Card -->
                <a href="{{ route('clients.index') }}" class="group relative bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 transition-all hover:-translate-y-2 hover:shadow-amber-200/50 overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-amber-50 rounded-full transition-transform group-hover:scale-150"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-amber-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-amber-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-2">Clients</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">Consultez et éditez les informations de vos clients et contacts.</p>
                        <div class="mt-6 flex items-center text-amber-600 font-bold text-sm">
                            Voir les clients
                            <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
