<?php
declare(strict_types=1);

namespace Modules\Auth\Actions\Google;

use Google\Client;

final readonly class GetClient
{
    public function execute(): Client
    {
        return new Client(['client_id' => '29501549457-2f7385ghvvkhgada3gmi8qkfju3mpqkh.apps.googleusercontent.com']);
    }
}
