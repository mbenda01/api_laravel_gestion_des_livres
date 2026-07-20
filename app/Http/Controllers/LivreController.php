<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('livres', 'public');
        }

        $livre = Livre::create($data);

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

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($livre->image && ! str_starts_with($livre->image, 'http')) {
                Storage::disk('public')->delete($livre->image);
            }
            $data['image'] = $request->file('image')->store('livres', 'public');
        }

        $livre->update($data);

        return new LivreResource($livre);
    }

    public function destroy(string $id)
    {
        $livre = Livre::find($id);

        if (! $livre) {
            return response()->json(['message' => 'Livre non trouvé'], 404);
        }

        if ($livre->image && ! str_starts_with($livre->image, 'http')) {
            Storage::disk('public')->delete($livre->image);
        }

        $livre->delete();

        return response()->json(['message' => 'Livre supprimé'], 200);
    }
}
