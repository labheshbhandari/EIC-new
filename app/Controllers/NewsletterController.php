<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class NewsletterController
{
    public function index(): string
    {
        return View::render('newsletter/index', ['title' => 'Newsletter']);
    }

    public function subscribe(): never
    {
        $email = trim((string) Request::input('email', ''));
        $name  = trim((string) Request::input('name', ''));

        $validator = Validator::make(['email' => $email], ['email' => 'required|email|max:150']);
        if ($validator->fails()) {
            Session::flash('error', 'Please enter a valid email.');
            Response::back();
        }

        $existing = Database::fetch('SELECT id, unsubscribed_at FROM newsletter_subscribers WHERE email = :e', ['e' => $email]);
        if ($existing) {
            if (!empty($existing['unsubscribed_at'])) {
                Database::update('newsletter_subscribers', [
                    'unsubscribed_at' => null,
                    'name'            => $name ?: null,
                ], 'id = :id', ['id' => $existing['id']]);
            }
        } else {
            Database::insert('newsletter_subscribers', [
                'email'              => $email,
                'name'               => $name ?: null,
                'verification_token' => bin2hex(random_bytes(16)),
                'verified_at'        => date('Y-m-d H:i:s'), // simple opt-in for now
            ]);
        }

        Session::flash('success', 'Thanks! You\'re subscribed to our newsletter.');
        Response::back();
    }
}
