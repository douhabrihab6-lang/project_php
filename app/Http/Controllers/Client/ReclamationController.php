<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\Categorie;
use App\Models\Commentaire;
use App\Models\User;
use App\Notifications\NewReclamationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ReclamationController extends Controller
{
    public function index()
    {
        $reclamations = Reclamation::with(['categorie', 'agent'])
            ->where('client_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('client.reclamations.index', compact('reclamations'));
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();
        return view('client.reclamations.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'        => 'required|string|max:200',
            'description'  => 'required|string|max:2000',
            'priorite'     => 'required|in:basse,normale,haute,urgente',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        $data['client_id'] = auth()->id();
        $data['statut']    = 'nouvelle';

        $reclamation = Reclamation::create($data);

        // Notifier les administrateurs
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewReclamationNotification($reclamation));

        // Notifier tous les agents (techniciens)
        $agents = User::where('role', 'agent')->get();
        Notification::send($agents, new NewReclamationNotification($reclamation));

        return redirect()->route('client.reclamations.index')->with('success', 'Réclamation soumise avec succès.');
    }

    public function show(Reclamation $reclamation)
    {
        if ($reclamation->client_id !== auth()->id()) abort(403);
        $reclamation->load(['categorie', 'agent', 'commentaires.user']);
        return view('client.reclamations.show', compact('reclamation'));
    }

    public function commenter(Request $request, Reclamation $reclamation)
    {
        if ($reclamation->client_id !== auth()->id()) abort(403);
        $request->validate(['contenu' => 'required|string|max:1000']);
        $comment = Commentaire::create([
            'contenu'        => $request->contenu,
            'reclamation_id' => $reclamation->id,
            'user_id'        => auth()->id(),
            'interne'        => false,
        ]);

        // Notifier l'agent assigné
        if ($reclamation->agent_id) {
            $reclamation->agent->notify(new \App\Notifications\NewCommentNotification($comment));
        }

        // Notifier les admins
        $admins = User::where('role', 'admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewCommentNotification($comment));

        return back()->with('success', 'Message envoyé.');
    }
}
