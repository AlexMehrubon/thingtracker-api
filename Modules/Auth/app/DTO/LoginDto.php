<?php
declare(strict_types=1);

namespace Modules\Auth\DTO;

use App\Interfaces\DTO\IDto;
use Illuminate\Support\Collection;

final readonly class LoginDto implements IDto
{

    private function __construct(
        public string $email,
        public string $password
    )
    {
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password
        ];
    }

    public static function fromCollection(Collection $collection): self
    {
        return new self(
            $collection['email'],
            $collection['password']
        );
    }
}
