<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class SliderController
{
    /**
     * Slider type → DB shape map.
     * Keep both sliders in one controller — the schemas are identical apart from names.
     */
    private const TYPES = [
        'promotions' => [
            'table'      => 'main_slider_images',
            'pk'         => 'ms_id',
            'image_col'  => 'slider_image',
            'subdir'     => 'sliders/promotions',
            'label'      => 'Promotions',
            'description'=> 'Right-to-left marquee at the top of the home page (sponsorships, banners, announcements).',
        ],
        'moments' => [
            'table'      => 'block_images',
            'pk'         => 'b_id',
            'image_col'  => 'block_image',
            'subdir'     => 'sliders/moments',
            'label'      => 'Moments from EIC Events',
            'description'=> 'Left-to-right marquee below Promotions (candid event photography).',
        ],
    ];

    public function index(): string
    {
        $stats = [];
        foreach (self::TYPES as $key => $cfg) {
            $stats[$key] = [
                'config' => $cfg,
                'total'  => (int) Database::fetchColumn("SELECT COUNT(*) FROM {$cfg['table']}"),
                'active' => (int) Database::fetchColumn("SELECT COUNT(*) FROM {$cfg['table']} WHERE status = 1"),
            ];
        }
        return View::render('admin/sliders/index', [
            'title' => 'Admin · Sliders', 'stats' => $stats, 'pageClass' => 'admin-area',
        ]);
    }

    public function manage(string $type): string
    {
        $cfg = $this->cfg($type);
        $rows = Database::fetchAll(
            "SELECT * FROM {$cfg['table']}
             ORDER BY status DESC, CAST(sequence AS UNSIGNED) ASC, {$cfg['pk']} ASC"
        );
        return View::render('admin/sliders/manage', [
            'title'    => 'Admin · ' . $cfg['label'],
            'type'     => $type,
            'cfg'      => $cfg,
            'rows'     => $rows,
            'pageClass'=> 'admin-area',
        ]);
    }

    public function upload(string $type): never
    {
        $cfg = $this->cfg($type);

        // Validate the form fields (sequence + status)
        $data = Request::only(['sequence', 'status']);
        $v = Validator::make($data, [
            'sequence' => 'required|integer',
            'status'   => 'required|in:0,1',
        ]);
        if ($v->fails()) {
            Session::flash('error', $v->firstError() ?? 'Sequence and status are required.');
            Response::back();
        }

        $file = Request::file('image');
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            Session::flash('error', 'Please choose an image file.');
            Response::back();
        }

        $result = FileUpload::image($file, $cfg['subdir']);
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::back();
        }

        Database::insert($cfg['table'], [
            $cfg['image_col'] => $result['path'],
            'sequence'        => (string) (int) $data['sequence'],
            'status'          => (int) $data['status'],
        ]);

        Session::flash('success', 'Image uploaded.');
        Response::redirect(url('/admin/sliders/' . $type));
    }

    public function update(string $type, string $id): never
    {
        $cfg = $this->cfg($type);
        $row = Database::fetch("SELECT * FROM {$cfg['table']} WHERE {$cfg['pk']} = :id", ['id' => (int) $id]);
        if (!$row) Response::abort(404);

        $data = Request::only(['sequence', 'status']);
        $v = Validator::make($data, [
            'sequence' => 'required|integer',
            'status'   => 'required|in:0,1',
        ]);
        if ($v->fails()) {
            Session::flash('error', $v->firstError() ?? 'Sequence and status are required.');
            Response::back();
        }

        Database::update($cfg['table'], [
            'sequence' => (string) (int) $data['sequence'],
            'status'   => (int) $data['status'],
        ], "{$cfg['pk']} = :id", ['id' => (int) $id]);

        Session::flash('success', 'Image updated.');
        Response::redirect(url('/admin/sliders/' . $type));
    }

    public function destroy(string $type, string $id): never
    {
        $cfg = $this->cfg($type);
        $row = Database::fetch("SELECT * FROM {$cfg['table']} WHERE {$cfg['pk']} = :id", ['id' => (int) $id]);
        if (!$row) Response::abort(404);

        // Only delete files we control (admin uploads under public/uploads/);
        // legacy files (upload/... or assets/...) are left on disk so they remain
        // available to the original site if it's still running.
        $path = (string) ($row[$cfg['image_col']] ?? '');
        $isLegacy = preg_match('#^(upload|assets|admin)/#i', $path) === 1;
        if (!$isLegacy && $path !== '') {
            FileUpload::delete($path);
        }

        Database::delete($cfg['table'], "{$cfg['pk']} = :id", ['id' => (int) $id]);
        Session::flash('success', 'Image deleted.');
        Response::redirect(url('/admin/sliders/' . $type));
    }

    /** Shortcut: toggle status without leaving the list. */
    public function toggle(string $type, string $id): never
    {
        $cfg = $this->cfg($type);
        $row = Database::fetch("SELECT status FROM {$cfg['table']} WHERE {$cfg['pk']} = :id", ['id' => (int) $id]);
        if (!$row) Response::abort(404);
        $new = (int) $row['status'] === 1 ? 0 : 1;
        Database::update($cfg['table'], ['status' => $new], "{$cfg['pk']} = :id", ['id' => (int) $id]);
        Session::flash('success', $new === 1 ? 'Image enabled.' : 'Image disabled.');
        Response::back();
    }

    private function cfg(string $type): array
    {
        if (!isset(self::TYPES[$type])) {
            Response::abort(404, 'Unknown slider type.');
        }
        return self::TYPES[$type];
    }
}
