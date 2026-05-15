<?php

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;
use App\Models\Event;
use App\Models\Gallery;

class EventsController
{
    public function index(): string
    {
        return View::render('events/index', [
            'title'  => 'Events',
            'description' => 'Upcoming events, get-togethers, exhibitions, and meetups by Exim Integrated Club.',
            'events' => Event::all('event_id DESC'),
        ]);
    }

    public function show(string $id): string
    {
        $event = Event::find((int) $id);
        if (!$event) {
            Response::abort(404);
        }
        return View::render('events/show', [
            'title'   => $event['event_name'] ?: 'Event',
            'event'   => $event,
            'gallery' => Gallery::findForEvent((int) $id),
        ]);
    }
}
