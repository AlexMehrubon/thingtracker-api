<?php
declare(strict_types=1);

namespace Modules\User\Actions;

use App\Models\User;
use Modules\Auth\DTO\RegisterDto;

final readonly class CreateUser
{
    public function execute(RegisterDto $dto): User
    {
        return User::create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ]);
    }
}
