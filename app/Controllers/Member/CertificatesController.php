<?php

namespace App\Controllers\Member;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class CertificatesController
{
    public function index(): string
    {
        $member = Auth::member();
        $certs = Database::fetchAll(
            "SELECT ep.pid, ep.event_id, ep.pdf, ep.qr_image, em.event_name
             FROM event_payment ep
             LEFT JOIN event_master em ON em.event_id = ep.event_id
             WHERE ep.id = :id AND (ep.pdf != '' OR ep.qr_image != '')
             ORDER BY ep.pid DESC",
            ['id' => $member['id']]
        );

        return View::render('members/certificates', [
            'title' => 'My Certificates',
            'member' => $member,
            'certs' => $certs,
        ]);
    }
}
