@extends('layouts.app')

@section('page_title', 'Notifications')

@section('content')
<div class="glass p-8 rounded-3xl mb-8 flex justify-between items-center border border-[var(--glass-border)]">
    <div>
        <h3 class="text-xl font-bold text-[var(--text-main)]">Centre de Notifications</h3>
        <p class="text-slate-500 text-sm">Retrouvez toutes les activités liées à vos réclamations.</p>
    </div>
    @if(auth()->user()->unreadNotifications->count() > 0)
    <form action="{{ route('notifications.markAsRead') }}" method="POST">
        @csrf
        <button type="submit" class="px-6 py-2.5 bg-primary/10 text-primary rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-primary hover:text-white transition-all border border-primary/20">
            Tout marquer comme lu
        </button>
    </form>
    @endif
</div>

<div class="space-y-4">
    @forelse($notifications as $notification)
        @php
            $routeName = match(auth()->user()->role) {
                'admin' => 'admin.reclamations.show',
                'agent' => 'agent.reclamations.show',
                default => 'client.reclamations.show',
            };
            $reclamationId = $notification->data['reclamation_id'] ?? null;
            $isUnread = $notification->unread();
        @endphp
        
        <div class="glass p-6 rounded-3xl border {{ $isUnread ? 'border-primary/30 bg-primary/5' : 'border-[var(--glass-border)]' }} group transition-all">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 rounded-2xl {{ $isUnread ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white/5 text-slate-400' }} flex items-center justify-center text-xl shrink-0">
                        @php
                            $icon = match($notification->data['type'] ?? '') {
                                'new_reclamation' => 'fa-plus',
                                'new_comment' => 'fa-comment-dots',
                                'assignment' => 'fa-user-check',
                                'status_update' => 'fa-arrows-rotate',
                                default => 'fa-bell',
                            };
                        @endphp
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-[var(--text-main)] mb-1 group-hover:text-primary transition-colors">
                            {{ $notification->data['message'] ?? 'Nouvelle activité' }}
                        </p>
                        <div class="flex items-center space-x-4">
                            <span class="text-xs text-slate-500 font-medium">
                                <i class="fa-regular fa-clock mr-1"></i> {{ $notification->created_at->diffForHumans() }}
                            </span>
                            @if(isset($notification->data['client_name']))
                                <span class="text-xs text-slate-500 font-medium">
                                    <i class="fa-regular fa-user mr-1"></i> Client: {{ $notification->data['client_name'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($reclamationId)
                <a href="{{ route($routeName, $reclamationId) }}" class="px-5 py-2 bg-white/5 text-slate-400 hover:bg-primary hover:text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                    Voir détails
                </a>
                @endif
            </div>
        </div>
    @empty
        <div class="glass p-12 text-center rounded-3xl">
            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-600 text-2xl">
                <i class="fa-solid fa-bell-slash"></i>
            </div>
            <p class="text-slate-500 italic">Aucune notification pour le moment.</p>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $notifications->links() }}
</div>
@endsection
