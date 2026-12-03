<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Client::class);

        $query = Client::query();

        if ($request->query('comptes') == 'oui') {
            $query->has('user');
        }
        if ($request->query('comptes') == 'non') {
            $query->doesntHave('user');
        }
        if ($request->query('active') == 'oui') {
            $query->whereHas('user', function ($q) {
                $q->where('active', true);
            });
        }
        if ($request->query('active') == 'non') {
            $query->whereHas('user', function ($q) {
                $q->where('active', false);
            });
        }

        $clients = $query->get();

        if ($clients->isEmpty()) {
            return response()->json([
                'message' => 'Pas clients',
                'data' => null
            ], 200);
        }

        return response()->json([
            'message' => 'Liste des clients',
            'data' => $clients
        ], 200);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Client::class);

        if ($request->has('user')) {
            // La validation est faite AVANT le try/catch : sinon une erreur de
            // validation (422) serait interceptée et renvoyée en erreur 500.
            $data = $request->validate([
                'nom' => 'required|string|unique:clients,nom',
                'adresse' => 'nullable|string',
                'telephone' => [
                    'required',
                    'string',
                    'unique:clients,telephone',
                    'regex:/^(70|75|76|77|78)[0-9]{7}$/'
                ],
                'user.nom' => 'required|string',
                'user.prenom' => 'required|string',
                'user.login' => 'required|string|unique:users,login',
                'user.password' => [
                    'required',
                    'min:5',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
                ]
            ]);

            DB::beginTransaction();
            try {
                $client = Client::create([
                    'nom' => $data['nom'],
                    'adresse' => $data['adresse'] ?? null,
                    'telephone' => $data['telephone'],
                    'created_by' => $request->user()->id
                ]);

                // Le mot de passe est haché automatiquement (cast 'hashed' du modèle User).
                $user = User::create([
                    'nom' => $data['user']['nom'],
                    'prenom' => $data['user']['prenom'],
                    'client_id' => $client->id,
                    'login' => $data['user']['login'],
                    'role' => 'Client',
                    'password' => $data['user']['password'],
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'Client et utilisateur créés avec succès',
                    'data' => [
                        'client' => $client,
                        'user' => $user
                    ]
                ], 201);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Erreur lors de la création',
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        $validated = $request->validate([
            'nom' => 'required|string|unique:clients,nom',
            'adresse' => 'nullable|string',
            'telephone' => [
                'required',
                'string',
                'unique:clients,telephone',
                'regex:/^(70|75|76|77|78)[0-9]{7}$/'
            ]
        ]);

        $client = Client::create([
            ...$validated,
            'created_by' => $request->user()->id
        ]);

        return response()->json([
            'message' => 'Client créé avec succès',
            'created_by' => $request->user()->id,
            'data' => $client,
        ], 201);
    }

    public function show(int $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json('Client introuvable', 404);
        }

        Gate::authorize('view', $client);

        return response()->json([
            'message' => 'Client trouvé',
            'data' => $client
        ], 200);
    }

    public function findByPhone(Request $request)
    {
        Gate::authorize('viewAny', Client::class);

        $request->validate([
            'telephone' => 'required|string'
        ]);

        $client = Client::where('telephone', $request->telephone)->first();

        if (!$client) {
            return response()->json([
                'message' => "Le numéro n'existe pas",
                'data' => null
            ], 411);
        }

        return response()->json([
            'message' => 'Numéro du client trouvé',
            'data' => $client
        ], 200);
    }

    public function clientDettes(int $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Objet non trouvé',
                'data' => null
            ], 411);
        }

        Gate::authorize('view', $client);

        return response()->json([
            'message' => 'Dettes du client',
            // Nécessite la relation dettes() dans le modèle Client.
            'data' => $client->dettes
        ], 200);
    }

    public function clientUser(int $id)
    {
        $client = Client::with('user')->find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Objet non trouvé',
                'data' => null
            ], 411);
        }

        Gate::authorize('view', $client);

        return response()->json([
            'message' => 'Client trouvé',
            'data' => [
                'client' => $client,
                'user' => $client->user
            ]
        ], 200);
    }
}
