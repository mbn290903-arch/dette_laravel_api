<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\IndexUsersRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // CREER UN UTILISATEUR
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'active' => $validated['active'],
        ]);
        return response()->json([
            'status' => 201,
            'data' => $user,
            'message' => 'Utilisateur créé avec succès'
        ], 201);
    }
    // LISTER LES UTILISATEURS AVEC FILTRES
    public function index(IndexUsersRequest $request)
    {
        $filters = $request->validated();
        $query = User::query();
        // FILTRE PAR ROLE
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }
        // FILTRE PAR STATUT
        if (isset($filters['active'])) {
            $active = $filters['active'] === 'oui';
            $query->where('active', $active);
        }
        $users = $query->latest()->paginate(15);
        return response()->json([
            'status' => 200,
            'data' => $users,
            'message' => 'Liste des utilisateurs récupérée avec succès'
        ], 200);
    }
}
