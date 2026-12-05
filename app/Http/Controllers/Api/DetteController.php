<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreDetteRequest;
use App\Models\Dette;
use App\Models\Article;
use App\Models\DetailDette;
use App\Models\Paiement;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class DetteController extends Controller
{
    public function clientDettes(int $id)
    {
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

    public function store(StoreDetteRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $client = Client::findOrFail($data['clientId']);
            $dette = Dette::create([
                'client_id' => $client->id,
                'montant' => $data['montant'],
            ]);
            foreach ($data['articles'] as $element) {
                $article = Article::findOrFail($element['articleId']);
                if ($article->qteStock < $element['qteVente']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'stock' => 'Stock insuffisant pour cet article.'
                    ]);
                }
                $detailDette = DetailDette::create([
                    'dette_id' => $dette->id,
                    'article_id' => $article->id,
                    'qte_vente' => $element['qteVente'],
                    'prix_vente' => $element['prixVente']
                ]);

                $article->decrement('qteStock', $element['qteVente']);
            }
            if (isset($data['paiement'])) {
                $paiement = Paiement::create([
                    'dette_id' => $dette->id,
                    'montant' => $data['paiement']['montant']
                ]);
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
        $dette = Dette::with([
            'client',
            'details.article',
            'paiements'
        ])->find($dette->id);
        return response()->json([
            'status' => 201,
            'data' => [
                'dette' => $dette,
                'articles' => $dette->details,
                'client' => $dette->client,
            ],
            'message' => 'Dette enregistrée avec succés'
        ], 201);
    }
}
