<?php

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;
use App\Models\News;

class NewsController
{
    public function index(): string
    {
        return View::render('news/index', [
            'title' => 'News',
            'news'  => News::published(),
        ]);
    }

    public function show(string $id): string
    {
        $item = News::find((int) $id);
        if (!$item) Response::abort(404);
        return View::render('news/show', [
            'title'  => $item['title'],
            'item'   => $item,
            'images' => News::imagesFor((int) $id),
        ]);
    }
}
