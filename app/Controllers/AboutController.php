<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\ClubMember;

class AboutController
{
    public function index(): string
    {
        return View::render('about/index', [
            'title'       => 'About',
            'description' => 'About Exim Integrated Club — our mission, vision, and the people behind India\'s EXIM community network.',
            'memberCount' => ClubMember::activeCount(),
        ]);
    }
}
