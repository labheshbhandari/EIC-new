<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Response;
use App\Core\Session;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::isMember()) {
            Session::flash('error', 'Please log in to continue.');
            Response::redirect(url('login'));
        }
    }
}
