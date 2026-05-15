<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\PressRelease;

class PressController
{
    public function index(): string
    {
        $rows = Database::fetchAll("SELECT * FROM press_release_master ORDER BY pr_id DESC");
        foreach ($rows as &$r) {
            $r['_image_count'] = (int) Database::fetchColumn(
                'SELECT COUNT(*) FROM press_release_images WHERE pr_id = :id',
                ['id' => $r['pr_id']]
            );
        }
        unset($r);
        return View::render('admin/press/index', [
            'title' => 'Admin · Press Releases', 'rows' => $rows, 'pageClass' => 'admin-area',
        ]);
    }

    public function create(): string
    {
        return View::render('admin/press/form', [
            'title' => 'Add Press Release', 'pr' => null, 'images' => [],
            'pageClass' => 'admin-area',
        ]);
    }

    public function edit(string $id): string
    {
        $pr = PressRelease::find((int) $id);
        if (!$pr) Response::abort(404);
        return View::render('admin/press/form', [
            'title' => 'Edit Press Release', 'pr' => $pr,
            'images' => PressRelease::imagesFor((int) $id),
            'pageClass' => 'admin-area',
        ]);
    }

    public function store(): never
    {
        $data  = $this->validateForm();
        $cover = $this->handleCover() ?? '';

        $id = Database::insert('press_release_master', [
            'title'       => $data['title'],
            'cover_image' => $cover,
            'description' => $data['description'],
            'date'        => $data['date'],
            'status'      => (int) ($data['status'] ?? 1),
        ]);
        $this->saveImages((int) $id);

        Session::flash('success', 'Press release created.');
        Response::redirect(url('/admin/press'));
    }

    public function update(string $id): never
    {
        $existing = PressRelease::find((int) $id);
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
        Database::update('press_release_master', $update, 'pr_id = :id', ['id' => (int) $id]);
        $this->saveImages((int) $id);

        Session::flash('success', 'Press release updated.');
        Response::redirect(url('/admin/press/' . $id . '/edit'));
    }

    public function destroy(string $id): never
    {
        PressRelease::deleteWithImages((int) $id);
        Session::flash('success', 'Press release deleted.');
        Response::redirect(url('/admin/press'));
    }

    public function deleteImage(string $imageId): never
    {
        PressRelease::deleteImage((int) $imageId);
        Session::flash('success', 'Image removed.');
        Response::back();
    }

    private function validateForm(): array
    {
        $data = Request::only(['title', 'description', 'date', 'status']);
        $v = Validator::make($data, [
            'title'       => 'required|min:3|max:255',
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
        $r = FileUpload::image($file, 'press');
        if (!$r['ok']) {
            Session::flash('error', $r['error']);
            Response::back();
        }
        return $r['path'];
    }

    private function saveImages(int $prId): void
    {
        $files = $_FILES['images'] ?? null;
        if (!$files) return;
        $r = FileUpload::images($files, 'press');
        foreach ($r['paths'] as $p) PressRelease::addImage($prId, $p);
        if (!empty($r['errors'])) {
            Session::flash('info', 'Some images skipped: ' . implode('; ', array_slice($r['errors'], 0, 3)));
        }
    }
}
