@extends('layouts.app')

@section('page_title', 'Tableau de Bord Administratif')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Cards -->
    <div class="glass-card p-6 border-l-4 border-l-primary group hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">Total Réclamations</p>
                <h3 class="text-3xl font-black text-[var(--text-main)]">{{ $stats['total'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-ticket"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-[10px] font-bold uppercase tracking-wider text-slate-500">
            <span class="text-secondary flex items-center mr-2"><i class="fa-solid fa-arrow-up mr-1 text-[8px]"></i> 12%</span>
            <span>depuis le mois dernier</span>
        </div>
    </div>

    <div class="glass-card p-6 border-l-4 border-l-yellow-500 group hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">Nouvelles</p>
                <h3 class="text-3xl font-black text-yellow-500">{{ $stats['nouvelles'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-500/10 rounded-2xl flex items-center justify-center text-yellow-500 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-plus-circle"></i>
            </div>
        </div>
        <div class="mt-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">
            Action requise immédiate
        </div>
    </div>

    <div class="glass-card p-6 border-l-4 border-l-blue-500 group hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">En Cours</p>
                <h3 class="text-3xl font-black text-blue-500">{{ $stats['en_cours'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-500 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-rotate"></i>
            </div>
        </div>
        <div class="mt-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">
            Suivi par les agents
        </div>
    </div>

    <div class="glass-card p-6 border-l-4 border-l-emerald-500 group hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">Résolues</p>
                <h3 class="text-3xl font-black text-emerald-500">{{ $stats['resolues'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-500 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-check-double"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-[10px] font-bold uppercase tracking-wider text-slate-500">
            <span class="text-emerald-500">{{ number_format(($stats['total'] > 0 ? ($stats['resolues'] / $stats['total']) * 100 : 0), 1) }}%</span>
            <span class="ml-1">taux de succès</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Chart Section -->
    <div class="lg:col-span-2 glass-card p-8 show-anim" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-lg font-black text-[var(--text-main)] uppercase tracking-wider">Activité Mensuelle</h3>
                <p class="text-xs text-slate-500">Evolution des réclamations reçues</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="badge-premium badge-primary">Rapport en direct</span>
            </div>
        </div>
        <div class="h-72">
            <canvas id="mainChart"></canvas>
        </div>
    </div>

    <!-- Quick Stats & Info -->
    <div class="glass-card p-8 show-anim" style="animation-delay: 0.2s">
        <h3 class="text-lg font-black text-[var(--text-main)] uppercase tracking-wider mb-8">Par Statut</h3>
        <div class="h-64 mb-8">
            <canvas id="statusChart"></canvas>
        </div>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-4 bg-white/3 rounded-2xl border border-white/5">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 rounded-full bg-primary shadow-lg shadow-primary/50"></div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Clients</span>
                </div>
                <span class="font-black text-slate-100">{{ $stats['clients'] }}</span>
            </div>
            <div class="flex items-center justify-between p-4 bg-white/3 rounded-2xl border border-white/5">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/50"></div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Agents</span>
                </div>
                <span class="font-black text-slate-100">{{ $stats['agents'] }}</span>
            </div>
        </div>
    </div>

    <!-- Recent Tickets -->
    <div class="lg:col-span-3 glass-card show-anim" style="animation-delay: 0.3s">
        <div class="flex items-center justify-between p-8 border-b border-white/5">
            <div>
                <h3 class="text-lg font-black text-[var(--text-main)] uppercase tracking-wider">Dernières Demandes</h3>
                <p class="text-xs text-slate-500">Réclamations récemment soumises par les clients</p>
            </div>
            <a href="{{ route('admin.reclamations.index') }}" class="btn-premium btn-glass !py-2 !px-4 !text-xs">
                Voir tout <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Titre & Catégorie</th>
                        <th>Client</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th class="text-right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dernieres as $ticket)
                    <tr class="group cursor-pointer" onclick="window.location='{{ route('admin.reclamations.show', $ticket) }}'">
                        <td>
                            <div class="flex flex-col">
                                <span class="font-bold text-[var(--text-main)] group-hover:text-primary transition-colors">{{ $ticket->titre }}</span>
                                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter mt-0.5">{{ $ticket->categorie->nom }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center text-[10px] font-black text-slate-300 border border-white/5">
                                    {{ strtoupper(substr($ticket->client->name, 0, 2)) }}
                                </div>
                                <span class="text-xs font-bold text-[var(--text-main)] opacity-80">{{ $ticket->client->name }}</span>
                            </div>
                        </td>
                        <td>
                            @php
                                $prioConfig = [
                                    'basse' => 'badge-slate',
                                    'normale' => 'badge-info',
                                    'haute' => 'badge-warning',
                                    'urgente' => 'badge-danger'
                                ];
                            @endphp
                            <span class="badge-premium {{ $prioConfig[$ticket->priorite] }}">
                                {{ $ticket->priorite }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statConfig = [
                                    'nouvelle' => 'badge-warning',
                                    'en_cours' => 'badge-info',
                                    'resolue' => 'badge-secondary',
                                    'fermee' => 'badge-slate'
                                ];
                            @endphp
                            <span class="badge-premium {{ $statConfig[$ticket->statut] }}">
                                {{ $ticket->statut }}
                            </span>
                        </td>
                        <td class="text-right text-xs text-slate-500 font-medium">
                            {{ $ticket->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <i class="fa-solid fa-inbox text-slate-700 text-3xl mb-3 block"></i>
                            <p class="text-sm italic text-slate-600">Aucune réclamation récente</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Chart JS Implementation
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('mainChart').getContext('2d');
        const statusCtx = document.getElementById('statusChart').getContext('2d');

        // Main Activity Chart
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($parMois->pluck('label')) !!},
                datasets: [{
                    label: 'Réclamations',
                    data: {!! json_encode($parMois->pluck('total')) !!},
                    borderColor: '#6366f1',
                    borderWidth: 4,
                    pointBackgroundColor: '#6366f1',
                    pointRadius: 6,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(99, 102, 241, 0.1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true,
                        suggestedMax: 5,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }, 
                        border: { display: false },
                        ticks: { stepSize: 1 }
                    },
                    x: { grid: { display: false }, border: { display: false } }
                }
            }
        });

        // Status Distribution Chart
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($parStatut->pluck('statut')) !!},
                datasets: [{
                    data: {!! json_encode($parStatut->pluck('total')) !!},
                    backgroundColor: ['#eab308', '#3b82f6', '#10b981', '#334155'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: 'rgba(148, 163, 184, 1)', padding: 20, usePointStyle: true } }
                },
                cutout: '75%'
            }
        });
    });
</script>
@endsection
