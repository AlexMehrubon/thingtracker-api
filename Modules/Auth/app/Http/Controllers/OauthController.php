<?php

namespace Modules\Auth\Http\Controllers;

use Google\Client;
use Illuminate\Http\JsonResponse;
use Modules\Auth\Http\Requests\OauthRequest;

class OauthController
{
    public function google(OauthRequest $request): JsonResponse
    {
        $client = new Client(['client_id' => '29501549457-2f7385ghvvkhgada3gmi8qkfju3mpqkh.apps.googleusercontent.com']);
    }
}
