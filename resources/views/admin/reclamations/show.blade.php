@extends('layouts.app')

@section('page_title', 'Réclamation #' . $reclamation->id)

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center space-x-2 text-xs text-slate-500 mb-6 show-anim" style="animation-delay:.05s">
    <a href="{{ route('admin.reclamations.index') }}" class="hover:text-primary transition-colors flex items-center gap-1">
        <i class="fa-solid fa-ticket"></i> Réclamations
    </a>
    <i class="fa-solid fa-chevron-right text-[10px]"></i>
    <span class="text-slate-300 font-medium">#{{ $reclamation->id }} — {{ Str::limit($reclamation->titre, 40) }}</span>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 font-sans">

    {{-- ═══════════════════════ COLONNE PRINCIPALE ═══════════════════════ --}}
    <div class="xl:col-span-2 space-y-6">

        {{-- ── Carte Titre / Statut ── --}}
        <div class="glass-card show-anim" style="animation-delay:.1s">

            {{-- Header de la carte --}}
            <div class="p-8 border-b border-white/5 flex items-start justify-between">
                <div class="flex-1 min-w-0">
                    <h3 class="text-2xl font-black text-slate-100 leading-tight mb-3">{{ $reclamation->titre }}</h3>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="badge-category">
                            <i class="fa-solid fa-tag text-[10px]"></i>
                            {{ $reclamation->categorie->nom }}
                        </span>
                        <span class="text-xs text-slate-500 font-medium">
                            <i class="fa-regular fa-clock mr-1 text-primary"></i>
                            Créée le {{ $reclamation->created_at->format('d/m/Y à H:i') }}
                        </span>
                        @if($reclamation->updated_at->ne($reclamation->created_at))
                        <span class="text-xs text-slate-600 italic">
                            · Mise à jour {{ $reclamation->updated_at->diffForHumans() }}
                        </span>
                        @endif
                    </div>
                </div>

                @php
                    $statConfig = [
                        'nouvelle'  => ['badge' => 'badge-warning', 'icon' => 'fa-star',           'label' => 'Nouvelle'],
                        'en_cours'  => ['badge' => 'badge-info',    'icon' => 'fa-spinner fa-spin', 'label' => 'En cours'],
                        'resolue'   => ['badge' => 'badge-secondary', 'icon' => 'fa-circle-check', 'label' => 'Résolue'],
                        'fermee'    => ['badge' => 'badge-slate',   'icon' => 'fa-lock',           'label' => 'Fermée'],
                    ];
                    $sc = $statConfig[$reclamation->statut] ?? ['badge' => 'badge-warning', 'icon' => 'fa-circle', 'label' => ucfirst($reclamation->statut)];
                @endphp
                <div class="shrink-0 ml-4">
                    <span class="badge-premium {{ $sc['badge'] }} !py-2 !px-4 !rounded-2xl shadow-lg border-white/5">
                        <i class="fa-solid {{ $sc['icon'] }} mr-1.5"></i>
                        {{ $sc['label'] }}
                    </span>
                </div>
            </div>

            <div class="p-8 pt-6">
                {{-- Agent assigné --}}
                @if($reclamation->agent)
                <div class="agent-bar mb-6 !bg-indigo-500/10">
                    <div class="w-8 h-8 rounded-xl bg-indigo-500 flex items-center justify-center text-white text-[10px] font-black shadow-lg shadow-indigo-500/20">
                        {{ strtoupper(substr($reclamation->agent->name, 0, 2)) }}
                    </div>
                    <p class="font-bold text-slate-300">Assigné à <span class="text-indigo-400 underline decoration-indigo-400/30 underline-offset-4">{{ $reclamation->agent->name }}</span></p>
                    <span class="ml-auto text-[10px] font-black uppercase tracking-widest text-indigo-400/50">Agent Support</span>
                </div>
                @endif

                {{-- Description --}}
                <div class="p-6 bg-white/3 border border-white/5 rounded-3xl mb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-primary rounded-full"></div>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Description de la demande</span>
                    </div>
                    <p class="text-slate-300 leading-relaxed whitespace-pre-line text-sm">{{ $reclamation->description }}</p>
                </div>

                {{-- Note de résolution --}}
                @if($reclamation->note_resolution)
                <div class="resolution-box !bg-emerald-500/10 !border-emerald-500/20">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
                        <span class="text-xs font-black text-emerald-400 uppercase tracking-widest">Solution apportée</span>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed font-medium italic">"{{ $reclamation->note_resolution }}"</p>
                </div>
                @endif
            </div>
        </div>

        {{-- ── Fil de Discussion ── --}}
        <div class="glass-card show-anim" style="animation-delay:.2s">
            <div class="flex items-center justify-between px-8 py-6 border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-primary/10 flex items-center justify-center border border-primary/20">
                        <i class="fa-solid fa-comments text-primary text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-100 uppercase tracking-wider text-sm">Fil de Discussion</h4>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">{{ $reclamation->commentaires->count() }} messages enregistrés</p>
                    </div>
                </div>
            </div>

            <div class="px-8 py-8 timeline-container">
                @forelse($reclamation->commentaires as $index => $com)
                    @php
                        $isMe = $com->user->id === auth()->id();
                        $isInternal = $com->interne;
                    @endphp
                    <div class="timeline-item {{ $isInternal ? 'internal' : '' }} show-anim" style="animation-delay:{{ 0.25 + ($index * 0.05) }}s">
                        {{-- Avatar --}}
                        <div class="timeline-avatar {{ $isMe ? 'avatar-me' : 'avatar-other' }}">
                            {{ strtoupper(substr($com->user->name, 0, 2)) }}
                        </div>
                        {{-- Contenu --}}
                        <div class="timeline-content {{ $isInternal ? '!bg-amber-500/5 !border-amber-500/10' : '' }}">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-black {{ $isMe ? 'text-primary' : 'text-slate-100' }}">
                                    {{ $com->user->name }}
                                </span>
                                <span class="px-1.5 py-0.5 rounded-md bg-white/5 text-[9px] font-black text-slate-500 uppercase tracking-tighter">{{ $com->user->role }}</span>
                                @if($isInternal)
                                    <span class="px-1.5 py-0.5 rounded-md bg-amber-500/10 text-amber-500 text-[9px] font-black uppercase tracking-tighter">
                                        <i class="fa-solid fa-eye-slash mr-1"></i> Interne
                                    </span>
                                @endif
                                <span class="ml-auto text-[10px] font-bold text-slate-600">
                                    {{ $com->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-slate-300 leading-relaxed">{{ $com->contenu }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-slate-600">
                        <div class="w-20 h-20 rounded-full bg-white/3 border border-white/5 flex items-center justify-center mb-4">
                            <i class="fa-regular fa-comment-dots text-4xl opacity-20"></i>
                        </div>
                        <p class="text-xs font-black uppercase tracking-[0.2em]">Aucun échange</p>
                        <p class="text-[10px] mt-1 italic font-medium">Commencez la discussion ci-dessous</p>
                    </div>
                @endforelse
            </div>

            {{-- Formulaire de commentaire --}}
            <div class="p-8 border-t border-white/5 bg-white/1">
                <form action="{{ route('admin.reclamations.commenter', $reclamation) }}" method="POST">
                    @csrf
                    <textarea
                        name="contenu"
                        required
                        rows="4"
                        class="input-premium !bg-slate-900/50 !rounded-3xl"
                        placeholder="Rédigez votre réponse ici..."></textarea>
                    
                    <div class="flex items-center justify-between mt-4">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="interne" id="interne-check" class="sr-only peer">
                            <div class="w-10 h-5 bg-white/5 rounded-full border border-white/10 peer-checked:bg-amber-500/20 peer-checked:border-amber-500/40 relative transition-all">
                                <div class="absolute w-3 h-3 bg-slate-500 rounded-full top-1 left-1 peer-checked:left-6 peer-checked:bg-amber-500 transition-all"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-500 peer-checked:text-amber-400 transition-colors uppercase tracking-widest">
                                Note interne (Agent/Admin)
                            </span>
                        </label>
                        <button type="submit" class="btn-premium btn-primary !rounded-2xl !py-2.5 shadow-xl shadow-primary/20">
                            <span>Répondre</span>
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════ SIDEBAR DROITE ═══════════════════════ --}}
    <div class="space-y-6">

        {{-- ── Infos Client ── --}}
        <div class="glass-card show-anim" style="animation-delay:.15s">
            <div class="px-6 py-4 border-b border-white/5 flex items-center gap-2">
                <i class="fa-solid fa-user-circle text-slate-500"></i>
                <h4 class="text-[10px] font-black text-slate-200 uppercase tracking-widest">Profil Client</h4>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center text-white font-black text-lg shadow-xl shadow-primary/20 border border-white/10">
                        {{ strtoupper(substr($reclamation->client->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h5 class="font-black text-slate-100 text-base truncate">{{ $reclamation->client->name }}</h5>
                        <p class="text-xs text-primary font-bold truncate">{{ $reclamation->client->email }}</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-white/3 border border-white/5 rounded-2xl">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-slate-500 text-[10px]"></i>
                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Téléphone</span>
                        </div>
                        <span class="text-xs font-bold text-slate-300">{{ $reclamation->client->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-white/3 border border-white/5 rounded-2xl">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-calendar text-slate-500 text-[10px]"></i>
                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Inscrit</span>
                        </div>
                        <span class="text-xs font-bold text-slate-300">{{ $reclamation->client->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Gestion du Ticket ── --}}
        <div class="glass-card !border-primary/20 show-anim" style="animation-delay:.25s">
            <div class="px-6 py-4 border-b border-primary/10 flex items-center gap-2 bg-primary/5">
                <i class="fa-solid fa-sliders text-primary"></i>
                <h4 class="text-[10px] font-black text-primary uppercase tracking-widest">Actions Administratives</h4>
            </div>

            <div class="p-6 space-y-6">

                {{-- Assigner Agent --}}
                <form action="{{ route('admin.reclamations.assigner', $reclamation) }}" method="POST">
                    @csrf
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Assigner à</label>
                    <div class="flex gap-2">
                        <select name="agent_id" required class="select-premium flex-1 !text-xs !py-2">
                            <option value="">Sélectionner...</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $reclamation->agent_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-10 h-10 flex items-center justify-center bg-primary/10 text-primary border border-primary/20 rounded-xl hover:bg-primary hover:text-white transition-all shadow-lg hover:shadow-primary/30 group">
                            <i class="fa-solid fa-check group-active:scale-90 transition-transform"></i>
                        </button>
                    </div>
                </form>

                <div class="h-px bg-white/5"></div>

                {{-- Changer Statut --}}
                <form action="{{ route('admin.reclamations.statut', $reclamation) }}" method="POST">
                    @csrf
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Mettre à jour l'état</label>
                    <select name="statut" onchange="toggleNote(this.value)" class="select-premium w-full !text-xs !py-2">
                        @foreach(\App\Models\Reclamation::$statuts as $key => $label)
                            <option value="{{ $key }}" {{ $reclamation->statut == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <div id="resolution-note" class="{{ in_array($reclamation->statut, ['resolue', 'fermee']) ? '' : 'hidden' }} mt-4">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Note de résolution</label>
                        <textarea name="note_resolution" class="input-premium !text-xs !py-2 !rounded-xl" rows="3"
                            placeholder="Expliquez comment la demande a été traitée...">{{ $reclamation->note_resolution }}</textarea>
                    </div>

                    <button type="submit" class="btn-premium btn-glass w-full !py-2.5 !text-xs mt-4">
                        <i class="fa-solid fa-save mr-2 text-[10px]"></i> Appliquer
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Retour ── --}}
        <div class="show-anim" style="animation-delay:.3s">
            <a href="{{ route('admin.reclamations.index') }}" class="flex items-center justify-center gap-3 px-6 py-4 bg-white/2 border border-white/5 rounded-3xl text-xs font-black text-slate-500 uppercase tracking-widest hover:bg-white/5 hover:text-slate-300 transition-all group">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                Retour aux réclamations
            </a>
        </div>
    </div>
</div>

<script>
function toggleNote(val) {
    const note = document.getElementById('resolution-note');
    if (val === 'resolue' || val === 'fermee') {
        note.classList.remove('hidden');
    } else {
        note.classList.add('hidden');
    }
}
</script>
@endsection
