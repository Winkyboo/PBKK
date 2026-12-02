<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\ReportService;

class ReportController extends BaseController
{
    public function index()
    {
        $role      = (string) session()->get('user_role');
        $userId    = (int) session()->get('user_id');
        $type      = (string) ($this->request->getGet('type') ?: 'sales');
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;
        $eventId   = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $dataset = (new ReportService())->getReportDataset($type, $role, $userId, $startDate, $endDate, $eventId);
        $events  = (new EventModel())->getManagedEvents($role, $userId);

        return view('admin/reports/index', [
            'title'     => 'Laporan & Ekspor — TIKETIN',
            'dataset'   => $dataset,
            'type'      => $type,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'eventId'   => $eventId,
            'events'    => $events,
        ]);
    }

    public function exportPdf()
    {
        $role      = (string) session()->get('user_role');
        $userId    = (int) session()->get('user_id');
        $type      = (string) ($this->request->getGet('type') ?: 'sales');
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;
        $eventId   = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $service = new ReportService();
        $dataset = $service->getReportDataset($type, $role, $userId, $startDate, $endDate, $eventId);
        $pdf     = $service->exportPdf($dataset, (string) session()->get('user_name'));

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-Laporan-' . $type . '-' . date('Ymd') . '.pdf"')
            ->setBody($pdf);
    }

    public function exportExcel()
    {
        $role      = (string) session()->get('user_role');
        $userId    = (int) session()->get('user_id');
        $type      = (string) ($this->request->getGet('type') ?: 'sales');
        $startDate = $this->request->getGet('start_date') ?: null;
        $endDate   = $this->request->getGet('end_date') ?: null;
        $eventId   = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $service = new ReportService();
        $dataset = $service->getReportDataset($type, $role, $userId, $startDate, $endDate, $eventId);
        $xml     = $service->exportExcel($dataset);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-Laporan-' . $type . '-' . date('Ymd') . '.xls"')
            ->setBody($xml);
    }
}
