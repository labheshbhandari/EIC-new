<?php

namespace App\Controllers\Member;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class DashboardController
{
    public function index(): string
    {
        $member = Auth::member();

        $eventCount = (int) Database::fetchColumn(
            "SELECT COUNT(*) FROM event_payment WHERE id = :id AND status = '1'",
            ['id' => $member['id']]
        );

        $upcomingEvents = Database::fetchAll(
            "SELECT * FROM event_master ORDER BY event_id DESC LIMIT 3"
        );

        return View::render('members/dashboard', [
            'title'         => 'Member Dashboard',
            'member'        => $member,
            'eventCount'    => $eventCount,
            'upcomingEvents'=> $upcomingEvents,
            'pageClass'     => 'member-area',
        ]);
    }
}
