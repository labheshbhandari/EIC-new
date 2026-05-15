<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\View;

class ContactsController
{
    public function index(): string
    {
        $q = trim((string) Request::input('q', ''));
        $filter = Request::input('filter', 'all');
        $page = max(1, (int) Request::input('page', 1));
        $per = 25;
        $offset = ($page - 1) * $per;

        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = "(contact_name LIKE :q OR contact_email LIKE :q OR contact_subject LIKE :q)";
            $params['q'] = "%{$q}%";
        }
        if ($filter === 'spam')   $where[] = "is_spam = 1";
        if ($filter === 'unread') $where[] = "is_read = 0 AND COALESCE(is_spam,0) = 0";
        if ($filter === 'all')    $where[] = "COALESCE(is_spam,0) = 0";

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = (int) Database::fetchColumn("SELECT COUNT(*) FROM contact_form {$whereSql}", $params);

        $rows = Database::fetchAll(
            "SELECT c_id, contact_name, contact_email, contact_subject, contact_message, created_on, is_read, is_spam
             FROM contact_form {$whereSql} ORDER BY c_id DESC LIMIT {$per} OFFSET {$offset}",
            $params
        );

        return View::render('admin/contacts/index', [
            'title'     => 'Admin · Contact Enquiries',
            'rows'      => $rows,
            'total'     => $total,
            'page'      => $page,
            'per'       => $per,
            'q'         => $q,
            'filter'    => $filter,
            'pageClass' => 'admin-area',
        ]);
    }
}
