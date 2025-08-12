<?php
declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Models\User;
use App\Traits\Cacheable;

final readonly class UserRepository
{
    use Cacheable;

    private const string CACHE_TAG = 'users';
    private const int CACHE_TTL = 3600;

    public function getByEmail(string $email): User|null
    {
        $key = "user_by_email:$email";

        return $this->remember($key, self::CACHE_TTL, static function () use ($email) {
            User::where('email', $email)->first();
        });
    }
}
