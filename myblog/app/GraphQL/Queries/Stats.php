<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Post;
use App\Models\Category;


final readonly class Stats
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        return [
            // A 'postCount' kulcs a Post model count() metódusát hívja meg, amely visszaadja az összes bejegyzés számát az adatbázisban.
            'postCount' => Post::count(),
            // A 'publicPostCount' kulcs a Post model where() metódusát hívja meg, amely szűri azokat a bejegyzéseket, amelyek is_public mezője true értéket tartalmaz, majd a count() metódust hívja meg, hogy visszaadja a nyilvános bejegyzések számát.
            'publicPostCount' => Post::where('is_public', true)->count(),
            // A postPerCategory értéke az összes bejegyzés
            // számának és az összes kategória számának hányadosa.
            'postPerCategory' => Post::count()  / Category::count()

        ];
    }
}
