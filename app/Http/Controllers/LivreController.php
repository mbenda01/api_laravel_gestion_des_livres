<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $livres = Livre::query()
            ->when($request->search, fn ($q, $v) => $q->where('titre', 'like', "%$v%")
                ->orWhere('auteur', 'like', "%$v%"))
            ->when($request->genre, fn ($q, $v) => $q->where('genre', $v))
            ->when($request->disponible !== null, fn ($q) => $q->where('disponible', filter_var($request->disponible, FILTER_VALIDATE_BOOLEAN)))
            ->orderBy($request->sort_by ?? 'created_at', $request->order ?? 'desc')
            ->paginate($request->per_page ?? 10);

        return LivreResource::collection($livres);
    }

    public function store(StoreLivreRequest $request)
    {
        $livre = Livre::create($request->validated());

        return (new LivreResource($livre))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $livre = Livre::find($id);

        if (! $livre) {
            return response()->json(['message' => 'Livre non trouvé'], 404);
        }

        return new LivreResource($livre);
    }

    public function update(UpdateLivreRequest $request, string $id)
    {
        $livre = Livre::find($id);

        if (! $livre) {
            return response()->json(['message' => 'Livre non trouvé'], 404);
        }

        $livre->update($request->validated());

        return new LivreResource($livre);
    }

    public function destroy(string $id)
    {
        $livre = Livre::find($id);

        if (! $livre) {
            return response()->json(['message' => 'Livre non trouvé'], 404);
        }

        $livre->delete();

        return response()->json(['message' => 'Livre supprimé'], 200);
    }
}