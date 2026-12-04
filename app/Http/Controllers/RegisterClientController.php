<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterClientRequest;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegisterClientController extends Controller
{
    public function store(RegisterClientRequest $request)
    {
        $client = Client::find($request->clientId);

        if (!$client) {
            return response()->json([
                'message' => 'Client introuvable',
                'data' => null,
            ], 404);
        }

        if ($client->user()->exists()) {
            return response()->json([
                'message' => 'Ce client possède déjà un compte.',
                'data' => null,
            ], 409);
        }

        $photoPath = $request->file('photo')
            ->store('photos/clients', 'public');

        $user = DB::transaction(function () use ($request, $client, $photoPath) {
            return User::create([
                'nom' => $client->nom,
                'prenom' => $request->prenom,
                'client_id' => $client->id,
                'login' => $request->login,
                'password' => $request->password,
                'role' => 'Client',
                'active' => true,
                'photo' => $photoPath,
            ]);
        });

        return response()->json([
            'message' => 'Compte client créé avec succès',
            'data' => [
                'client' => $client,
                'user' => $user,
            ],
        ], 201);
    }
}
