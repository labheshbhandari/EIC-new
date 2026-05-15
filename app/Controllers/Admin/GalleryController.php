<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Event;
use App\Models\Gallery;

class GalleryController
{
    public function index(): string
    {
        $rows = Database::fetchAll(
            "SELECT g.*, em.event_name FROM gallery_master g
             LEFT JOIN event_master em ON em.event_id = g.event_id
             ORDER BY g.gallery_id DESC"
        );
        foreach ($rows as &$r) {
            $r['_image_count'] = (int) Database::fetchColumn(
                'SELECT COUNT(*) FROM gallery_images_master WHERE gallery_id = :id',
                ['id' => $r['gallery_id']]
            );
        }
        unset($r);
        return View::render('admin/gallery/index', [
            'title' => 'Admin · Galleries', 'rows' => $rows, 'pageClass' => 'admin-area',
        ]);
    }

    public function create(): string
    {
        return View::render('admin/gallery/form', [
            'title' => 'Add Gallery', 'gallery' => null, 'images' => [],
            'events' => Event::all('event_id DESC'),
            'pageClass' => 'admin-area',
        ]);
    }

    public function edit(string $id): string
    {
        $gallery = Gallery::find((int) $id);
        if (!$gallery) Response::abort(404);
        return View::render('admin/gallery/form', [
            'title' => 'Edit Gallery', 'gallery' => $gallery,
            'images' => Gallery::imagesFor((int) $id),
            'events' => Event::all('event_id DESC'),
            'pageClass' => 'admin-area',
        ]);
    }

    public function store(): never
    {
        $data = $this->validateForm();
        $coverPath = $this->handleCover() ?? '';

        $id = Database::insert('gallery_master', [
            'name'       => $data['name'],
            'event_id'   => $data['event_id'] ?: null,
            'cover_img'  => $coverPath,
            'date'       => $data['date'],
        ]);

        $this->saveImages((int) $id);

        Session::flash('success', 'Gallery created.');
        Response::redirect(url('/admin/gallery'));
    }

    public function update(string $id): never
    {
        $existing = Gallery::find((int) $id);
        if (!$existing) Response::abort(404);

        $data = $this->validateForm();

        $update = [
            'name'     => $data['name'],
            'event_id' => $data['event_id'] ?: null,
            'date'     => $data['date'],
        ];
        $newCover = $this->handleCover();
        if ($newCover !== null) {
            if (!empty($existing['cover_img'])) FileUpload::delete($existing['cover_img']);
            $update['cover_img'] = $newCover;
        }
        Database::update('gallery_master', $update, 'gallery_id = :id', ['id' => (int) $id]);

        $this->saveImages((int) $id);

        Session::flash('success', 'Gallery updated.');
        Response::redirect(url('/admin/gallery/' . $id . '/edit'));
    }

    public function destroy(string $id): never
    {
        Gallery::deleteWithImages((int) $id);
        Session::flash('success', 'Gallery deleted.');
        Response::redirect(url('/admin/gallery'));
    }

    public function deleteImage(string $imageId): never
    {
        Gallery::deleteImage((int) $imageId);
        Session::flash('success', 'Image removed.');
        Response::back();
    }

    private function validateForm(): array
    {
        $data = Request::only(['name', 'event_id', 'date']);
        $v = Validator::make($data, [
            'name'     => 'required|min:2|max:225',
            'event_id' => 'integer',
            'date'     => 'required|date',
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
        $file = Request::file('cover_img');
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        $r = FileUpload::image($file, 'gallery');
        if (!$r['ok']) {
            Session::flash('error', $r['error']);
            Response::back();
        }
        return $r['path'];
    }

    private function saveImages(int $galleryId): void
    {
        $files = $_FILES['images'] ?? null;
        if (!$files) return;
        $r = FileUpload::images($files, 'gallery');
        foreach ($r['paths'] as $p) Gallery::addImage($galleryId, $p);
        if (!empty($r['errors'])) {
            Session::flash('info', 'Some images skipped: ' . implode('; ', array_slice($r['errors'], 0, 3)));
        }
    }
}
