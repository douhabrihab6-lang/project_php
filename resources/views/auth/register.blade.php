@extends('layouts.app')

@section('page_title', 'Inscription')

@section('content')
<div class="fixed inset-0 flex items-center justify-center p-4 bg-[var(--dark)] overflow-hidden font-sans">
    <!-- Formes d'arrière-plan animées premium -->
    <div class="absolute w-[500px] h-[500px] bg-primary/20 rounded-full blur-[120px] -top-48 -right-48 animate-pulse duration-[10s]"></div>
    <div class="absolute w-[600px] h-[600px] bg-indigo-500/10 rounded-full blur-[150px] bottom-0 left-0 animate-pulse duration-[15s] delay-1000"></div>

    <div class="relative w-full max-w-[540px] glass-card p-10 rounded-[2.5rem] shadow-2xl border-[var(--glass-border)] show-anim overflow-y-auto max-h-[95vh]">
        <div class="text-center mb-10">
            <div class="w-16 h-16 bg-gradient-to-tr from-primary to-indigo-600 rounded-2xl mx-auto flex items-center justify-center mb-6 shadow-lg shadow-primary/20 -rotate-6 group hover:rotate-0 transition-transform duration-500">
                <i class="fa-solid fa-user-plus text-3xl text-white drop-shadow-lg"></i>
            </div>
            <h1 class="text-3xl font-black text-[var(--text-main)] tracking-tight mb-2">Rejoignez-nous</h1>
            <p class="text-[10px] font-black text-[var(--text-muted)] uppercase tracking-[0.3em]">Création de votre profil client</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            
            <div class="md:col-span-2 space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nom Complet</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="input-premium !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all text-sm"
                    placeholder="ex: Jean Dupont">
                @error('name') <span class="text-[10px] text-red-500 mt-1 font-black uppercase tracking-tighter ml-1">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-1 space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Adresse Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="input-premium !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all text-sm"
                    placeholder="jean@exemple.com">
                @error('email') <span class="text-[10px] text-red-500 mt-1 font-black uppercase tracking-tighter ml-1">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-1 space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Téléphone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="input-premium !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all text-sm"
                    placeholder="+212 ...">
                @error('phone') <span class="text-[10px] text-red-500 mt-1 font-black uppercase tracking-tighter ml-1">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-1 space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Mot de Passe</label>
                <input type="password" name="password" required
                    class="input-premium !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all text-sm"
                    placeholder="••••••••">
                @error('password') <span class="text-[10px] text-red-500 mt-1 font-black uppercase tracking-tighter ml-1">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-1 space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Confirmation</label>
                <input type="password" name="password_confirmation" required
                    class="input-premium !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all text-sm"
                    placeholder="••••••••">
            </div>

            <div class="md:col-span-2 mt-6">
                <button type="submit" class="btn-premium btn-primary w-full !py-4.5 !rounded-2xl shadow-2xl shadow-primary/30 font-black uppercase tracking-[0.2em] text-xs transform hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    S'enregistrer maintenant <i class="fa-solid fa-user-plus ml-3 opacity-50"></i>
                </button>
            </div>
        </form>

        <div class="mt-10 pt-8 border-t border-white/5 text-center">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                Déjà inscrit ? 
                <a href="{{ route('login') }}" class="text-primary hover:text-indigo-400 transition-colors ml-2">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
