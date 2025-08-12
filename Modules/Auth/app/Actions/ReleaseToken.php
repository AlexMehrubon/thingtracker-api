<?php
declare(strict_types=1);

namespace Modules\Auth\Actions;

use App\Models\User;
use Laravel\Sanctum\NewAccessToken;

final readonly class ReleaseToken
{
    public function execute(User $user): NewAccessToken
    {
        return $user->createToken('auth_token');
    }
}
