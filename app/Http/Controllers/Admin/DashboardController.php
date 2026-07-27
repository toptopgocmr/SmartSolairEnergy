<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devis;
use App\Models\Dossier;
use App\Models\Facture;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'dossiers_total' => Dossier::count(),
            'dossiers_soumis' => Dossier::where('statut', 'soumis')->count(),
            'devis_en_attente' => Devis::whereIn('statut', ['brouillon', 'envoye'])->count(),
            'factures_impayees' => Facture::whereIn('statut', ['envoyee', 'payee_partiel'])->count(),
            'ca_facture_ttc' => Facture::whereIn('statut', ['payee', 'payee_partiel'])->sum('montant_paye'),
        ];

        $derniersDossiers = Dossier::with(['client', 'agent'])->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'derniersDossiers'));
    }
}
