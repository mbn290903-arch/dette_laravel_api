<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SearchArticleRequest;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $disponible = $request->query('disponible');
        if ($disponible !== null && !in_array($disponible, ['oui', 'non'])) {
            return response()->json([
                'status' => 422,
                'message' => 'La valeur du paramètre disponible est invalide'
            ], 422);
        }
        if ($disponible === 'oui') {
            $articles = Article::where('qteStock', '>', 0)->get();
        } elseif ($disponible === 'non') {
            $articles = Article::where('qteStock', '=', 0)->get();
        } else {
            $articles = Article::all();
        }
        if ($articles->isNotEmpty()) {
            return response()->json([
                'status' => 200,
                'message' => 'Articles trouvés',
                'data' => $articles,
            ], 200);
        } else {
            return response()->json([
                'status' => 200,
                'data' => null,
                'message' => "Pas d'articles",
            ], 200);
        }
    }

    public function store(StoreArticleRequest $request)
    {
        $donnee = $request->validated();
        $article = Article::create($donnee);
        return response()->json([
            'status' => 201,
            'message' => 'Article enregistré avec succés',
            'data' => $article,
        ], 201);
    }

    public function show(int $id)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json([
                'status' => 404,
                'data' => null,
                'message' => "Objet non trouve",
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Article trouvé',
                'data' => $article,
            ], 200);
        }
    }

    public function search(SearchArticleRequest $request)
    {
        $libelle = $request->input('libelle');
        $article = Article::where('libelle', $libelle)->first();
        if ($article) {
            return response()->json([
                'status' => 200,
                'data' => $article,
                'message' => 'article trouvé'
            ],200);
        } else {
            return response()->json([
                'status' => 404,
                'data' => null,
                'message' => 'Objet non trouve.'
            ],404);
        }
    }
}
