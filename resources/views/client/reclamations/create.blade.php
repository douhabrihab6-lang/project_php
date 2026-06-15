@extends('layouts.app')

@section('page_title', 'Nouvelle Réclamation')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass p-8 rounded-3xl shadow-2xl relative overflow-hidden">
        <div class="absolute w-72 h-72 bg-primary/20 rounded-full blur-3xl -top-10 -right-10 animate-pulse"></div>
        <div class="absolute w-40 h-40 bg-secondary/20 rounded-full blur-2xl top-0 left-0 animate-pulse delay-700"></div>

        <div class="text-center mb-10 relative">
            <div class="w-20 h-20 bg-gradient-to-tr from-primary to-secondary rounded-2xl mx-auto flex items-center justify-center mb-4 shadow-lg shadow-primary/20 -rotate-3 text-white">
                <i class="fa-solid fa-file-signature text-3xl rotate-3"></i>
            </div>
            <h1 class="text-2xl font-bold">Soumettre une Demande</h1>
            <p class="text-slate-400 mt-2 text-sm italic">Décrivez-nous votre problème en détail pour une prise en charge rapide.</p>
        </div>

        <form action="{{ route('client.reclamations.store') }}" method="POST" class="space-y-6 relative">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-500 uppercase mb-2 tracking-wide">Titre de la réclamation</label>
                    <input type="text" name="titre" value="{{ old('titre') }}" required
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-primary/50 outline-none transition-all placeholder:text-slate-600 outline-none"
                        placeholder="Ex: Problème de connexion, Erreur de facturation...">
                    @error('titre') <span class="text-xs text-red-500 mt-1 font-medium italic">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-500 uppercase mb-2 tracking-wide">Catégorie</label>
                    <select name="categorie_id" required class="w-full px-4 py-3 bg-slate-800 border border-white/10 rounded-2xl outline-none focus:ring-2 focus:ring-primary/50 shadow-inner">
                        <option value="">Sélectionner une catégorie...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                        @endforeach
                    </select>
                    @error('categorie_id') <span class="text-xs text-red-500 mt-1 font-medium italic">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-500 uppercase mb-2 tracking-wide">Degré d'urgence</label>
                    <select name="priorite" required class="w-full px-4 py-3 bg-slate-800 border border-white/10 rounded-2xl outline-none focus:ring-2 focus:ring-primary/50 shadow-inner">
                        @foreach(\App\Models\Reclamation::$priorites as $key => $label)
                            <option value="{{ $key }}" {{ old('priorite') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priorite') <span class="text-xs text-red-500 mt-1 font-medium italic">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-500 uppercase mb-2 tracking-wide">Description détaillée</label>
                    <textarea name="description" required rows="6"
                        class="w-full p-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-primary/50 outline-none transition-all placeholder:text-slate-600 outline-none"
                        placeholder="Veuillez expliquer les détails ici...">{{ old('description') }}</textarea>
                    @error('description') <span class="text-xs text-red-500 mt-1 font-medium italic">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6">
                <a href="{{ route('client.reclamations.index') }}" class="px-6 py-4 bg-white/5 text-slate-400 font-bold rounded-2xl hover:bg-white/10 transition-all border border-white/5">
                    Annuler
                </a>
                <button type="submit" class="px-10 py-4 bg-gradient-to-r from-primary to-indigo-600 text-white font-bold rounded-2xl hover:shadow-lg hover:shadow-primary/30 transition-all transform hover:-translate-y-1 active:scale-95 border border-white/10">
                    Soumettre ma demande <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
