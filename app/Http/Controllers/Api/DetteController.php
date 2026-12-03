<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class DetteController extends Controller
{
    public function clientDettes(int $id) {
        $client = Client::with('dettes')->find($id);
        if (!$client) {
        return response()->json([
            'message' => 'Objet non trouvé',
            'data' => null
        ], 411);
    }
    return response()->json([
        'message' => 'Client trouvé',
        'data' => [
            'client' => $client,
            'dettes' => $client->dettes->isEmpty()
                ? null
                : $client->dettes
        ]
    ], 200);
    }
}
