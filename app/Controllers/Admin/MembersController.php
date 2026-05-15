<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

class MembersController
{
    public function index(): string
    {
        $q      = trim((string) Request::input('q', ''));
        $status = Request::input('status', '');
        $page   = max(1, (int) Request::input('page', 1));
        $per    = 25;
        $offset = ($page - 1) * $per;

        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = "(f_name LIKE :q OR l_name LIKE :q OR p_email LIKE :q OR pmobile LIKE :q OR c_name LIKE :q OR eximid LIKE :q)";
            $params['q'] = "%{$q}%";
        }
        if ($status !== '' && in_array($status, ['0', '1'], true)) {
            $where[] = "status = :s";
            $params['s'] = (int) $status;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = (int) Database::fetchColumn("SELECT COUNT(*) FROM club_member {$whereSql}", $params);

        $members = Database::fetchAll(
            "SELECT id, eximid, f_name, l_name, c_name, city_port, p_email, pmobile, status, created_at
             FROM club_member {$whereSql} ORDER BY id DESC LIMIT {$per} OFFSET {$offset}",
            $params
        );

        return View::render('admin/members/index', [
            'title'    => 'Admin · Members',
            'members'  => $members,
            'total'    => $total,
            'page'     => $page,
            'per'      => $per,
            'q'        => $q,
            'status'   => $status,
            'pageClass'=> 'admin-area',
        ]);
    }

    public function show(string $id): string
    {
        $member = Database::fetch("SELECT * FROM club_member WHERE id = :id", ['id' => (int) $id]);
        if (!$member) Response::abort(404);

        return View::render('admin/members/show', [
            'title'    => 'Admin · ' . ($member['f_name'] ?: 'Member'),
            'member'   => $member,
            'pageClass'=> 'admin-area',
        ]);
    }
}
