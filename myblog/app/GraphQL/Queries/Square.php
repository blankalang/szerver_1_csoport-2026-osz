<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

final readonly class Square
{
    /** @param  array{}  $args */
    // Az __invoke() metódus a Query.square mezőhöz
    // tartozó resolver, amely kiszámítja a megadott
    // szám négyzetét.
    // Az első paraméter null, mert gyökérszintű
    // lekérdezésről van szó.
    // A második paraméter a lekérdezés argumentumait
    // tartalmazó tömb.
    // A GraphQL-séma szerint a visszatérési típus Float!.
    public function __invoke(null $_, array $args)
    {
        // a $args['x'] kifejezés az argumentumok tömbjéből kinyeri az 'x' kulcshoz tartozó értéket, amely a négyzet számításához szükséges számot tartalmazza.
        return $args['x'] * $args['x'];
    }
}
