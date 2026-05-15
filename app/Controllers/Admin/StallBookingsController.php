<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;

class StallBookingsController
{
    public function index(): string
    {
        $rows = Database::fetchAll("SELECT * FROM stall_bookings ORDER BY id DESC LIMIT 200");
        return View::render('admin/stall_bookings/index', [
            'title'     => 'Admin · Stall Bookings',
            'rows'      => $rows,
            'pageClass' => 'admin-area',
        ]);
    }
}
