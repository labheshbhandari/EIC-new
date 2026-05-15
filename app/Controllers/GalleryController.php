<?php

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;
use App\Models\Gallery;

class GalleryController
{
    public function index(): string
    {
        return View::render('gallery/index', [
            'title'     => 'Gallery',
            'galleries' => Gallery::recent(),
        ]);
    }

    public function show(string $id): string
    {
        $gallery = Gallery::find((int) $id);
        if (!$gallery) Response::abort(404);
        return View::render('gallery/show', [
            'title'   => $gallery['name'] ?: 'Gallery',
            'gallery' => $gallery,
            'images'  => Gallery::imagesFor((int) $id),
        ]);
    }
}
