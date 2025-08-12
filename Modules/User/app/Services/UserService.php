<?php
declare(strict_types=1);

namespace Modules\User\Services;

use App\Models\User;
use Modules\Auth\DTO\RegisterDto;
use Modules\User\Actions\CreateUser;
use Modules\User\Exceptions\UserNotFoundException;
use Modules\User\Repositories\UserRepository;

final readonly class UserService
{
    public function __construct(
        public UserRepository $repository,
        public CreateUser     $createUser
    )
    {
    }

    public
    function create(RegisterDto $dto): User
    {
        return $this->createUser->execute($dto);
    }

    /**
     * @throws UserNotFoundException
     */
    public
    function getByEmail(string $email): User
    {
        $user = $this->repository->getByEmail($email);
        return $user ?: throw new UserNotFoundException;
    }
}
