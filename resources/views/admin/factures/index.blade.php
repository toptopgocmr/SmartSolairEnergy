@extends('admin.layouts.app')

@section('title', 'Factures')

@section('content')
    <h1>Factures</h1>
    <p class="muted">Toutes les factures émises, tous dossiers confondus.</p>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (n° facture, client)" value="{{ request('q') }}">
            <select name="statut">
                <option value="">Tous les statuts</option>
                @foreach (['brouillon','envoyee','payee_partiel','payee','annulee'] as $s)
                    <option value="{{ $s }}" @selected(request('statut') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn secondaire" type="submit">Filtrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Dossier</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Payé</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($factures as $f)
                    <tr>
                        <td>{{ $f->numero_facture }}</td>
                        <td>{{ $f->client->nom ?? '—' }}</td>
                        <td><a href="{{ route('admin.dossiers.show', $f->dossier) }}">{{ $f->dossier->numero_dossier ?? '—' }}</a></td>
                        <td>{{ optional($f->date_facture)->format('d/m/Y') }}</td>
                        <td>{{ number_format($f->total_ttc, 0, ',', ' ') }} FCFA</td>
                        <td>{{ number_format($f->montant_paye, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @php
                                $couleur = match($f->statut) { 'payee' => '', 'payee_partiel', 'envoyee' => 'orange', 'annulee' => 'rouge', default => 'gris' };
                            @endphp
                            <span class="badge {{ $couleur }}">{{ $f->statut }}</span>
                        </td>
                        <td><a href="{{ route('admin.factures.show', $f) }}">Voir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">Aucune facture pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $factures->links() }}</div>
    </div>
@endsection
