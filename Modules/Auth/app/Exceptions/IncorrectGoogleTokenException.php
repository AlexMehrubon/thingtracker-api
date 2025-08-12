<?php

namespace Modules\Auth\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class IncorrectGoogleTokenException extends HttpException
{
    public function __construct()
    {
        parent::__construct(401, __('Incorrect Google Token'));
    }
}
