<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\News;

class NewsController
{
    public function index(): string
    {
        $rows = Database::fetchAll("SELECT * FROM news_master ORDER BY news_id DESC");
        foreach ($rows as &$r) {
            $r['_image_count'] = (int) Database::fetchColumn(
                'SELECT COUNT(*) FROM news_master_images WHERE news_id = :id',
                ['id' => $r['news_id']]
            );
        }
        unset($r);
        return View::render('admin/news/index', [
            'title' => 'Admin · News', 'rows' => $rows, 'pageClass' => 'admin-area',
        ]);
    }

    public function create(): string
    {
        return View::render('admin/news/form', [
            'title' => 'Add News Article', 'news' => null, 'images' => [],
            'pageClass' => 'admin-area',
        ]);
    }

    public function edit(string $id): string
    {
        $n = News::find((int) $id);
        if (!$n) Response::abort(404);
        return View::render('admin/news/form', [
            'title' => 'Edit News Article', 'news' => $n,
            'images' => News::imagesFor((int) $id),
            'pageClass' => 'admin-area',
        ]);
    }

    public function store(): never
    {
        $data  = $this->validateForm();
        $cover = $this->handleCover() ?? '';

        $id = Database::insert('news_master', [
            'title'       => $data['title'],
            'cover_image' => $cover,
            'description' => $data['description'],
            'date'        => $data['date'],
            'status'      => (int) ($data['status'] ?? 1),
        ]);
        $this->saveImages((int) $id);

        Session::flash('success', 'News article created.');
        Response::redirect(url('/admin/news'));
    }

    public function update(string $id): never
    {
        $existing = News::find((int) $id);
        if (!$existing) Response::abort(404);

        $data = $this->validateForm();
        $update = [
            'title'       => $data['title'],
            'description' => $data['description'],
            'date'        => $data['date'],
            'status'      => (int) ($data['status'] ?? 1),
        ];
        $cover = $this->handleCover();
        if ($cover !== null) {
            if (!empty($existing['cover_image'])) FileUpload::delete($existing['cover_image']);
            $update['cover_image'] = $cover;
        }
        Database::update('news_master', $update, 'news_id = :id', ['id' => (int) $id]);
        $this->saveImages((int) $id);

        Session::flash('success', 'News article updated.');
        Response::redirect(url('/admin/news/' . $id . '/edit'));
    }

    public function destroy(string $id): never
    {
        News::deleteWithImages((int) $id);
        Session::flash('success', 'News article deleted.');
        Response::redirect(url('/admin/news'));
    }

    public function deleteImage(string $imageId): never
    {
        News::deleteImage((int) $imageId);
        Session::flash('success', 'Image removed.');
        Response::back();
    }

    private function validateForm(): array
    {
        $data = Request::only(['title', 'description', 'date', 'status']);
        $v = Validator::make($data, [
            'title'       => 'required|min:3|max:225',
            'description' => 'required|min:10|max:50000',
            'date'        => 'required|date',
            'status'      => 'in:0,1',
        ]);
        if ($v->fails()) {
            Session::flashErrors($v->errors());
            Session::flashOld($data);
            Session::flash('error', $v->firstError() ?? 'Please check the form.');
            Response::back();
        }
        return $data;
    }

    private function handleCover(): ?string
    {
        $file = Request::file('cover_image');
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        $r = FileUpload::image($file, 'news');
        if (!$r['ok']) {
            Session::flash('error', $r['error']);
            Response::back();
        }
        return $r['path'];
    }

    private function saveImages(int $newsId): void
    {
        $files = $_FILES['images'] ?? null;
        if (!$files) return;
        $r = FileUpload::images($files, 'news');
        foreach ($r['paths'] as $p) News::addImage($newsId, $p);
        if (!empty($r['errors'])) {
            Session::flash('info', 'Some images skipped: ' . implode('; ', array_slice($r['errors'], 0, 3)));
        }
    }
}
