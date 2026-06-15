<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\Categorie;
use App\Models\User;
use App\Models\Commentaire;
use App\Notifications\ReclamationAssignedNotification;
use App\Notifications\ReclamationStatusUpdatedNotification;

use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reclamation::with(['client', 'agent', 'categorie']);

        if ($request->filled('statut'))    $query->where('statut', $request->statut);
        if ($request->filled('priorite'))  $query->where('priorite', $request->priorite);
        if ($request->filled('categorie')) $query->where('categorie_id', $request->categorie);
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('titre', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $reclamations = $query->orderByDesc('created_at')->paginate(15);
        $categories   = Categorie::orderBy('nom')->get();
        $agents       = User::where('role', 'agent')->orderBy('name')->get();

        return view('admin.reclamations.index', compact('reclamations', 'categories', 'agents'));
    }

    public function show(Reclamation $reclamation)
    {
        $reclamation->load(['client', 'agent', 'categorie', 'commentaires.user']);
        $agents = User::where('role', 'agent')->orderBy('name')->get();
        return view('admin.reclamations.show', compact('reclamation', 'agents'));
    }

    public function assignerAgent(Request $request, Reclamation $reclamation)
    {
        $request->validate(['agent_id' => 'required|exists:users,id']);
        $reclamation->update([
            'agent_id' => $request->agent_id,
            'statut'   => $reclamation->statut === 'nouvelle' ? 'en_cours' : $reclamation->statut,
        ]);

        // Notifier l'agent
        $agent = User::find($request->agent_id);
        $agent->notify(new ReclamationAssignedNotification($reclamation));

        return back()->with('success', 'Agent assigné avec succès.');
    }

    public function changerStatut(Request $request, Reclamation $reclamation)
    {
        $request->validate(['statut' => 'required|in:nouvelle,en_cours,resolue,fermee']);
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

        // Notifier l'agent assigné
        if ($reclamation->agent_id) {
            $reclamation->agent->notify(new \App\Notifications\NewCommentNotification($comment));
        }

        return back()->with('success', 'Commentaire ajouté.');
    }

    public function destroy(Reclamation $reclamation)
    {
        $reclamation->delete();
        return redirect()->route('admin.reclamations.index')->with('success', 'Réclamation supprimée.');
    }
}
