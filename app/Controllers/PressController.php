<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Response;
use App\Core\View;
use App\Models\PressRelease;

class PressController
{
    public function index(): string
    {
        return View::render('press/index', [
            'title'  => 'Press Releases',
            'items'  => PressRelease::recent(),
        ]);
    }

    public function show(string $id): string
    {
        $item = PressRelease::find((int) $id);
        if (!$item) Response::abort(404);
        $images = Database::fetchAll('SELECT pr_all_images FROM press_release_images WHERE pr_id = :id', ['id' => (int) $id]);
        return View::render('press/show', [
            'title'  => $item['title'],
            'item'   => $item,
            'images' => $images,
        ]);
    }
}
