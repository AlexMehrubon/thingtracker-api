<?php
declare(strict_types=1);

namespace App\Interfaces\DTO;

use Illuminate\Support\Collection;

interface IDto
{
    public function toArray(): array;

    public static function fromCollection(Collection $collection): IDto;
}
