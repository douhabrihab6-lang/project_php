<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\User;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Reclamation::count(),
            'nouvelles'  => Reclamation::where('statut', 'nouvelle')->count(),
            'en_cours'   => Reclamation::where('statut', 'en_cours')->count(),
            'resolues'   => Reclamation::where('statut', 'resolue')->count(),
            'fermees'    => Reclamation::where('statut', 'fermee')->count(),
            'clients'    => User::where('role', 'client')->count(),
            'agents'     => User::where('role', 'agent')->count(),
            'categories' => Categorie::count(),
        ];

        // Réclamations par mois (6 derniers mois avec remplissage des zéros)
        $parMoisRaw = Reclamation::select(
            DB::raw('MONTH(created_at) as mois'),
            DB::raw('YEAR(created_at) as annee'),
            DB::raw('COUNT(*) as total')
        )
        ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
        ->groupBy('annee', 'mois')
        ->get()
        ->keyBy(fn($item) => $item->annee . '-' . $item->mois);

        $parMois = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $key = $date->year . '-' . $date->month;
            $parMois->push((object)[
                'mois' => $date->month,
                'annee' => $date->year,
                'total' => $parMoisRaw->has($key) ? $parMoisRaw->get($key)->total : 0,
                'label' => $date->translatedFormat('M')
            ]);
        }

        // Réclamations par statut
        $parStatut = Reclamation::select('statut', DB::raw('COUNT(*) as total'))
            ->groupBy('statut')
            ->get();

        // Réclamations par catégorie
        $parCategorie = Reclamation::select('categorie_id', DB::raw('COUNT(*) as total'))
            ->with('categorie')
            ->groupBy('categorie_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Dernières réclamations
        $dernieres = Reclamation::with(['client', 'categorie', 'agent'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'parMois', 'parStatut', 'parCategorie', 'dernieres'));
    }
}
