<?php
declare(strict_types=1);

namespace Modules\Auth\Services;

use Modules\Auth\Actions\ReleaseToken;
use Modules\Auth\Actions\VerifyPassword;
use Modules\Auth\DTO\LoginDto;
use Modules\Auth\DTO\RegisterDto;
use Modules\User\Services\UserService;

final readonly class AuthService
{
    public function __construct(
        public UserService    $userService,
        public VerifyPassword $verifyPassword,
        public ReleaseToken   $releaseToken
    )
    {
    }

    public function register(RegisterDto $dto): string
    {
        $user = $this->userService->create($dto);
        return $this->releaseToken->execute($user)->plainTextToken;
    }

    public function login(
        LoginDto $dto,
    ): string
    {
        $user = $this->userService->getByEmail($dto->email);
        $this->verifyPassword->execute($dto->password, $user->password);
        return $this->releaseToken->execute($user)->plainTextToken;
    }
}
