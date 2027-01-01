<?php

namespace App\Services;

class ListLinks
{
    public function execute(?int $paginate=10)
    {
        $links = \App\Models\Link::query()->paginate($paginate);

        return $links;
    }
}
