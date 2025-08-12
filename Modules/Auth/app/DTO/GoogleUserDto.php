<?php
declare(strict_types=1);

namespace Modules\Auth\DTO;

use Illuminate\Support\Collection;

final readonly class GoogleUserDto
{
    private function __construct(
        public string $email,
        public string $name,
        public string $sub
    )
    {
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'name' => $this->name,
            'sub' => $this->sub
        ];
    }

    public static function fromCollection(Collection $collection): self
    {
        return new self(
            $collection['email'],
            $collection['name'],
            $collection['sub']
        );
    }
}
