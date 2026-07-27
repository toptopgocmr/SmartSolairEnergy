<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->withCount('dossiers')->orderBy('name');

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            });
        }

        $agents = $query->paginate(20)->withQueryString();

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'in:admin,agent'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'actif' => true,
        ]);

        return redirect()->route('admin.agents.index')->with('success', 'Compte créé avec succès.');
    }

    public function edit(User $agent)
    {
        return view('admin.agents.edit', compact('agent'));
    }

    public function update(Request $request, User $agent)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($agent->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'in:admin,agent'],
        ]);

        $agent->update($data);

        return redirect()->route('admin.agents.index')->with('success', 'Compte mis à jour.');
    }

    public function toggleStatut(Request $request, User $agent)
    {
        if ($agent->id === $request->user()->id) {
            return back()->with('success', "Vous ne pouvez pas bloquer votre propre compte.");
        }

        $agent->update(['actif' => ! $agent->actif]);

        return back()->with('success', $agent->actif ? 'Compte débloqué.' : 'Compte bloqué.');
    }

    public function reinitialiserMotDePasse(Request $request, User $agent)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ]);

        $agent->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', "Mot de passe de {$agent->name} réinitialisé.");
    }
}
