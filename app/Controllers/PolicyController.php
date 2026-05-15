<?php

namespace App\Controllers;

use App\Core\View;

class PolicyController
{
    public function privacy(): string
    {
        return View::render('policies/privacy', ['title' => 'Privacy Policy']);
    }

    public function terms(): string
    {
        return View::render('policies/terms', ['title' => 'Terms & Conditions']);
    }

    public function refunds(): string
    {
        return View::render('policies/refunds', ['title' => 'Refunds & Cancellations']);
    }
}
