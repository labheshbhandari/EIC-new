<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Response;
use App\Core\Session;

class AdminMiddleware
{
    public function handle(): void
    {
        if (!Auth::isAdmin()) {
            Session::flash('error', 'Admin login required.');
            Response::redirect(url('admin/login'));
        }
    }
}
