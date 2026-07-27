@extends('admin.layouts.app')

@section('title', 'Nouveau compte')

@section('content')
    <h1>Nouveau compte</h1>
    <p class="muted">Créer un accès agent terrain (app mobile) ou administrateur (espace web).</p>

    <form method="POST" action="{{ route('admin.agents.store') }}" class="card" style="max-width:520px;">
        @csrf

        <label>Nom complet</label>
        <input type="text" name="name" value="{{ old('name') }}" required style="margin-bottom:14px;">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required style="margin-bottom:14px;">

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}" style="margin-bottom:14px;">

        <label>Rôle</label>
        <select name="role" style="margin-bottom:14px;">
            <option value="agent" @selected(old('role', 'agent') === 'agent')>Agent terrain</option>
            <option value="admin" @selected(old('role') === 'admin')>Administrateur</option>
        </select>

        <label>Mot de passe</label>
        <input type="password" name="password" minlength="8" required style="margin-bottom:14px;">

        <div style="margin-top:10px;">
            <button type="submit" class="btn">Créer le compte</button>
            <a href="{{ route('admin.agents.index') }}" class="btn secondaire">Annuler</a>
        </div>
    </form>
@endsection
