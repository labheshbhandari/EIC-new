<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Response;

class GuestMiddleware
{
    public function handle(): void
    {
        if (Auth::isMember()) {
            Response::redirect(url('member/dashboard'));
        }
    }
}
