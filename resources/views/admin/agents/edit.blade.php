@extends('admin.layouts.app')

@section('title', 'Modifier ' . $agent->name)

@section('content')
    <h1>Modifier le compte</h1>
    <p class="muted">{{ $agent->email }}</p>

    <form method="POST" action="{{ route('admin.agents.update', $agent) }}" class="card" style="max-width:520px;">
        @csrf
        @method('PUT')

        <label>Nom complet</label>
        <input type="text" name="name" value="{{ old('name', $agent->name) }}" required style="margin-bottom:14px;">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $agent->email) }}" required style="margin-bottom:14px;">

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone', $agent->phone) }}" style="margin-bottom:14px;">

        <label>Rôle</label>
        <select name="role" style="margin-bottom:14px;">
            <option value="agent" @selected(old('role', $agent->role) === 'agent')>Agent terrain</option>
            <option value="admin" @selected(old('role', $agent->role) === 'admin')>Administrateur</option>
        </select>

        <div style="margin-top:10px;">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="{{ route('admin.agents.index') }}" class="btn secondaire">Annuler</a>
        </div>
    </form>

    <div class="card" style="max-width:520px;">
        <h2>Réinitialiser le mot de passe</h2>
        <form method="POST" action="{{ route('admin.agents.reset-password', $agent) }}" style="display:flex; gap:10px; align-items:end; margin-top:10px;">
            @csrf
            <div style="flex:1;">
                <label>Nouveau mot de passe</label>
                <input type="password" name="password" minlength="8" required>
            </div>
            <button type="submit" class="btn orange">Réinitialiser</button>
        </form>
    </div>
@endsection
