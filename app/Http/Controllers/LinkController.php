<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Services\AddUrl;

class LinkController extends Controller
{
   public function addUrl(StoreLinkRequest $request)
   {
    $url = $request->validated()['url'];

    $service = (new AddUrl)->execute($url);

   }
}
