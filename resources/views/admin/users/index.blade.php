@extends('layouts.app')

@section('page_title', 'Gestion des Utilisateurs')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-8 show-anim">
    <div class="glass-card flex p-1.5 rounded-2xl border-white/5">
        <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ !request('role') ? 'bg-primary text-white shadow-xl shadow-primary/20' : 'text-slate-500 hover:text-slate-200' }}">Tous</a>
        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request('role') == 'admin' ? 'bg-red-500 text-white shadow-xl shadow-red-500/20' : 'text-slate-500 hover:text-slate-200' }}">Admins</a>
        <a href="{{ route('admin.users.index', ['role' => 'agent']) }}" class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request('role') == 'agent' ? 'bg-blue-500 text-white shadow-xl shadow-blue-500/20' : 'text-slate-500 hover:text-slate-200' }}">Agents</a>
        <a href="{{ route('admin.users.index', ['role' => 'client']) }}" class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request('role') == 'client' ? 'bg-secondary text-white shadow-xl shadow-secondary/20' : 'text-slate-500 hover:text-slate-200' }}">Clients</a>
    </div>
    
    <button onclick="document.getElementById('modal-user').classList.remove('hidden')" class="btn-premium btn-primary !py-3.5 !rounded-2xl shadow-2xl shadow-primary/20">
        <i class="fa-solid fa-user-plus mr-2 text-xs"></i> Nouvel Utilisateur
    </button>
</div>

<!-- Modal Modernisé -->
<div id="modal-user" class="fixed inset-0 bg-slate-950/90 backdrop-blur-md z-[100] flex items-center justify-center p-4 transition-all duration-300 hidden">
    <div class="glass-card w-full max-w-lg p-8 rounded-[2.5rem] shadow-[0_0_50px_-12px_rgba(99,102,241,0.3)] relative border-white/10 show-anim">
        <button onclick="document.getElementById('modal-user').classList.add('hidden')" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center rounded-2xl bg-white/5 text-slate-400 hover:bg-red-500/10 hover:text-red-500 transition-all">
            <i class="fa-solid fa-xmark"></i>
        </button>
        
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shadow-inner">
                <i class="fa-solid fa-user-gear text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-black text-white uppercase tracking-tight">Nouvel Utilisateur</h3>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Configuration du compte système</p>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nom Complet</label>
                    <input type="text" name="name" required class="input-premium !py-3.5 !rounded-2xl" placeholder="ex: Jean Dupont">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Adresse Email</label>
                    <input type="email" name="email" required class="input-premium !py-3.5 !rounded-2xl" placeholder="jean@exemple.com">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Rôle Système</label>
                    <select name="role" required class="select-premium !py-3.5 !rounded-2xl">
                        <option value="client">Client</option>
                        <option value="agent">Agent</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Téléphone</label>
                    <input type="text" name="phone" class="input-premium !py-3.5 !rounded-2xl" placeholder="+212 ...">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Mot de Passe Sécurisé</label>
                    <input type="password" name="password" required class="input-premium !py-3.5 !rounded-2xl" placeholder="••••••••">
                </div>
            </div>
            <button type="submit" class="btn-premium btn-primary w-full !py-4 !rounded-2xl mt-6 shadow-xl shadow-primary/20 font-black uppercase tracking-widest">
                Créer le compte
            </button>
        </form>
    </div>
</div>

<div class="glass-card show-anim" style="animation-delay: 0.1s">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th>Identité de l'Utilisateur</th>
                    <th>Rôle & Autorisations</th>
                    <th>Coordonnées</th>
                    <th>Date d'Adhésion</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="group">
                    <td>
                        <div class="flex items-center space-x-4">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-white/5 flex items-center justify-center font-black text-slate-400 shadow-inner group-hover:from-primary/20 group-hover:to-primary/10 group-hover:text-primary transition-all">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div class="flex flex-col">
                                <span class="font-black text-slate-100 group-hover:text-primary transition-all">{{ $user->name }}</span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php
                            $roleConfig = [
                                'admin' => ['class' => 'badge-danger', 'label' => 'Administrateur'],
                                'agent' => ['class' => 'badge-info', 'label' => 'Agent Support'],
                                'client' => ['class' => 'badge-secondary', 'label' => 'Client']
                            ];
                            $rc = $roleConfig[$user->role] ?? ['class' => 'badge-slate', 'label' => $user->role];
                        @endphp
                        <span class="badge-premium {{ $rc['class'] }} !px-3 !py-1 shadow-lg border-white/5">
                            {{ $rc['label'] }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-[9px] text-slate-600"></i>
                            <span class="text-xs font-bold text-slate-400">{{ $user->phone ?? '———' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-slate-300">{{ $user->created_at->format('d M Y') }}</span>
                            <span class="text-[9px] font-bold text-slate-600 uppercase tracking-tighter">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="flex items-center justify-end space-x-2">
                             <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Confirmer la suppression irréversible ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white/5 text-slate-500 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-all border border-white/5 shadow-lg group-active:scale-90">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-6 border-t border-white/5">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
