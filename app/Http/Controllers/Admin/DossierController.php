<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Dossier;
use App\Models\User;
use App\Services\NumeroGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DossierController extends Controller
{
    public function index(Request $request)
    {
        $query = Dossier::with(['client', 'agent'])->withCount(['chargeItems', 'documents'])->latest('date_intervention');

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut'));
        }

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('numero_dossier', 'like', "%{$q}%")
                    ->orWhereHas('client', fn ($c) => $c->where('nom', 'like', "%{$q}%"));
            });
        }

        $dossiers = $query->paginate(20)->withQueryString();

        return view('admin.dossiers.index', compact('dossiers'));
    }

    public function create()
    {
        $agents = User::orderBy('name')->get();

        return view('admin.dossiers.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agent_id' => ['required', 'exists:users,id'],

            'client_nom' => ['required', 'string', 'max:255'],
            'client_telephone' => ['nullable', 'string', 'max:50'],
            'client_email' => ['nullable', 'email', 'max:255'],
            'client_adresse' => ['nullable', 'string'],

            'date_intervention' => ['required', 'date'],
            'heure_intervention' => ['nullable'],
            'responsable_technique' => ['nullable', 'string', 'max:255'],

            'type_site' => ['nullable', 'in:maison,appartement,bureaux,coworking,commerce,industrie,hotel,hopital'],
            'niveaux' => ['nullable', 'in:rdc,r1,r2,r3_plus'],

            'objectifs' => ['nullable', 'array'],
            'objectifs.*' => ['in:reduire_facture,continuite_service,remplacer_groupe,soulager_groupe,hybride,autonome'],

            'type_reseau' => ['nullable', 'in:monophase,triphase'],
            'tension_v' => ['nullable', 'numeric'],
            'frequence_hz' => ['nullable', 'numeric'],
            'puissance_souscrite_kva' => ['nullable', 'numeric'],
            'facture_e2c' => ['nullable'],

            'groupe_marque' => ['nullable', 'string', 'max:255'],
            'groupe_puissance_kva' => ['nullable', 'numeric'],
            'groupe_annee' => ['nullable', 'string', 'max:10'],
            'groupe_problemes' => ['nullable', 'array'],
            'groupe_problemes.*' => ['in:sous_dimensionne,surcharge,forte_consommation,pannes'],

            'equipement' => ['nullable', 'array'],
            'equipement.*' => ['nullable', 'in:splits,ordinateurs,eclairage,serveurs,pompes,imprimantes,refrigerateurs,autres'],
            'equipement_autre' => ['nullable', 'array'],
            'quantite' => ['nullable', 'array'],
            'puissance_w' => ['nullable', 'array'],
            'priorite' => ['nullable', 'array'],

            'tension_p1' => ['nullable', 'numeric'],
            'tension_p2' => ['nullable', 'numeric'],
            'tension_p3' => ['nullable', 'numeric'],
            'courant_a' => ['nullable', 'numeric'],
            'frequence_mesuree_hz' => ['nullable', 'numeric'],
            'facteur_puissance' => ['nullable', 'numeric'],
            'puissance_active_kw' => ['nullable', 'numeric'],
            'puissance_apparente_kva' => ['nullable', 'numeric'],
            'puissance_reactive_kvar' => ['nullable', 'numeric'],

            'type_toiture' => ['nullable', 'in:tole,beton,terrasse,bac_acier'],
            'orientation' => ['nullable', 'string', 'max:100'],
            'inclinaison_deg' => ['nullable', 'numeric'],
            'surface_m2' => ['nullable', 'numeric'],
            'ombrage' => ['nullable', 'in:aucun,faible,important'],

            'recommandation_type' => ['nullable', 'in:hybride,autonome,reseau'],
            'puissance_pv_kwc' => ['nullable', 'numeric'],
            'onduleur' => ['nullable', 'string', 'max:255'],
            'batteries' => ['nullable', 'string', 'max:255'],

            'observations' => ['nullable', 'string'],
            'statut' => ['nullable', 'in:brouillon,soumis,valide,devis_envoye,facture_envoyee'],
        ]);

        $dossier = DB::transaction(function () use ($data) {
            $client = Client::create([
                'nom' => $data['client_nom'],
                'telephone' => $data['client_telephone'] ?? null,
                'email' => $data['client_email'] ?? null,
                'adresse' => $data['client_adresse'] ?? null,
            ]);

            $dossier = Dossier::create([
                'numero_dossier' => NumeroGeneratorService::dossier(),
                'client_id' => $client->id,
                'agent_id' => $data['agent_id'],
                'date_intervention' => $data['date_intervention'],
                'heure_intervention' => $data['heure_intervention'] ?? null,
                'responsable_technique' => $data['responsable_technique'] ?? null,
                'type_site' => $data['type_site'] ?? null,
                'niveaux' => $data['niveaux'] ?? null,
                'objectifs' => $data['objectifs'] ?? [],
                'type_reseau' => $data['type_reseau'] ?? null,
                'tension_v' => $data['tension_v'] ?? null,
                'frequence_hz' => $data['frequence_hz'] ?? null,
                'puissance_souscrite_kva' => $data['puissance_souscrite_kva'] ?? null,
                'facture_e2c' => $data['facture_e2c'] ?? false,
                'groupe_marque' => $data['groupe_marque'] ?? null,
                'groupe_puissance_kva' => $data['groupe_puissance_kva'] ?? null,
                'groupe_annee' => $data['groupe_annee'] ?? null,
                'groupe_problemes' => $data['groupe_problemes'] ?? [],
                'tension_p1' => $data['tension_p1'] ?? null,
                'tension_p2' => $data['tension_p2'] ?? null,
                'tension_p3' => $data['tension_p3'] ?? null,
                'courant_a' => $data['courant_a'] ?? null,
                'frequence_mesuree_hz' => $data['frequence_mesuree_hz'] ?? null,
                'facteur_puissance' => $data['facteur_puissance'] ?? null,
                'puissance_active_kw' => $data['puissance_active_kw'] ?? null,
                'puissance_apparente_kva' => $data['puissance_apparente_kva'] ?? null,
                'puissance_reactive_kvar' => $data['puissance_reactive_kvar'] ?? null,
                'type_toiture' => $data['type_toiture'] ?? null,
                'orientation' => $data['orientation'] ?? null,
                'inclinaison_deg' => $data['inclinaison_deg'] ?? null,
                'surface_m2' => $data['surface_m2'] ?? null,
                'ombrage' => $data['ombrage'] ?? null,
                'recommandation_type' => $data['recommandation_type'] ?? null,
                'puissance_pv_kwc' => $data['puissance_pv_kwc'] ?? null,
                'onduleur' => $data['onduleur'] ?? null,
                'batteries' => $data['batteries'] ?? null,
                'observations' => $data['observations'] ?? null,
                'statut' => $data['statut'] ?? 'valide',
            ]);

            foreach ($data['equipement'] ?? [] as $i => $equipement) {
                if (empty($equipement)) {
                    continue;
                }

                $dossier->chargeItems()->create([
                    'equipement' => $equipement,
                    'equipement_autre' => $data['equipement_autre'][$i] ?? null,
                    'quantite' => $data['quantite'][$i] ?? 0,
                    'puissance_w' => $data['puissance_w'][$i] ?? null,
                    'priorite' => $data['priorite'][$i] ?? 'moyenne',
                ]);
            }

            return $dossier;
        });

        return redirect()->route('admin.dossiers.show', $dossier)->with('success', "Fiche {$dossier->numero_dossier} créée avec succès.");
    }

    public function show(Dossier $dossier)
    {
        $dossier->load(['client', 'agent', 'chargeItems', 'documents', 'devis', 'factures']);

        return view('admin.dossiers.show', compact('dossier'));
    }
}
