@extends('layouts.app')

@section('page_title', 'Liste des Réclamations')

@section('content')
<div class="glass-card p-6 mb-8 show-anim">
    <form action="{{ route('admin.reclamations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Recherche</label>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="input-premium !pl-10 !py-2.5 text-sm"
                    placeholder="Titre, description...">
            </div>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Statut</label>
            <select name="statut" onchange="this.form.submit()" class="select-premium !py-2.5 text-sm">
                <option value="">Tous les statuts</option>
                @foreach(\App\Models\Reclamation::$statuts as $key => $label)
                    <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Catégorie</label>
            <select name="categorie" onchange="this.form.submit()" class="select-premium !py-2.5 text-sm">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('categorie') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn-premium btn-primary w-full !py-2.5 text-sm">
                <i class="fa-solid fa-filter mr-2 text-xs"></i> Filtrer
            </button>
        </div>
    </form>
</div>

<div class="glass-card show-anim" style="animation-delay: 0.1s">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th>Réclamation</th>
                    <th>Client</th>
                    <th>Agent Assigné</th>
                    <th>Priorité & Statut</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reclamations as $ticket)
                <tr class="group">
                    <td>
                        <div class="flex flex-col">
                            <a href="{{ route('admin.reclamations.show', $ticket) }}" class="font-bold text-slate-200 group-hover:text-primary transition-colors">{{ $ticket->titre }}</a>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ $ticket->categorie->nom }}</span>
                                <span class="text-[10px] text-slate-600">•</span>
                                <span class="text-[10px] text-slate-500">{{ $ticket->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center space-x-3 text-slate-300">
                            <div class="w-8 h-8 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[10px] font-black text-slate-400">
                                {{ strtoupper(substr($ticket->client->name, 0, 2)) }}
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold">{{ $ticket->client->name }}</span>
                                <span class="text-[10px] text-slate-500">{{ $ticket->client->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($ticket->agent)
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 rounded-lg bg-primary/10 flex items-center justify-center text-primary text-[10px]">
                                    <i class="fa-solid fa-headset"></i>
                                </div>
                                <span class="text-xs font-semibold text-slate-300">{{ $ticket->agent->name }}</span>
                            </div>
                        @else
                            <div class="flex items-center space-x-2 text-slate-600">
                                <div class="w-6 h-6 rounded-lg bg-white/3 flex items-center justify-center text-[10px]">
                                    <i class="fa-solid fa-user-slash"></i>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-widest">En attente</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="flex flex-col gap-1.5">
                            @php
                                $prioConfig = [
                                    'basse' => 'badge-slate',
                                    'normale' => 'badge-info',
                                    'haute' => 'badge-warning',
                                    'urgente' => 'badge-danger'
                                ];
                                $statConfig = [
                                    'nouvelle' => 'badge-primary',
                                    'en_cours' => 'badge-warning',
                                    'resolue' => 'badge-secondary',
                                    'fermee' => 'badge-slate'
                                ];
                            @endphp
                            <div class="flex items-center gap-2">
                                <span class="badge-premium {{ $prioConfig[$ticket->priorite] }} !px-2 !py-0.5 !text-[9px]">
                                    {{ $ticket->priorite }}
                                </span>
                                <span class="badge-premium {{ $statConfig[$ticket->statut] }} !px-2 !py-0.5 !text-[9px]">
                                    {{ $ticket->statut }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.reclamations.show', $ticket) }}" class="w-8 h-8 flex items-center justify-center bg-white/5 text-slate-400 rounded-xl hover:bg-primary/10 hover:text-primary transition-all border border-white/5">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <form action="{{ route('admin.reclamations.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Supprimer cette réclamation ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white/5 text-slate-500 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-all border border-white/5">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-3xl bg-white/3 border border-white/5 flex items-center justify-center mb-4">
                                <i class="fa-solid fa-magnifying-glass text-slate-700 text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Aucun résultat</p>
                            <p class="text-xs text-slate-600 mt-1">Essayez de modifier vos filtres de recherche</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reclamations->hasPages())
    <div class="p-6 border-t border-white/5">
        {{ $reclamations->links() }}
    </div>
    @endif
</div>
@endsection
