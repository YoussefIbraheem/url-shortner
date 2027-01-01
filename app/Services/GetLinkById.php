<?php

namespace App\Services;

class GetLinkById
{
    /**
     * Create a new class instance.
     */
    public function execute(int $linkId)
    {
        $link = \App\Models\Link::findOrFail($linkId);

        return $link;
    }
}
