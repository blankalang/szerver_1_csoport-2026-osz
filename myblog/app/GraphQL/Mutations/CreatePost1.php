<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Post;

// Erre a fájlra csak az első posztlétrehozási
// megoldásban van szükség.
// A második megoldásban az @rules direktívák
// végzik a validációt, az @create direktíva pedig
// a rekord létrehozását.
// Így nincs szükség saját CreatePost1 resolverre.

final readonly class CreatePost1
{
    //null $_	Nincs szülőobjektum, mert gyökérszintű mutációról van szó.
    // array $args	A kliens által átadott argumentumok.

    public function __invoke(null $_, array $args)
    {
        // A validator() függvény létrehozza a Laravel-validátort.
        // Első paramétere a validálandó adatokat,
        // második paramétere a validációs szabályokat tartalmazza.
        // A validate() metódus végrehajtja a validációt.
        // Siker esetén visszaadja a validált adatokat,
        // sikertelenség esetén ValidationException kivételt dob.
        $validated = validator(
            [
                'title' => $args['title'],
                'content' => $args['content'],
                'author_id' => $args['author_id'],
                'is_public' => $args['is_public']
            ],
            [
                'title' => 'required|string|min:1',
                'content' => 'required|string',
                'author_id' => 'required|integer|exists:users,id',
                'is_public' => 'required|boolean'
            ]
        )->validate();
        //Az új poszt létrehozása és a létrehozott modellpéldány visszaadása.
        return Post::create($validated);
    }
}
