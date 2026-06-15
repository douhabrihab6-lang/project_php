@extends('layouts.app')

@section('page_title', 'Gestion des Catégories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 show-anim">
    <!-- Formulaire latéral modernisé -->
    <div class="lg:col-span-1">
        <div class="glass-card p-8 sticky top-8 border-white/5 shadow-2xl shadow-primary/5">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                    <i class="fa-solid fa-folder-plus text-lg"></i>
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-tight" id="form-title">Nouvelle Catégorie</h3>
            </div>

            <form id="cat-form" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nom de la catégorie</label>
                    <input type="text" name="nom" id="form-nom" required
                        class="input-premium !py-3.5 !rounded-2xl"
                        placeholder="ex: Support Technique">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Description</label>
                    <textarea name="description" id="form-desc" rows="4"
                        class="input-premium !py-3.5 !rounded-2xl"
                        placeholder="Brève description des types de tickets..."></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Couleur d'identification</label>
                    <div class="flex items-center gap-4 bg-white/3 border border-white/5 p-3 rounded-2xl">
                        <input type="color" name="couleur" id="form-color" value="#6366f1"
                            class="w-12 h-12 bg-transparent border-none rounded-xl cursor-pointer">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Sélecteur de couleur</span>
                            <span class="text-[9px] text-slate-600 font-bold uppercase italic">Affecte les icônes de la grille</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex flex-col space-y-3">
                    <button type="submit" id="submit-btn" class="btn-premium btn-primary w-full !py-4 !rounded-2xl shadow-xl shadow-primary/20 font-black uppercase tracking-widest">
                        Enregistrer
                    </button>
                    <button type="button" id="cancel-btn" onclick="resetForm()" class="hidden w-full py-3.5 bg-white/5 text-slate-500 font-black rounded-2xl hover:bg-white/10 hover:text-slate-300 transition-all uppercase tracking-widest text-[10px]">
                        Annuler l'édition
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Grille des catégories modernisée -->
    <div class="lg:col-span-2">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($categories as $cat)
            <div class="glass-card p-8 group hover:border-primary/30 transition-all duration-500 shadow-xl hover:shadow-primary/5 show-anim" style="animation-delay: {{ 0.1 + ($loop->index * 0.05) }}s">
                <div class="flex items-start justify-between mb-8">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl shadow-[0_10px_20px_-5px_rgba(0,0,0,0.3)] group-hover:scale-110 transition-transform duration-500" style="background-color: {{ $cat->couleur }}; box-shadow: 0 12px 24px -6px {{ $cat->couleur }}66;">
                        <i class="fa-solid fa-folder-tree"></i>
                    </div>
                    <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        <button onclick="editCat({{ json_encode($cat) }})" class="w-10 h-10 flex items-center justify-center bg-white/5 text-slate-400 rounded-xl hover:bg-primary/10 hover:text-primary transition-all border border-white/5">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Attention: Supprimer cette catégorie affectera tous les tickets associés. Confirmer ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-10 h-10 flex items-center justify-center bg-white/5 text-slate-500 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-all border border-white/5">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <h4 class="text-xl font-black text-slate-100 mb-3 group-hover:text-primary transition-colors">{{ $cat->nom }}</h4>
                <p class="text-sm text-slate-500 leading-relaxed line-clamp-2 min-h-[2.5rem] font-medium">{{ $cat->description ?? 'Aucune description spécifiée pour cette catégorie.' }}</p>
                
                <div class="mt-8 pt-6 border-t border-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-[10px] text-slate-600"></i>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Réclamations</span>
                    </div>
                    <span class="badge-premium badge-primary !px-3 font-black">{{ $cat->reclamations_count }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    function editCat(cat) {
        const form = document.getElementById('cat-form');
        const method = document.getElementById('form-method');
        const btn = document.getElementById('submit-btn');
        const cancel = document.getElementById('cancel-btn');
        const title = document.getElementById('form-title');

        form.action = `/admin/categories/${cat.id}`;
        method.value = 'PUT';
        document.getElementById('form-nom').value = cat.nom;
        document.getElementById('form-desc').value = cat.description || '';
        document.getElementById('form-color').value = cat.couleur;
        
        btn.innerText = 'Appliquer les modifications';
        btn.classList.add('!bg-indigo-600');
        cancel.classList.remove('hidden');
        title.innerText = 'Modifier la Catégorie';
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        const form = document.getElementById('cat-form');
        const method = document.getElementById('form-method');
        const btn = document.getElementById('submit-btn');
        const cancel = document.getElementById('cancel-btn');
        const title = document.getElementById('form-title');

        form.action = "{{ route('admin.categories.store') }}";
        method.value = 'POST';
        form.reset();
        
        btn.innerText = 'Enregistrer';
        btn.classList.remove('!bg-indigo-600');
        cancel.classList.add('hidden');
        title.innerText = 'Nouvelle Catégorie';
    }
</script>
@endsection
