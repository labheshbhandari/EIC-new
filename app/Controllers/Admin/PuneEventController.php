<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\View;

class PuneEventController
{
    public function index(): string
    {
        $stats = [
            'exhibition'           => (int) Database::fetchColumn("SELECT COUNT(*) FROM exhibition_registrations"),
            'dinner'               => (int) Database::fetchColumn("SELECT COUNT(*) FROM dinner_registrations"),
            'stall'                => (int) Database::fetchColumn("SELECT COUNT(*) FROM stall_bookings"),
            'exhibition_attended'  => (int) Database::fetchColumn("SELECT COUNT(*) FROM exhibition_registrations WHERE attendance = 1"),
            'dinner_attended'      => (int) Database::fetchColumn("SELECT COUNT(*) FROM dinner_registrations WHERE attendance = 1"),
            'dinner_revenue'       => (int) Database::fetchColumn("SELECT COALESCE(SUM(amount_paid), 0) FROM dinner_registrations"),
        ];
        return View::render('admin/pune_event/index', [
            'title' => 'Admin · Pune Event – June 2026',
            'stats' => $stats, 'pageClass' => 'admin-area',
        ]);
    }

    public function exhibitionRegs(): string
    {
        return $this->renderTable('exhibition_registrations', 'Exhibition Registrations', 'exhibition');
    }

    public function dinnerRegs(): string
    {
        return $this->renderTable('dinner_registrations', 'Networking Dinner Registrations', 'dinner');
    }

    public function stallBookings(): string
    {
        $q = trim((string) Request::input('q', ''));
        $params = [];
        $where  = '';
        if ($q !== '') {
            $where = " WHERE company_name LIKE :q OR contact_person LIKE :q OR email LIKE :q OR mobile LIKE :q ";
            $params['q'] = "%{$q}%";
        }
        $rows = Database::fetchAll("SELECT * FROM stall_bookings {$where} ORDER BY id DESC LIMIT 200", $params);
        return View::render('admin/pune_event/stall', [
            'title' => 'Admin · Stall Bookings – Pune Event',
            'rows'  => $rows, 'q' => $q, 'pageClass' => 'admin-area',
        ]);
    }

    public function exhibitionAttendance(): string
    {
        return $this->renderAttendance('exhibition_registrations', 'Exhibition Attendance', 'exhibition');
    }

    public function dinnerAttendance(): string
    {
        return $this->renderAttendance('dinner_registrations', 'Dinner Attendance', 'dinner');
    }

    private function renderTable(string $table, string $heading, string $type): string
    {
        $q = trim((string) Request::input('q', ''));
        $params = [];
        $where  = '';
        if ($q !== '') {
            $where = " WHERE name LIKE :q OR email LIKE :q OR mobile LIKE :q OR reg_no LIKE :q OR company LIKE :q ";
            $params['q'] = "%{$q}%";
        }
        $rows = Database::fetchAll("SELECT * FROM {$table} {$where} ORDER BY id DESC LIMIT 500", $params);
        return View::render('admin/pune_event/registrations', [
            'title'   => 'Admin · ' . $heading,
            'heading' => $heading,
            'rows'    => $rows,
            'type'    => $type,
            'q'       => $q,
            'pageClass' => 'admin-area',
        ]);
    }

    private function renderAttendance(string $table, string $heading, string $type): string
    {
        $rows = Database::fetchAll(
            "SELECT id, name, email, mobile, reg_no, attendance, date FROM {$table} ORDER BY attendance DESC, id DESC LIMIT 500"
        );
        $stats = [
            'total'    => count($rows),
            'present'  => count(array_filter($rows, fn($r) => (int) $r['attendance'] === 1)),
        ];
        $stats['absent'] = $stats['total'] - $stats['present'];
        return View::render('admin/pune_event/attendance', [
            'title'   => 'Admin · ' . $heading,
            'heading' => $heading,
            'rows'    => $rows,
            'type'    => $type,
            'stats'   => $stats,
            'pageClass' => 'admin-area',
        ]);
    }
}
