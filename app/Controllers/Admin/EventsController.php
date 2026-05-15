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

class EventsController
{
    public function index(): string
    {
        $rows = Database::fetchAll("SELECT * FROM event_master ORDER BY event_id DESC");
        // Attach a gallery_id when one exists
        foreach ($rows as &$r) {
            $g = Gallery::findForEvent((int) $r['event_id']);
            $r['_gallery_id'] = $g['gallery_id'] ?? null;
        }
        unset($r);

        return View::render('admin/events/index', [
            'title' => 'Admin · Events', 'rows' => $rows, 'pageClass' => 'admin-area',
        ]);
    }

    public function create(): string
    {
        return View::render('admin/events/form', [
            'title'   => 'Add Event', 'event' => null,
            'pageClass' => 'admin-area',
        ]);
    }

    public function edit(string $id): string
    {
        $event = Event::find((int) $id);
        if (!$event) Response::abort(404);
        return View::render('admin/events/form', [
            'title' => 'Edit Event', 'event' => $event,
            'pageClass' => 'admin-area',
        ]);
    }

    public function store(): never
    {
        $event = $this->validateAndCollect();
        $imagePath = $this->handleImageUpload();

        $id = Database::insert('event_master', array_merge($event, [
            'event_image' => $imagePath ?? '',
            'event_status' => '1',
            'event_create_date' => date('Y-m-d'),
        ]));

        Session::flash('success', 'Event added! It will appear at the top of Past Events.');
        Response::redirect(url('/admin/events'));
    }

    public function update(string $id): never
    {
        $existing = Event::find((int) $id);
        if (!$existing) Response::abort(404);

        $event = $this->validateAndCollect();

        // Replace image if uploaded; otherwise keep existing
        $imagePath = $this->handleImageUpload();
        if ($imagePath !== null) {
            if (!empty($existing['event_image'])) FileUpload::delete($existing['event_image']);
            $event['event_image'] = $imagePath;
        }

        Database::update('event_master', $event, 'event_id = :id', ['id' => (int) $id]);
        Session::flash('success', 'Event updated.');
        Response::redirect(url('/admin/events'));
    }

    public function destroy(string $id): never
    {
        Event::deleteWithImage((int) $id);
        Session::flash('success', 'Event deleted.');
        Response::redirect(url('/admin/events'));
    }

    private function validateAndCollect(): array
    {
        $data = Request::only([
            'event_name', 'event_port', 'event_venue', 'event_address',
            'date_of_event', 'event_time', 'description',
        ]);
        $v = Validator::make($data, [
            'event_name'    => 'required|min:3|max:100',
            'event_port'    => 'max:50',
            'event_venue'   => 'max:180',
            'event_address' => 'max:5000',
            'date_of_event' => 'required|date',
            'event_time'    => 'max:30',
            'description'   => 'max:5000',
        ]);
        if ($v->fails()) {
            Session::flashErrors($v->errors());
            Session::flashOld($data);
            Session::flash('error', $v->firstError() ?? 'Please check the form.');
            Response::back();
        }

        return [
            'event_name'    => $data['event_name'],
            'event_port'    => $data['event_port']    ?? '',
            'event_venue'   => $data['event_venue']   ?? '',
            'event_address' => $data['event_address'] ?? '',
            'date_of_event' => $data['date_of_event'],
            'event_date_real' => $data['date_of_event'], // also store as real DATE
            'event_date'    => $data['date_of_event'],
            'event_time'    => $data['event_time']    ?? '',
            'description'   => $data['description']   ?? '',
        ];
    }

    private function handleImageUpload(): ?string
    {
        $file = Request::file('event_image');
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $result = FileUpload::image($file, 'events');
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::back();
        }
        return $result['path'];
    }
}
