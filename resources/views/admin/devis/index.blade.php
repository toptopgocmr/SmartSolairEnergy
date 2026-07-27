@extends('admin.layouts.app')

@section('title', 'Devis')

@section('content')
    <h1>Devis</h1>
    <p class="muted">Tous les devis émis, tous dossiers confondus.</p>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (n° devis, client)" value="{{ request('q') }}">
            <select name="statut">
                <option value="">Tous les statuts</option>
                @foreach (['brouillon','envoye','accepte','refuse'] as $s)
                    <option value="{{ $s }}" @selected(request('statut') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn secondaire" type="submit">Filtrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>N° Devis</th>
                    <th>Client</th>
                    <th>Dossier</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($devis as $d)
                    <tr>
                        <td>{{ $d->numero_devis }}</td>
                        <td>{{ $d->client->nom ?? '—' }}</td>
                        <td><a href="{{ route('admin.dossiers.show', $d->dossier) }}">{{ $d->dossier->numero_dossier ?? '—' }}</a></td>
                        <td>{{ optional($d->date_devis)->format('d/m/Y') }}</td>
                        <td>{{ number_format($d->total_ttc, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @php
                                $couleur = match($d->statut) { 'accepte' => '', 'envoye' => 'orange', 'refuse' => 'rouge', default => 'gris' };
                            @endphp
                            <span class="badge {{ $couleur }}">{{ $d->statut }}</span>
                        </td>
                        <td><a href="{{ route('admin.devis.show', $d) }}">Voir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Aucun devis pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $devis->links() }}</div>
    </div>
@endsection
