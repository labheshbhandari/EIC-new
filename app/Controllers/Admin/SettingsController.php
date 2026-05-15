<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;

class SettingsController
{
    public function index(): string
    {
        $settings = Database::fetchAll("SELECT * FROM site_settings ORDER BY setting_key");
        return View::render('admin/settings/index', [
            'title'     => 'Admin · Settings',
            'settings'  => $settings,
            'pageClass' => 'admin-area',
        ]);
    }
}
