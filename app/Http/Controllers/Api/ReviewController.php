<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Article;
use App\Models\News;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;


class ReviewController extends Controller
{
    public function index(): \Illuminate\Http\JsonResponse
    {
        return response()->json(Review::with('reviewable')->get());
    }

    public function listForContent($type, $id): \Illuminate\Http\JsonResponse
    {
        $model = $this->resolveModel($type)::findOrFail($id);

        return response()->json($model->reviews);
    }

    public function store(StoreReviewRequest $request, $type, $id): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $model = $this->resolveModel($type)::findOrFail($id);
        $review = $model->reviews()->create($validated);

        return response()->json($review, 201);
    }

    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'content' => 'string',
            'rating'  => 'integer|min:1|max:5',
        ]);

        try {
            $review = Review::findOrFail($id);
            $review->update($validated);
        } catch (ModelNotFoundException $exception) {
            return response()->json('Элемент не найден', ResponseAlias::HTTP_NOT_FOUND);
        }


        return response()->json($review);
    }

    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        try {
            $review = Review::findOrFail($id);
            $review->delete();
        } catch (ModelNotFoundException $exception) {
            return response()->json('Элемент не найден', ResponseAlias::HTTP_NOT_FOUND);
        }


        return response()->json(null, 204);
    }

    private function resolveModel($type): string
    {
        return match ($type) {
            'articles' => Article::class,
            'news' => News::class,
            default => abort(404, 'Invalid type')
        };
    }
}

