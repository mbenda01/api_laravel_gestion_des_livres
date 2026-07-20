<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'auteur' => $this->auteur,
            'genre' => $this->genre ?? 'Non classe',
            'image_url' => $this->resoudreImage(),
            'prix' => number_format($this->prix, 2).' FCFA',
            'en_stock' => $this->stock > 0,
            'disponible' => $this->disponible,
            'cree_le' => $this->created_at->format('d/m/Y'),
        ];
    }

    private function resoudreImage(): ?string
    {
        if (! $this->image) {
            return null;
        }

        // Une image deja hebergee ailleurs (seed) est retournee telle quelle
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Sinon, c'est un fichier uploade stocke sur le disque public
        return asset('storage/'.$this->image);
    }
}
