<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\BookingService;
use App\Services\QRCodeService;

class HomeController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $eventModel = new EventModel();
        $catModel   = new EventCategoryModel();

        $popularEvents  = $eventModel->getPublishedEvents(null, null, 'popular', 3);
        $upcomingEvents = $eventModel->getPublishedEvents(null, null, 'soonest', 6);
        $categories     = $catModel->orderBy('id', 'ASC')->findAll();

        // Build a real preview ticket pass for the hero visual moment
        $featured = $popularEvents[0] ?? $upcomingEvents[0] ?? null;
        $sampleQr = (new QRCodeService())->generateSvgDataUri('TIKETIN-PREVIEW-PASS-2026');

        return view('public/home', [
            'title'          => 'TIKETIN — Pemesanan Tiket Acara Online',
            'popularEvents'  => $popularEvents,
            'upcomingEvents' => $upcomingEvents,
            'categories'     => $categories,
            'featuredEvent'  => $featured,
            'sampleQr'       => $sampleQr,
        ]);
    }
}
