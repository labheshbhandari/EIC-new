<?php

namespace App\Middleware;

use App\Core\Csrf;

class CsrfMiddleware
{
    public function handle(): void
    {
        Csrf::check();
    }
}
