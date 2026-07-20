<?php

namespace Database\Seeders;

use App\Models\Livre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $livres = [
            [
                'titre' => 'Le Petit Prince',
                'auteur' => 'Antoine de Saint-Exupéry',
                'genre' => 'roman',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782070408504-L.jpg',
                'prix' => 3500,
                'stock' => 12,
                'disponible' => true,
            ],
            [
                'titre' => '1984',
                'auteur' => 'George Orwell',
                'genre' => 'science-fiction',
                'image' => 'https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg',
                'prix' => 4200,
                'stock' => 8,
                'disponible' => true,
            ],
            [
                'titre' => "Harry Potter à l'école des sorciers",
                'auteur' => 'J.K. Rowling',
                'genre' => 'jeunesse',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782070518379-L.jpg',
                'prix' => 5500,
                'stock' => 20,
                'disponible' => true,
            ],
            [
                'titre' => "Sapiens : Une brève histoire de l'humanité",
                'auteur' => 'Yuval Noah Harari',
                'genre' => 'essai',
                'image' => 'https://covers.openlibrary.org/b/isbn/9780062316097-L.jpg',
                'prix' => 6000,
                'stock' => 5,
                'disponible' => true,
            ],
            [
                'titre' => "L'Étranger",
                'auteur' => 'Albert Camus',
                'genre' => 'roman',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782070360024-L.jpg',
                'prix' => 3000,
                'stock' => 10,
                'disponible' => true,
            ],
            [
                'titre' => 'Le Seigneur des Anneaux : La Communauté de l\'Anneau',
                'auteur' => 'J.R.R. Tolkien',
                'genre' => 'fantasy',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782266154116-L.jpg',
                'prix' => 7000,
                'stock' => 6,
                'disponible' => true,
            ],
            [
                'titre' => 'Une brève histoire du temps',
                'auteur' => 'Stephen Hawking',
                'genre' => 'science',
                'image' => 'https://covers.openlibrary.org/b/isbn/9780553380163-L.jpg',
                'prix' => 5000,
                'stock' => 0,
                'disponible' => false,
            ],
            [
                'titre' => 'Les Misérables',
                'auteur' => 'Victor Hugo',
                'genre' => 'roman',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782253096337-L.jpg',
                'prix' => 4500,
                'stock' => 4,
                'disponible' => true,
            ],
            [
                'titre' => 'Da Vinci Code',
                'auteur' => 'Dan Brown',
                'genre' => 'thriller',
                'image' => 'https://covers.openlibrary.org/b/isbn/9780307474278-L.jpg',
                'prix' => 4000,
                'stock' => 15,
                'disponible' => true,
            ],
            [
                'titre' => "L'Alchimiste",
                'auteur' => 'Paulo Coelho',
                'genre' => 'roman',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782290004704-L.jpg',
                'prix' => 3200,
                'stock' => 9,
                'disponible' => true,
            ],
            [
                'titre' => 'Fahrenheit 451',
                'auteur' => 'Ray Bradbury',
                'genre' => 'science-fiction',
                'image' => 'https://covers.openlibrary.org/b/isbn/9781451673319-L.jpg',
                'prix' => 3800,
                'stock' => 0,
                'disponible' => false,
            ],
            [
                'titre' => "Le Journal d'Anne Frank",
                'auteur' => 'Anne Frank',
                'genre' => 'témoignage',
                'image' => 'https://covers.openlibrary.org/b/isbn/9782253004609-L.jpg',
                'prix' => 3400,
                'stock' => 7,
                'disponible' => true,
            ],
        ];

        foreach ($livres as $livre) {
            Livre::create($livre);
        }
    }
}
