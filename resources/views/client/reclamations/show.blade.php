@extends('layouts.app')

@section('page_title', 'Suivi de ma Réclamation #' . $reclamation->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="glass p-8 rounded-3xl relative overflow-hidden">
            <!-- Header section -->
            <div class="flex flex-col md:flex-row md:items-start justify-between mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-bold mb-2">{{ $reclamation->titre }}</h3>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-lg uppercase tracking-wider">
                            {{ $reclamation->categorie->nom }}
                        </span>
                        <span class="text-sm text-slate-500 italic">Soumise le {{ $reclamation->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
                <div class="flex flex-col items-end">
                    @php
                        $statColors = [
                            'nouvelle' => 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20',
                            'en_cours' => 'bg-blue-500/10 text-blue-500 border border-blue-500/20',
                            'resolue' => 'bg-secondary/10 text-secondary border border-secondary/20',
                            'fermee' => 'bg-slate-700/50 text-slate-400 border border-white/5'
                        ];
                    @endphp
                    <span class="px-6 py-2 rounded-xl text-xs font-bold uppercase {{ $statColors[$reclamation->statut] }}">
                        {{ $reclamation->statut }}
                    </span>
                    <span class="text-[10px] text-slate-500 mt-1 uppercase font-bold tracking-widest">Statut actuel</span>
                </div>
            </div>

            <!-- Description -->
            <div class="p-6 bg-white/5 rounded-2xl border border-white/5 mb-10 shadow-inner">
                <h4 class="text-xs font-bold text-slate-500 uppercase mb-3 tracking-widest">Votre description originale</h4>
                <p class="text-slate-300 leading-relaxed whitespace-pre-line">{{ $reclamation->description }}</p>
            </div>

            <!-- Note de résolution si résolue -->
            @if($reclamation->note_resolution)
            <div class="p-6 bg-secondary/10 border border-secondary/20 rounded-2xl mb-10 slide-in">
                <h4 class="text-xs font-bold text-secondary uppercase mb-3 tracking-widest flex items-center">
                    <i class="fa-solid fa-check-circle mr-2"></i> Solution apportée par l'équipe
                </h4>
                <p class="text-slate-200 font-medium leading-relaxed">{{ $reclamation->note_resolution }}</p>
            </div>
            @endif

            <!-- Discussion timeline -->
            <div class="space-y-8">
                <h4 class="text-lg font-bold flex items-center space-x-3 pb-4 border-b border-white/5">
                    <div class="w-2 h-8 bg-primary rounded-full"></div>
                    <span>Échanges & Réponses</span>
                </h4>

                <div class="space-y-6">
                    @forelse($reclamation->commentaires as $com)
                    @if(!$com->interne)
                    <div class="flex space-x-4 {{ $com->user->id === auth()->id() ? 'justify-end' : '' }} slide-in">
                        @if($com->user->id !== auth()->id())
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-indigo-600 flex items-center justify-center font-bold text-white shrink-0 shadow-lg shadow-primary/10">
                            {{ substr($com->user->name, 0, 2) }}
                        </div>
                        @endif
                        
                        <div class="flex-1 max-w-[85%] {{ $com->user->id === auth()->id() ? 'text-right' : '' }}">
                            <div class="inline-block p-4 rounded-2xl {{ $com->user->id === auth()->id() ? 'bg-primary/20 text-slate-200 border border-primary/20 rounded-tr-none' : 'bg-white/5 text-slate-300 border border-white/5 rounded-tl-none' }}">
                                <p class="text-sm leading-relaxed">{{ $com->contenu }}</p>
                            </div>
                            <div class="mt-1 flex items-center {{ $com->user->id === auth()->id() ? 'justify-end' : '' }} space-x-2">
                                <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $com->user->name }}</span>
                                <span class="text-[10px] text-slate-600 italic">• {{ $com->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        @if($com->user->id === auth()->id())
                        <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center font-bold text-slate-500 shrink-0">
                            VOUS
                        </div>
                        @endif
                    </div>
                    @endif
                    @empty
                    <div class="py-10 text-center glass rounded-2xl border-dashed border-2 border-white/5">
                        <i class="fa-solid fa-spinner animate-spin text-primary/30 text-2xl mb-4 block"></i>
                        <p class="text-slate-500 italic text-sm">Votre demande est en attente d'une première réponse de nos équipes.</p>
                    </div>
                    @endforelse
                </div>

                <!-- Add Comment Form for client if not archived -->
                @if($reclamation->statut !== 'fermee')
                <div class="mt-12 pt-8 border-t border-white/5">
                    <form action="{{ route('client.reclamations.commenter', $reclamation) }}" method="POST">
                        @csrf
                        <div class="relative group">
                            <textarea name="contenu" required rows="3" 
                                class="w-full p-5 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-primary/50 outline-none transition-all placeholder:text-slate-600 outline-none shadow-inner"
                                placeholder="Ajouter un complément d'information ou répondre à l'agent..."></textarea>
                            <div class="mt-4 flex justify-between items-center">
                                <p class="text-[10px] text-slate-500 max-w-xs italic leading-tight">Nos agents traitent votre demande dans les plus brefs délais.</p>
                                <button type="submit" class="px-8 py-3 bg-primary hover:bg-primary/80 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-primary/10">
                                    Répondre <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <!-- Agent en charge -->
        <div class="glass p-8 rounded-3xl border border-white/5 relative overflow-hidden">
            <h4 class="text-xs font-bold text-slate-500 uppercase mb-6 tracking-widest text-center">Interlocuteur Dédié</h4>
            @if($reclamation->agent)
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-primary/30 to-secondary/30 mx-auto mb-4 p-1">
                        <div class="w-full h-full bg-dark rounded-full flex items-center justify-center text-primary font-bold text-2xl uppercase border-2 border-white/10">
                            {{ substr($reclamation->agent->name, 0, 2) }}
                        </div>
                    </div>
                    <p class="text-lg font-bold text-slate-200">{{ $reclamation->agent->name }}</p>
                    <p class="text-xs text-secondary font-bold uppercase tracking-wider mb-6">Agent de Support</p>
                    <p class="text-xs text-slate-500 leading-relaxed">Cet agent s'occupe personnellement de votre dossier jusqu'à sa résolution complète.</p>
                </div>
            @else
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-white/5 rounded-full mx-auto flex items-center justify-center mb-4 text-slate-500 animate-pulse">
                        <i class="fa-solid fa-headset text-2xl"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-300">Assignation en cours</p>
                    <p class="text-xs text-slate-500 mt-2">Un agent sera bientôt attitré à votre dossier.</p>
                </div>
            @endif
        </div>

        <!-- Récapitulatif -->
        <div class="glass p-8 rounded-3xl">
            <h4 class="text-xs font-bold text-slate-500 uppercase mb-6 tracking-widest">Récapitulatif</h4>
            <div class="space-y-4">
                <div class="flex flex-col p-4 bg-white/5 rounded-2xl">
                    <span class="text-[10px] text-slate-500 uppercase font-bold mb-1">Impact</span>
                    <span class="text-sm font-bold flex items-center {{ $reclamation->priorite == 'urgente' ? 'text-red-500' : 'text-slate-300' }}">
                        <i class="fa-solid fa-bolt-lightning mr-2 text-[10px]"></i> {{ ucfirst($reclamation->priorite) }}
                    </span>
                </div>
                <div class="flex flex-col p-4 bg-white/5 rounded-2xl">
                    <span class="text-[10px] text-slate-500 uppercase font-bold mb-1">Référence</span>
                    <span class="text-sm font-mono text-slate-300">REC-{{ str_pad($reclamation->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-white/10">
                <p class="text-[10px] text-slate-500 italic text-center leading-relaxed">Besoin d'aide supplémentaire ?<br>Consultez notre FAQ ou contactez le support général.</p>
            </div>
        </div>
    </div>
</div>
@endsection
