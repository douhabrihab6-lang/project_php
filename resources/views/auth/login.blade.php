@extends('layouts.app')

@section('page_title', 'Connexion')

@section('content')
<div class="fixed inset-0 flex items-center justify-center p-4 bg-[var(--dark)] overflow-hidden font-sans">
    <!-- Formes d'arrière-plan animées premium -->
    <div class="absolute w-[500px] h-[500px] bg-primary/20 rounded-full blur-[120px] -top-48 -left-48 animate-pulse duration-[10s]"></div>
    <div class="absolute w-[600px] h-[600px] bg-indigo-500/10 rounded-full blur-[150px] -bottom-64 -right-64 animate-pulse duration-[15s] delay-1000"></div>
    <div class="absolute w-[300px] h-[300px] bg-secondary/10 rounded-full blur-[100px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-pulse duration-[8s]"></div>

    <div class="relative w-full max-w-[440px] glass-card p-10 rounded-[2.5rem] shadow-2xl border-[var(--glass-border)] show-anim">
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-gradient-to-tr from-primary via-indigo-600 to-indigo-700 rounded-3xl mx-auto flex items-center justify-center mb-6 shadow-[0_20px_40px_-10px_rgba(99,102,241,0.4)] rotate-12 group hover:rotate-0 transition-transform duration-500">
                <i class="fa-solid fa-shield-halved text-4xl text-white drop-shadow-lg"></i>
            </div>
            <h1 class="text-3xl font-black text-[var(--text-main)] tracking-tight mb-2">Bon retour !</h1>
            <p class="text-[10px] font-black text-[var(--text-muted)] uppercase tracking-[0.3em]">Accès à l'espace de gestion</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Identifiant Email</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-5 flex items-center text-slate-500 group-focus-within:text-primary transition-colors duration-300">
                        <i class="fa-solid fa-at text-xs"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="input-premium !pl-12 !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all duration-300 placeholder:text-slate-700 text-sm"
                        placeholder="nom@exemple.com">
                </div>
                @error('email') <span class="text-[10px] text-red-500 mt-1 font-black uppercase tracking-tighter ml-1">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center ml-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Clé d'Accès</label>
                    <a href="#" class="text-[9px] font-black text-primary uppercase tracking-widest hover:text-indigo-400 transition-colors">Perdu ?</a>
                </div>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-5 flex items-center text-slate-500 group-focus-within:text-primary transition-colors duration-300">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="password" required
                        class="input-premium !pl-12 !py-4 !rounded-2xl !bg-white/3 border-white/5 focus:!bg-white/5 focus:!border-primary/50 transition-all duration-300 placeholder:text-slate-700 text-sm"
                        placeholder="••••••••••••">
                </div>
            </div>

            <div class="flex items-center space-x-3 ml-1 select-none cursor-pointer group w-fit">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded-lg border-white/10 bg-white/5 text-primary focus:ring-primary/40 focus:ring-offset-0 transition-all cursor-pointer">
                <label for="remember" class="text-[10px] font-black text-slate-500 group-hover:text-slate-400 uppercase tracking-widest transition-colors cursor-pointer">Mémoriser ma session</label>
            </div>

            <button type="submit" class="btn-premium btn-primary w-full !py-4.5 !rounded-2xl shadow-2xl shadow-primary/30 font-black uppercase tracking-[0.2em] text-xs transform hover:-translate-y-1 active:scale-95 transition-all duration-300">
                Se Connecter <i class="fa-solid fa-arrow-right-long ml-3 opacity-50"></i>
            </button>
        </form>

        <div class="mt-10 pt-8 border-t border-white/5 text-center">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                Pas encore de compte ? 
                <a href="{{ route('register') }}" class="text-primary hover:text-indigo-400 transition-colors ml-2">Créer un profil</a>
            </p>
        </div>
    </div>
</div>
@endsection
