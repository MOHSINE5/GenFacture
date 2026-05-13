@if (session()->has('success') || session()->has('error') || session()->has('info'))
    <div x-data="{ show: true }" 
         x-init="setTimeout(() => show = false, 5000)" 
         x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed bottom-10 right-10 z-[100] max-w-sm w-full">
        
        @if (session('success'))
            <div class="bg-white border-l-4 border-emerald-500 shadow-2xl rounded-2xl p-6 flex items-center gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-black text-slate-900 uppercase tracking-tight">Succès</h4>
                    <p class="text-sm text-slate-500 font-medium">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="ml-auto text-slate-400 hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-white border-l-4 border-rose-500 shadow-2xl rounded-2xl p-6 flex items-center gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-black text-slate-900 uppercase tracking-tight">Erreur</h4>
                    <p class="text-sm text-slate-500 font-medium">{{ session('error') }}</p>
                </div>
                <button @click="show = false" class="ml-auto text-slate-400 hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif
    </div>
@endif
