@extends('admin.layouts.app')

@section('title', 'Agents')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
        <div>
            <h1>Agents & administrateurs</h1>
            <p class="muted">Gérez les comptes qui accèdent à l'application terrain et à l'espace admin.</p>
        </div>
        <a href="{{ route('admin.agents.create') }}" class="btn">+ Nouveau compte</a>
    </div>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (nom, email)" value="{{ request('q') }}">
            <button class="btn secondaire" type="submit">Rechercher</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Fiches</th>
                    <th>Statut</th>
                    <th style="width:340px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($agents as $agent)
                    <tr>
                        <td>{{ $agent->name }}</td>
                        <td>{{ $agent->email }}</td>
                        <td>{{ $agent->phone ?? '—' }}</td>
                        <td><span class="badge {{ $agent->role === 'admin' ? 'orange' : '' }}">{{ $agent->role }}</span></td>
                        <td>{{ $agent->dossiers_count }}</td>
                        <td>
                            @if ($agent->actif)
                                <span class="badge">Actif</span>
                            @else
                                <span class="badge rouge">Bloqué</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                                <a href="{{ route('admin.agents.edit', $agent) }}" class="btn secondaire" style="padding:5px 10px; font-size:12px;">Modifier</a>

                                <form method="POST" action="{{ route('admin.agents.toggle', $agent) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn secondaire" style="padding:5px 10px; font-size:12px;">
                                        {{ $agent->actif ? 'Bloquer' : 'Débloquer' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.agents.reset-password', $agent) }}" style="display:flex; gap:4px; align-items:center;">
                                    @csrf
                                    <input type="password" name="password" placeholder="Nouveau mot de passe" minlength="8" required style="width:150px; padding:5px 8px; font-size:12px;">
                                    <button type="submit" class="btn secondaire" style="padding:5px 10px; font-size:12px;">Réinitialiser</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Aucun compte trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $agents->links() }}</div>
    </div>
@endsection
