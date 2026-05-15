<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class AuthController
{
    public function showLogin(): string
    {
        if (Auth::isAdmin()) {
            Response::redirect(url('/admin/dashboard'));
        }
        return View::render('admin/login', ['title' => 'Admin Login']);
    }

    public function login(): never
    {
        $username = trim((string) Request::input('username', ''));
        $password = (string) Request::input('password', '');

        if (RateLimit::tooManyAttempts($username ?: Request::ip(), 5, 900)) {
            Session::flash('error', 'Too many failed attempts. Please wait 15 minutes.');
            Response::back();
        }

        $validator = Validator::make(['username' => $username, 'password' => $password], [
            'username' => 'required',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            Session::flash('error', 'Please enter your username and password.');
            Response::back();
        }

        if (!Auth::attemptAdmin($username, $password)) {
            Session::flashOld(['username' => $username]);
            Session::flash('error', 'Invalid credentials.');
            Response::back();
        }

        Session::flash('success', 'Welcome back!');
        Response::redirect(url('/admin/dashboard'));
    }

    public function logout(): never
    {
        Auth::logoutAdmin();
        Session::flash('success', 'Logged out.');
        Response::redirect(url('/admin/login'));
    }
}
