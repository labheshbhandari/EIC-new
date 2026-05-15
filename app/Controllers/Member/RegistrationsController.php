<?php

namespace App\Controllers\Member;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class RegistrationsController
{
    public function index(): string
    {
        $member = Auth::member();
        $regs = Database::fetchAll(
            "SELECT ep.pid, ep.event_id, ep.status, ep.transactionid, ep.paymentdate, em.event_name, em.event_port, em.date_of_event
             FROM event_payment ep
             LEFT JOIN event_master em ON em.event_id = ep.event_id
             WHERE ep.id = :id
             ORDER BY ep.pid DESC",
            ['id' => $member['id']]
        );

        return View::render('members/registrations', [
            'title' => 'My Registrations',
            'member' => $member,
            'regs' => $regs,
        ]);
    }
}
