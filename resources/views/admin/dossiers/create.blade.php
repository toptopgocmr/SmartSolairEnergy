@extends('admin.layouts.app')

@section('title', 'Nouvelle fiche')

@section('content')
    <h1>Nouvelle fiche d'expertise technique</h1>
    <p class="muted">Remplissez la fiche directement depuis l'espace admin (identique à la fiche terrain).</p>

    <form method="POST" action="{{ route('admin.dossiers.store') }}">
        @csrf

        <div class="card">
            <div class="section-title">1. Identification du projet</div>
            <div class="grid cols-2">
                <div>
                    <label>Agent responsable</label>
                    <select name="agent_id" required>
                        @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}" @selected(old('agent_id', auth()->id()) == $agent->id)>{{ $agent->name }} ({{ $agent->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Responsable technique</label>
                    <input type="text" name="responsable_technique" value="{{ old('responsable_technique') }}">
                </div>
                <div>
                    <label>Date d'intervention</label>
                    <input type="date" name="date_intervention" value="{{ old('date_intervention', now()->toDateString()) }}" required>
                </div>
                <div>
                    <label>Heure</label>
                    <input type="time" name="heure_intervention" value="{{ old('heure_intervention') }}">
                </div>
            </div>

            <div class="grid cols-2" style="margin-top:14px;">
                <div>
                    <label>Nom du client</label>
                    <input type="text" name="client_nom" value="{{ old('client_nom') }}" required>
                </div>
                <div>
                    <label>Téléphone client</label>
                    <input type="text" name="client_telephone" value="{{ old('client_telephone') }}">
                </div>
                <div>
                    <label>Email client</label>
                    <input type="email" name="client_email" value="{{ old('client_email') }}">
                </div>
                <div>
                    <label>Adresse client</label>
                    <input type="text" name="client_adresse" value="{{ old('client_adresse') }}">
                </div>
            </div>

            <div class="section-title">2. Nature du site</div>
            <div class="grid cols-2">
                <div>
                    <label>Type de site</label>
                    <select name="type_site">
                        <option value="">—</option>
                        @foreach (['maison','appartement','bureaux','coworking','commerce','industrie','hotel','hopital'] as $v)
                            <option value="{{ $v }}" @selected(old('type_site') === $v)>{{ ucfirst($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Niveaux</label>
                    <select name="niveaux">
                        <option value="">—</option>
                        @foreach (['rdc' => 'RDC', 'r1' => 'R+1', 'r2' => 'R+2', 'r3_plus' => 'R+3 ou plus'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('niveaux') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="section-title">3. Objectif du client</div>
            <div style="display:flex; flex-wrap:wrap; gap:14px;">
                @foreach (['reduire_facture' => 'Réduire la facture E²C', 'continuite_service' => 'Continuité de service', 'remplacer_groupe' => 'Remplacer le groupe', 'soulager_groupe' => 'Soulager le groupe', 'hybride' => 'Installation hybride', 'autonome' => 'Installation autonome'] as $v => $l)
                    <label style="display:flex; align-items:center; gap:6px; font-weight:500;">
                        <input type="checkbox" name="objectifs[]" value="{{ $v }}" style="width:auto;"> {{ $l }}
                    </label>
                @endforeach
            </div>

            <div class="section-title">4. Réseau électrique</div>
            <div class="grid cols-4">
                <div>
                    <label>Type de réseau</label>
                    <select name="type_reseau">
                        <option value="">—</option>
                        <option value="monophase" @selected(old('type_reseau') === 'monophase')>Monophasé</option>
                        <option value="triphase" @selected(old('type_reseau') === 'triphase')>Triphasé</option>
                    </select>
                </div>
                <div><label>Tension (V)</label><input type="number" step="0.01" name="tension_v" value="{{ old('tension_v') }}"></div>
                <div><label>Fréquence (Hz)</label><input type="number" step="0.01" name="frequence_hz" value="{{ old('frequence_hz') }}"></div>
                <div><label>Puissance souscrite (kVA)</label><input type="number" step="0.01" name="puissance_souscrite_kva" value="{{ old('puissance_souscrite_kva') }}"></div>
            </div>
            <label style="display:flex; align-items:center; gap:6px; margin-top:12px; font-weight:500;">
                <input type="checkbox" name="facture_e2c" value="1" style="width:auto;"> Facture E²C disponible
            </label>

            <div class="section-title">5. Groupe électrogène</div>
            <div class="grid cols-3">
                <div><label>Marque</label><input type="text" name="groupe_marque" value="{{ old('groupe_marque') }}"></div>
                <div><label>Puissance (kVA)</label><input type="number" step="0.01" name="groupe_puissance_kva" value="{{ old('groupe_puissance_kva') }}"></div>
                <div><label>Année</label><input type="text" name="groupe_annee" value="{{ old('groupe_annee') }}"></div>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:12px;">
                @foreach (['sous_dimensionne' => 'Sous-dimensionné', 'surcharge' => 'Surcharge', 'forte_consommation' => 'Forte consommation', 'pannes' => 'Pannes'] as $v => $l)
                    <label style="display:flex; align-items:center; gap:6px; font-weight:500;">
                        <input type="checkbox" name="groupe_problemes[]" value="{{ $v }}" style="width:auto;"> {{ $l }}
                    </label>
                @endforeach
            </div>

            <div class="section-title">6. Inventaire des charges</div>
            <table id="charges-table">
                <thead><tr><th>Équipement</th><th>Précision (si "autres")</th><th style="width:80px;">Qté</th><th style="width:120px;">Puissance (W)</th><th style="width:110px;">Priorité</th><th></th></tr></thead>
                <tbody id="charges-body"></tbody>
            </table>
            <button type="button" class="btn secondaire" id="ajouter-charge" style="margin-top:10px;">+ Ajouter un équipement</button>

            <div class="section-title">7. Mesures électriques</div>
            <div class="grid cols-3">
                <div><label>Tension P1 (V)</label><input type="number" step="0.01" name="tension_p1" value="{{ old('tension_p1') }}"></div>
                <div><label>Tension P2 (V)</label><input type="number" step="0.01" name="tension_p2" value="{{ old('tension_p2') }}"></div>
                <div><label>Tension P3 (V)</label><input type="number" step="0.01" name="tension_p3" value="{{ old('tension_p3') }}"></div>
                <div><label>Courant (A)</label><input type="number" step="0.01" name="courant_a" value="{{ old('courant_a') }}"></div>
                <div><label>Fréquence (Hz)</label><input type="number" step="0.01" name="frequence_mesuree_hz" value="{{ old('frequence_mesuree_hz') }}"></div>
                <div><label>Facteur de puissance</label><input type="number" step="0.01" name="facteur_puissance" value="{{ old('facteur_puissance') }}"></div>
                <div><label>P (kW)</label><input type="number" step="0.01" name="puissance_active_kw" value="{{ old('puissance_active_kw') }}"></div>
                <div><label>S (kVA)</label><input type="number" step="0.01" name="puissance_apparente_kva" value="{{ old('puissance_apparente_kva') }}"></div>
                <div><label>Q (kVAr)</label><input type="number" step="0.01" name="puissance_reactive_kvar" value="{{ old('puissance_reactive_kvar') }}"></div>
            </div>

            <div class="section-title">8. Analyse de la toiture</div>
            <div class="grid cols-4">
                <div>
                    <label>Type de toiture</label>
                    <select name="type_toiture">
                        <option value="">—</option>
                        @foreach (['tole' => 'Tôle', 'beton' => 'Béton', 'terrasse' => 'Terrasse', 'bac_acier' => 'Bac acier'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('type_toiture') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label>Orientation</label><input type="text" name="orientation" value="{{ old('orientation') }}"></div>
                <div><label>Inclinaison (°)</label><input type="number" step="0.01" name="inclinaison_deg" value="{{ old('inclinaison_deg') }}"></div>
                <div><label>Surface (m²)</label><input type="number" step="0.01" name="surface_m2" value="{{ old('surface_m2') }}"></div>
            </div>
            <div style="margin-top:12px; max-width:260px;">
                <label>Ombrage</label>
                <select name="ombrage">
                    <option value="">—</option>
                    @foreach (['aucun' => 'Aucun', 'faible' => 'Faible', 'important' => 'Important'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('ombrage') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="section-title">9. Documents & photos</div>
            <p class="muted">Les photos et documents pourront être ajoutés depuis l'application terrain, ou plus tard depuis cette fiche.</p>

            <div class="section-title">10. Recommandation préliminaire</div>
            <div class="grid cols-4">
                <div>
                    <label>Type</label>
                    <select name="recommandation_type">
                        <option value="">—</option>
                        @foreach (['hybride' => 'Hybride', 'autonome' => 'Autonome', 'reseau' => 'Réseau'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('recommandation_type') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label>Puissance PV (kWc)</label><input type="number" step="0.01" name="puissance_pv_kwc" value="{{ old('puissance_pv_kwc') }}"></div>
                <div><label>Onduleur</label><input type="text" name="onduleur" value="{{ old('onduleur') }}"></div>
                <div><label>Batteries</label><input type="text" name="batteries" value="{{ old('batteries') }}"></div>
            </div>

            <div class="section-title">11. Observations</div>
            <textarea name="observations" rows="4">{{ old('observations') }}</textarea>

            <div style="margin-top:22px;">
                <button type="submit" class="btn">Enregistrer la fiche</button>
                <a href="{{ route('admin.dossiers.index') }}" class="btn secondaire">Annuler</a>
            </div>
        </div>
    </form>

    <template id="charge-template">
        <tr>
            <td>
                <select name="equipement[__i__]">
                    <option value="">—</option>
                    @foreach (['splits','ordinateurs','eclairage','serveurs','pompes','imprimantes','refrigerateurs','autres'] as $eq)
                        <option value="{{ $eq }}">{{ ucfirst($eq) }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="equipement_autre[__i__]" placeholder="Libellé si 'autres'"></td>
            <td><input type="number" name="quantite[__i__]" value="1"></td>
            <td><input type="number" step="0.01" name="puissance_w[__i__]"></td>
            <td>
                <select name="priorite[__i__]">
                    <option value="haute">Haute</option>
                    <option value="moyenne" selected>Moyenne</option>
                    <option value="basse">Basse</option>
                </select>
            </td>
            <td><button type="button" class="btn secondaire supprimer-charge">✕</button></td>
        </tr>
    </template>

    <script>
        let compteurCharges = 0;
        const chargesBody = document.getElementById('charges-body');
        const chargeModele = document.getElementById('charge-template').innerHTML;

        function ajouterLigneCharge() {
            const html = chargeModele.replaceAll('__i__', compteurCharges);
            const tmp = document.createElement('tbody');
            tmp.innerHTML = html;
            chargesBody.appendChild(tmp.firstElementChild);
            compteurCharges++;
        }

        document.getElementById('ajouter-charge').addEventListener('click', ajouterLigneCharge);
        chargesBody.addEventListener('click', (e) => {
            if (e.target.classList.contains('supprimer-charge')) {
                e.target.closest('tr').remove();
            }
        });

        ajouterLigneCharge();
    </script>
@endsection
