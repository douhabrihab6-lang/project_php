@extends('layouts.app')

@section('page_title', 'Gestion des Interventions')

@section('content')
<div class="glass p-8 rounded-3xl mb-8 flex justify-between items-center border border-[var(--glass-border)]">
    <div>
        <h3 class="text-xl font-bold text-[var(--text-main)]">File d'Intervention</h3>
        <p class="text-slate-500 text-sm">Gérez vos tickets assignés et les nouvelles demandes de vos catégories.</p>
    </div>
    <div class="flex space-x-2">
        <a href="{{ route('agent.reclamations.index', ['statut' => 'en_cours']) }}" class="px-4 py-2 bg-blue-500/10 text-blue-500 rounded-xl text-xs font-bold uppercase hover:bg-blue-500/20 transition-all border border-blue-500/20">En cours</a>
        <a href="{{ route('agent.reclamations.index', ['statut' => 'resolue']) }}" class="px-4 py-2 bg-secondary/10 text-secondary rounded-xl text-xs font-bold uppercase hover:bg-secondary/20 transition-all border border-secondary/20">Résolues</a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($reclamations as $ticket)
    <div class="glass p-6 rounded-3xl group hover:border-primary/50 transition-all flex flex-col h-full border border-[var(--glass-border)] shadow-xl relative overflow-hidden">
        @if(!$ticket->agent_id)
            <div class="absolute -right-12 top-4 rotate-45 bg-amber-500 text-white text-[8px] font-black py-1 px-12 uppercase tracking-tighter shadow-lg">
                Non Assigné
            </div>
        @endif
        
        <div class="flex justify-between items-start mb-4">
            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-white/5 text-slate-400">#{{ $ticket->id }}</span>
            @php
                $statColors = [
                    'nouvelle' => 'bg-amber-500',
                    'en_cours' => 'bg-blue-500',
                    'resolue' => 'bg-emerald-500',
                    'fermee' => 'bg-slate-700'
                ];
            @endphp
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full {{ $statColors[$ticket->statut] ?? 'bg-slate-500' }}"></div>
                <span class="text-[10px] font-bold uppercase text-[var(--text-main)]">{{ $ticket->statut }}</span>
            </div>
        </div>

        <h4 class="text-lg font-bold mb-2 group-hover:text-primary transition-colors line-clamp-1">{{ $ticket->titre }}</h4>
        <p class="text-sm text-slate-400 mb-6 line-clamp-3 flex-grow">{{ $ticket->description }}</p>

        <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-auto">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-[10px] font-bold text-slate-500">
                    {{ substr($ticket->client->name, 0, 2) }}
                </div>
                <span class="text-xs font-medium text-slate-300">{{ $ticket->client->name }}</span>
            </div>
            <a href="{{ route('agent.reclamations.show', $ticket) }}" class="px-4 py-2 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-xl text-xs font-bold transition-all">
                Traiter <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-full glass p-12 text-center rounded-3xl">
        <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-600 text-2xl">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <p class="text-slate-500 italic">Aucune réclamation ne vous est assignée pour le moment.</p>
    </div>
    @endforelse
</div>

@if($reclamations->hasPages())
<div class="mt-8 bg-white/5 p-4 rounded-2xl">
    {{ $reclamations->links() }}
</div>
@endif
@endsection
