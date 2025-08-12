<?php
declare(strict_types=1);

namespace Modules\Auth\Actions;

use Illuminate\Support\Facades\Hash;
use Modules\Auth\Exceptions\IncorrectPasswordException;

final readonly class VerifyPassword
{
    /**
     * @throws IncorrectPasswordException
     */
    public function execute(string $password, string $secondPassword): bool
    {
        return Hash::check($password, $secondPassword) ?: throw new IncorrectPasswordException;
    }
}
