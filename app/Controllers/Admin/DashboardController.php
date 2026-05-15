<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class DashboardController
{
    public function index(): string
    {
        $stats = [
            'members'        => (int) Database::fetchColumn("SELECT COUNT(*) FROM club_member WHERE status = 1"),
            'pending'        => (int) Database::fetchColumn("SELECT COUNT(*) FROM club_member WHERE status = 0"),
            'enquiries'      => (int) Database::fetchColumn("SELECT COUNT(*) FROM contact_form WHERE COALESCE(is_spam,0) = 0"),
            'stallBookings'  => (int) Database::fetchColumn("SELECT COUNT(*) FROM stall_bookings"),
            'newsCount'      => (int) Database::fetchColumn("SELECT COUNT(*) FROM news_master"),
            'galleries'      => (int) Database::fetchColumn("SELECT COUNT(*) FROM gallery_master"),
            'subscribers'    => (int) Database::fetchColumn("SELECT COUNT(*) FROM newsletter_subscribers WHERE unsubscribed_at IS NULL"),
            'donors'         => (int) Database::fetchColumn("SELECT COUNT(*) FROM registr_doner"),
        ];

        $cities = Database::fetchAll(
            "SELECT city_port, COUNT(*) as count FROM club_member WHERE status = 1
             GROUP BY city_port ORDER BY count DESC LIMIT 12"
        );

        $recentEnquiries = Database::fetchAll(
            "SELECT c_id, contact_name, contact_email, contact_subject, created_on
             FROM contact_form WHERE COALESCE(is_spam,0) = 0
             ORDER BY c_id DESC LIMIT 5"
        );

        return View::render('admin/dashboard/index', [
            'title'           => 'Admin · Dashboard',
            'admin'           => Auth::admin(),
            'stats'           => $stats,
            'cities'          => $cities,
            'recentEnquiries' => $recentEnquiries,
            'pageClass'       => 'admin-area',
        ]);
    }
}
