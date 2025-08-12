<?php
declare(strict_types=1);

namespace Modules\Auth\Actions\Google;

use Modules\Auth\DTO\GoogleUserDto;
use Modules\Auth\Exceptions\IncorrectGoogleTokenException;

final readonly class ExtractGoogleUser
{
    public function __construct(
        protected GetClient $getClient
    )
    {
    }

    public function execute(string $jwt): GoogleUserDto
    {
        $client = $this->getClient->execute();
        $payload = $client->verifyIdToken($jwt);

        if (!$payload)
            throw new IncorrectGoogleTokenException();


        return GoogleUserDto::fromCollection(collect([
            $payload['name'],
            $payload['email'],
            $payload['sub']
        ]));

    }
}
