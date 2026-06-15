@extends('layouts.app')

@section('page_title', 'Traitement de la Réclamation #' . $reclamation->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Detail -->
    <div class="lg:col-span-2 space-y-6">
        <div class="glass p-8 rounded-3xl">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold mb-2">{{ $reclamation->titre }}</h3>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-lg uppercase tracking-wider">
                            {{ $reclamation->categorie->nom }}
                        </span>
                        <span class="text-sm text-slate-500 italic">Assigné le {{ $reclamation->updated_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
                <div class="text-right">
                    @php
                        $statColors = [
                            'nouvelle' => 'bg-yellow-500/10 text-yellow-500',
                            'en_cours' => 'bg-blue-500/10 text-blue-500 border border-blue-500/20',
                            'resolue' => 'bg-secondary/10 text-secondary border border-secondary/20',
                            'fermee' => 'bg-slate-700/50 text-slate-400'
                        ];
                    @endphp
                    <span class="px-4 py-2 rounded-xl text-xs font-bold uppercase {{ $statColors[$reclamation->statut] }}">
                        {{ $reclamation->statut }}
                    </span>
                </div>
            </div>

            <div class="p-6 bg-white/5 rounded-2xl border border-white/5 mb-8">
                <p class="text-slate-300 leading-relaxed whitespace-pre-line">{{ $reclamation->description }}</p>
            </div>

            <!-- Discussion / Timeline -->
            <div class="space-y-6">
                <h4 class="text-lg font-bold border-b border-white/5 pb-4"><i class="fa-solid fa-comments mr-2 text-primary"></i> Suivi avec le client</h4>
                
                @forelse($reclamation->commentaires as $com)
                @if(!$com->interne || auth()->user()->role !== 'client')
                <div class="flex space-x-4 {{ $com->interne ? 'bg-amber-500/5 border border-amber-500/10 p-4 rounded-2xl border-dashed' : '' }}">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center font-bold text-slate-400 shrink-0">
                        {{ substr($com->user->name, 0, 2) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-sm {{ $com->user->id === auth()->id() ? 'text-primary' : 'text-slate-200' }}">
                                {{ $com->user->name }} 
                                <span class="ml-2 text-[10px] uppercase px-1.5 py-0.5 bg-white/5 rounded text-slate-500">{{ $com->user->role }}</span>
                                @if($com->interne) <span class="ml-2 text-[10px] uppercase px-1.5 py-0.5 bg-amber-500/20 text-amber-500 rounded font-bold uppercase">Interne</span> @endif
                            </span>
                            <span class="text-[10px] text-slate-500">{{ $com->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-400">{{ $com->contenu }}</p>
                    </div>
                </div>
                @endif
                @empty
                <div class="py-4 text-center text-slate-500 italic text-sm">Aucun commentaire pour le moment</div>
                @endforelse

                <!-- Add Comment Form -->
                <form action="{{ route('agent.reclamations.commenter', $reclamation) }}" method="POST" class="mt-8">
                    @csrf
                    <div class="relative">
                        <textarea name="contenu" required rows="3" 
                            class="w-full p-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-primary/50 outline-none transition-all placeholder:text-slate-600 outline-none"
                            placeholder="Votre réponse ou note interne..."></textarea>
                        <div class="mt-3 flex items-center justify-between">
                            <label class="flex items-center space-x-2 text-xs text-slate-400 cursor-pointer select-none">
                                <input type="checkbox" name="interne" class="w-3 h-3 rounded border-white/10 bg-white/5 text-amber-500">
                                <span>Note interne (invisible pour le client)</span>
                            </label>
                            <button type="submit" class="px-6 py-2 bg-primary hover:bg-primary/80 text-white text-sm font-bold rounded-xl transition-all">
                                Envoyer <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div class="space-y-6">
        <!-- Client Quick Info -->
        <div class="glass p-6 rounded-3xl">
            <h4 class="text-sm font-bold text-slate-500 uppercase mb-4 tracking-widest">Informations Client</h4>
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold">
                    {{ substr($reclamation->client->name, 0, 2) }}
                </div>
                <div>
                    <p class="font-bold text-slate-200">{{ $reclamation->client->name }}</p>
                    <p class="text-xs text-slate-500">Contact: {{ $reclamation->client->phone ?? 'N/A' }}</p>
                </div>
            </div>
            <a href="mailto:{{ $reclamation->client->email }}" class="w-full py-2 flex items-center justify-center space-x-2 border border-white/10 rounded-xl text-xs font-bold text-slate-400 hover:bg-white/5 transition-all">
                <i class="fa-solid fa-envelope text-xs"></i>
                <span>Contacter par Email</span>
            </a>
        </div>

        <!-- Management -->
        <div class="glass p-6 rounded-3xl border {{ $reclamation->agent_id ? 'border-blue-500/20' : 'border-amber-500/20 shadow-[0_0_20px_rgba(245,158,11,0.1)]' }}">
            <h4 class="text-sm font-bold {{ $reclamation->agent_id ? 'text-blue-500' : 'text-amber-500' }} uppercase mb-4 tracking-widest">Actions sur le dossier</h4>
            
            @if(!$reclamation->agent_id)
            <div class="p-4 bg-amber-500/10 rounded-2xl border border-amber-500/20 mb-6">
                <p class="text-xs text-amber-500 font-medium mb-4">Ce ticket n'est pas encore assigné. Voulez-vous le prendre en charge ?</p>
                <form action="{{ route('agent.reclamations.prendre', $reclamation) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-amber-500/20">
                        <i class="fa-solid fa-hand-holding-hand mr-2"></i> Prendre en charge
                    </button>
                </form>
            </div>
            @endif

            @if($reclamation->agent_id === auth()->id())
            <form action="{{ route('agent.reclamations.statut', $reclamation) }}" method="POST">
                @csrf
                <label class="block text-xs font-bold text-slate-500 mb-2">Mettre à jour le Statut</label>
                <select name="statut" onchange="toggleNote(this.value)" class="w-full bg-slate-800 border border-white/10 p-3 rounded-xl text-sm outline-none mb-4 focus:ring-1 focus:ring-primary shadow-inner">
                    <option value="en_cours" {{ $reclamation->statut == 'en_cours' ? 'selected' : '' }}>En cours de traitement</option>
                    <option value="resolue" {{ $reclamation->statut == 'resolue' ? 'selected' : '' }}>Résolue</option>
                    <option value="fermee" {{ $reclamation->statut == 'fermee' ? 'selected' : '' }}>Fermée (Dossier clos)</option>
                </select>

                <div id="resolution-note" class="{{ in_array($reclamation->statut, ['resolue', 'fermee']) ? '' : 'hidden' }} mt-2">
                    <label class="block text-xs font-bold text-slate-500 mb-2">Note de Résolution</label>
                    <textarea name="note_resolution" class="w-full bg-slate-800 border border-white/10 p-4 rounded-xl text-sm outline-none placeholder:text-slate-600" rows="3" placeholder="Expliquez brièvement comment le problème a été résolu...">{{ $reclamation->note_resolution }}</textarea>
                </div>

                <button type="submit" class="w-full mt-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-2xl hover:shadow-lg hover:shadow-blue-500/20 transition-all">
                    Enregistrer la mise à jour
                </button>
            </form>
            @else
            <div class="text-center py-4">
                <p class="text-xs text-slate-500 italic">Vous devez prendre en charge ce ticket pour le modifier.</p>
            </div>
            @endif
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
