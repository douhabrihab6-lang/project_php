@extends('layouts.app')

@section('page_title', 'Mes Réclamations')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h3 class="text-xl font-bold">Suivi de vos demandes</h3>
        <p class="text-slate-500 text-sm italic">Consultez l'état d'avancement de vos dossiers en temps réel.</p>
    </div>
    <a href="{{ route('client.reclamations.create') }}" class="px-6 py-4 bg-gradient-to-r from-primary to-indigo-600 hover:shadow-lg hover:shadow-primary/30 text-white font-bold rounded-2xl transition-all flex items-center justify-center space-x-2 border border-white/10">
        <i class="fa-solid fa-plus-circle"></i>
        <span>Nouvelle Réclamation</span>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($reclamations as $ticket)
    <div class="glass p-6 rounded-3xl group hover:border-primary/50 transition-all flex flex-col h-full border border-white/5 shadow-2xl relative overflow-hidden">
        <!-- Accent bar -->
        <div class="absolute left-0 top-0 h-full w-1" style="background-color: {{ $ticket->categorie->couleur }}"></div>
        
        <div class="flex justify-between items-start mb-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Réf: #{{ $ticket->id }}</span>
            @php
                $statColors = [
                    'nouvelle' => 'bg-yellow-500/20 text-yellow-500',
                    'en_cours' => 'bg-blue-500/20 text-blue-500',
                    'resolue' => 'bg-secondary/20 text-secondary',
                    'fermee' => 'bg-slate-700/50 text-slate-400'
                ];
            @endphp
            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statColors[$ticket->statut] }}">
                {{ $ticket->statut }}
            </span>
        </div>

        <h4 class="text-lg font-bold mb-2 line-clamp-1 group-hover:text-primary transition-colors">{{ $ticket->titre }}</h4>
        <p class="text-sm text-slate-400 mb-6 line-clamp-2 h-10">{{ $ticket->description }}</p>

        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-xl border border-white/5">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-slate-500 uppercase">Catégorie</span>
                    <span class="text-xs font-semibold text-slate-300">{{ $ticket->categorie->nom }}</span>
                </div>
                <div class="flex flex-col items-end">
                    <span class="text-[10px] font-bold text-slate-500 uppercase">Priorité</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $ticket->priorite == 'urgente' ? 'bg-red-500/10 text-red-500' : 'text-slate-400' }}">{{ $ticket->priorite }}</span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-white/5">
                <span class="text-[10px] text-slate-500 italic">{{ $ticket->created_at->diffForHumans() }}</span>
                <a href="{{ route('client.reclamations.show', $ticket) }}" class="text-primary font-bold text-sm hover:underline flex items-center space-x-1">
                    <span>Suivre</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full glass p-12 text-center rounded-3xl border-dashed border-2 border-white/5">
        <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary text-3xl shadow-lg ring-4 ring-primary/5">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <h4 class="text-xl font-bold mb-2">Aucune réclamation trouvée</h4>
        <p class="text-slate-500 mb-8">Vous n'avez pas encore soumis de réclamation. Nos équipes sont là pour vous aider.</p>
        <a href="{{ route('client.reclamations.create') }}" class="inline-flex items-center space-x-2 px-8 py-4 bg-primary text-white font-bold rounded-2xl hover:shadow-xl hover:shadow-primary/20 transition-all">
            <i class="fa-solid fa-paper-plane text-sm"></i>
            <span>Créer ma première demande</span>
        </a>
    </div>
    @endforelse
</div>

@if($reclamations->hasPages())
<div class="mt-8">
    {{ $reclamations->links() }}
</div>
@endif
@endsection
