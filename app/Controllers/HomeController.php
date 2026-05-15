<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Models\ClubMember;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Testimonial;

class HomeController
{
    public function index(): string
    {
        $stats = [
            'members'      => ClubMember::activeCount(),
            'cities'       => 12,
            'events'       => (int) Database::fetchColumn("SELECT COUNT(*) FROM event_master"),
            'years'        => max(1, (int) date('Y') - 2018),
        ];

        // Active marquee imagery (status = 1, ordered by sequence)
        // SAFE_IMG = filter out malware artifacts disguised as images
        $safeImg = "NOT REGEXP '\\\\.(php|phtml|phar|phps|pl|py|cgi|asp|jsp|sh|exe)\$'";

        // PROMOTIONS — main_slider_images, sponsorship/promo banners
        $sliderImages = Database::fetchAll(
            "SELECT ms_id, slider_image, sequence FROM main_slider_images
             WHERE status = 1 AND slider_image {$safeImg}
             ORDER BY CAST(sequence AS UNSIGNED) ASC, ms_id ASC LIMIT 24"
        );

        // MOMENTS — block_images, candid event photography
        $blockImages = Database::fetchAll(
            "SELECT b_id, block_image, sequence FROM block_images
             WHERE status = 1 AND block_image {$safeImg}
             ORDER BY CAST(sequence AS UNSIGNED) ASC, b_id ASC LIMIT 24"
        );

        return View::render('home/index', [
            'title'        => 'Home',
            'description'  => 'Exim Integrated Club — connecting Export-Import professionals across India through events, networking, and knowledge sharing.',
            'stats'        => $stats,
            'events'       => Event::active(3),
            'news'         => News::published(3),
            'galleries'    => Gallery::recent(4),
            'testimonials' => Testimonial::approved(4),
            'recentMembers'=> ClubMember::recent(8),
            'cityCounts'   => ClubMember::countByCity(),
            'sliderImages' => $sliderImages,
            'blockImages'  => $blockImages,
        ]);
    }
}
