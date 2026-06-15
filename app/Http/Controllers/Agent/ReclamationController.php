<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\Commentaire;
use App\Notifications\ReclamationStatusUpdatedNotification;

use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reclamation::with(['client', 'categorie'])
            ->where(function($q) {
                $q->where('agent_id', auth()->id())
                  ->orWhereNull('agent_id');
            });

        if ($request->filled('statut')) $query->where('statut', $request->statut);

        $reclamations = $query->orderByDesc('created_at')->paginate(15);
        return view('agent.reclamations.index', compact('reclamations'));
    }

    public function show(Reclamation $reclamation)
    {
        // Autoriser si l'agent est assigné OU si la réclamation est non assignée
        $canView = $reclamation->agent_id === auth()->id() || $reclamation->agent_id === null;

        if (!$canView) abort(403);
        $reclamation->load(['client', 'categorie', 'commentaires.user']);
        return view('agent.reclamations.show', compact('reclamation'));
    }

    public function changerStatut(Request $request, Reclamation $reclamation)
    {
        if ($reclamation->agent_id !== auth()->id()) abort(403);
        $request->validate(['statut' => 'required|in:en_cours,resolue,fermee']);
        $data = ['statut' => $request->statut];
        if (in_array($request->statut, ['resolue', 'fermee'])) {
            $data['date_resolution'] = now();
            $data['note_resolution'] = $request->note_resolution;
        }
        $reclamation->update($data);

        // Notifier le client
        $reclamation->client->notify(new ReclamationStatusUpdatedNotification($reclamation));

        return back()->with('success', 'Statut mis à jour.');
    }

    public function commenter(Request $request, Reclamation $reclamation)
    {
        if ($reclamation->agent_id !== auth()->id()) abort(403);
        $request->validate(['contenu' => 'required|string|max:1000']);
        $comment = Commentaire::create([
            'contenu'        => $request->contenu,
            'reclamation_id' => $reclamation->id,
            'user_id'        => auth()->id(),
            'interne'        => $request->boolean('interne'),
        ]);

        // Notifier le client si le commentaire n'est pas interne
        if (!$comment->interne) {
            $reclamation->client->notify(new \App\Notifications\NewCommentNotification($comment));
        }

        // Notifier les admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewCommentNotification($comment));

        return back()->with('success', 'Commentaire ajouté.');
    }

    public function prendreEnCharge(Reclamation $reclamation)
    {
        // Vérifier si déjà assigné
        if ($reclamation->agent_id !== null) {
            return back()->with('error', 'Cette réclamation est déjà assignée à un autre technicien.');
        }



        $reclamation->update([
            'agent_id' => auth()->id(),
            'statut'   => 'en_cours'
        ]);

        return back()->with('success', 'Vous avez pris en charge cette réclamation.');
    }
}
