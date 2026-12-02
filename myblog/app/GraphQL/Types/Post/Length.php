<?php

declare(strict_types=1);

namespace App\GraphQL\Types\Post;

use App\Models\Post;

final readonly class Length
{
    /** @param  array{}  $args */
    // Az __invoke() metódus a Post.length mezőhöz
    // tartozó resolver.
    // Az első paraméter az aktuális Post modellpéldány,
    // amely a feloldandó length mező szülőobjektuma.
    // A második paraméter a mező argumentumait tartalmazza.
    // A null típusdeklarációt azért cseréljük Post-ra,
    // mert ez nem gyökérszintű lekérdezés,
    // hanem a Post típus egyik mezőjének feloldása.
    // A resolver a bejegyzés tartalmának karakterekben
    // mért hosszát adja vissza egész számként.

    public function __invoke(Post $_, array $args)
    {
        // Az $_->content az aktuális Post objektum tartalma.
        // Az mb_strlen() a szöveg karakterekben mért
        // hosszát adja vissza, a többbájtos karaktereket
        // is megfelelően kezelve.
        return mb_strlen($_->content);
    }
}
