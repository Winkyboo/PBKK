<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportService
{
    public function getDashboardMetrics(string $role, int $userId): array
    {
        $db       = db_connect();
        $isSqlSrv = ($db->DBDriver === 'SQLSRV');
        $isOrg    = ($role === 'event_organizer');
        $orgWhere = $isOrg ? ' AND e.organizer_id = ' . (int) $userId : '';

        $totalEvents = (int) $db->query(
            'SELECT COUNT(*) AS c FROM events e WHERE e.deleted_at IS NULL' . $orgWhere
        )->getRowArray()['c'];

        $ticketStats = $db->query(
            'SELECT COALESCE(SUM(tc.quota), 0) AS total_quota,
                    COALESCE(SUM(tc.sold_qty), 0) AS total_sold,
                    COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty), 0) AS total_available
             FROM ticket_categories tc
             JOIN events e ON e.id = tc.event_id
             WHERE tc.deleted_at IS NULL AND e.deleted_at IS NULL' . $orgWhere
        )->getRowArray();

        $bookingStats = $db->query(
            "SELECT COUNT(*) AS total_tx,
                    COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN 1 ELSE 0 END), 0) AS paid_tx,
                    COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.total_amount ELSE 0 END), 0) AS total_revenue
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             WHERE 1=1" . $orgWhere
        )->getRowArray();

        $checkinStats = $db->query(
            "SELECT COUNT(*) AS total_issued,
                    COALESCE(SUM(CASE WHEN et.status = 'Used' THEN 1 ELSE 0 END), 0) AS total_checked_in
             FROM e_tickets et
             JOIN booking_items bi ON bi.id = et.booking_item_id
             JOIN bookings b ON b.id = bi.booking_id
             JOIN events e ON e.id = b.event_id
             WHERE 1=1" . $orgWhere
        )->getRowArray();

        // 7-day sales trend for main Chart.js line chart
        // Anchor to today, or fall back to latest paid booking date if last 7 calendar days have no paid sales
        $dayExpr    = $isSqlSrv ? 'CAST(b.booking_date AS DATE)' : 'DATE(b.booking_date)';
        $anchorDate = date('Y-m-d');
        $recentPaid = (float) $db->query(
            "SELECT COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.total_amount ELSE 0 END), 0) AS rev
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             WHERE {$dayExpr} >= ?{$orgWhere}",
            [date('Y-m-d', strtotime('-6 days'))]
        )->getRowArray()['rev'];

        if ($recentPaid <= 0) {
            $maxRow = $db->query(
                "SELECT MAX({$dayExpr}) AS max_day
                 FROM bookings b
                 JOIN events e ON e.id = b.event_id
                 WHERE b.status = 'Paid'{$orgWhere}"
            )->getRowArray();
            if (!empty($maxRow['max_day'])) {
                $anchorDate = is_object($maxRow['max_day']) && method_exists($maxRow['max_day'], 'format')
                    ? $maxRow['max_day']->format('Y-m-d')
                    : substr((string) $maxRow['max_day'], 0, 10);
            }
        }

        $startDate = date('Y-m-d', strtotime($anchorDate . ' -6 days'));
        $trendRows = $db->query(
            "SELECT {$dayExpr} AS day_key,
                    COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.total_amount ELSE 0 END), 0) AS revenue,
                    COUNT(b.id) AS bookings_count
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             WHERE {$dayExpr} >= ? AND {$dayExpr} <= ?{$orgWhere}
             GROUP BY {$dayExpr}
             ORDER BY day_key ASC",
            [$startDate, $anchorDate]
        )->getResultArray();

        $trendMap = [];
        foreach ($trendRows as $r) {
            $key = is_object($r['day_key']) && method_exists($r['day_key'], 'format')
                ? $r['day_key']->format('Y-m-d')
                : substr((string) $r['day_key'], 0, 10);
            $trendMap[$key] = [
                'revenue'  => (float) $r['revenue'],
                'bookings' => (int) $r['bookings_count'],
            ];
        }

        $chartLabels   = [];
        $chartRevenues = [];
        $chartBookings = [];
        for ($d = 6; $d >= 0; $d--) {
            $dayKey          = date('Y-m-d', strtotime($anchorDate . " -{$d} days"));
            $chartLabels[]   = date('d M', strtotime($dayKey));
            $chartRevenues[] = $trendMap[$dayKey]['revenue'] ?? 0;
            $chartBookings[] = $trendMap[$dayKey]['bookings'] ?? 0;
        }

        // Ranked popular events (ANSI/T-SQL strict GROUP BY)
        $topPrefix = $isSqlSrv ? 'TOP 5 ' : '';
        $topSuffix = $isSqlSrv ? '' : ' LIMIT 5';
        $topEvents = $db->query(
            "SELECT {$topPrefix}e.id, e.event_name, e.event_date, e.venue,
                    COALESCE(SUM(tc.quota), 0) AS quota,
                    COALESCE(SUM(tc.sold_qty), 0) AS sold_qty,
                    COALESCE((SELECT SUM(b.total_amount) FROM bookings b WHERE b.event_id = e.id AND b.status = 'Paid'), 0) AS revenue
             FROM events e
             LEFT JOIN ticket_categories tc ON tc.event_id = e.id AND tc.deleted_at IS NULL
             WHERE e.deleted_at IS NULL{$orgWhere}
             GROUP BY e.id, e.event_name, e.event_date, e.venue
             ORDER BY sold_qty DESC{$topSuffix}"
        )->getResultArray();

        // Recent bookings
        $recPrefix      = $isSqlSrv ? 'TOP 6 ' : '';
        $recSuffix      = $isSqlSrv ? '' : ' LIMIT 6';
        $recentBookings = $db->query(
            "SELECT {$recPrefix}b.booking_code, b.booking_date, b.total_amount, b.status, e.event_name, u.name AS customer_name
             FROM bookings b
             JOIN events e ON e.id = b.event_id
             JOIN users u ON u.id = b.user_id
             WHERE 1=1{$orgWhere}
             ORDER BY b.booking_date DESC{$recSuffix}"
        )->getResultArray();

        return [
            'total_events'     => $totalEvents,
            'total_quota'      => (int) ($ticketStats['total_quota'] ?? 0),
            'total_sold'       => (int) ($ticketStats['total_sold'] ?? 0),
            'total_available'  => (int) ($ticketStats['total_available'] ?? 0),
            'total_tx'         => (int) ($bookingStats['total_tx'] ?? 0),
            'paid_tx'          => (int) ($bookingStats['paid_tx'] ?? 0),
            'total_revenue'    => (float) ($bookingStats['total_revenue'] ?? 0),
            'total_issued'     => (int) ($checkinStats['total_issued'] ?? 0),
            'total_checked_in' => (int) ($checkinStats['total_checked_in'] ?? 0),
            'chart_labels'     => $chartLabels,
            'chart_revenues'   => $chartRevenues,
            'chart_bookings'   => $chartBookings,
            'top_events'       => $topEvents,
            'recent_bookings'  => $recentBookings,
        ];
    }

    public function getReportDataset(
        string $type,
        string $role,
        int $userId,
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $eventId = null
    ): array {
        $db       = db_connect();
        $isSqlSrv = ($db->DBDriver === 'SQLSRV');
        $params   = [];
        $orgSql   = '';
        if ($role === 'event_organizer') {
            $orgSql   = ' AND e.organizer_id = ?';
            $params[] = $userId;
        }
        $eventSql = '';
        if ($eventId) {
            $eventSql = ' AND e.id = ?';
            $params[] = $eventId;
        }

        switch ($type) {
            case 'events':
                $rows = $db->query(
                    'SELECT e.event_name, ec.category_name, e.event_date, e.venue, e.status,
                            COALESCE(SUM(tc.quota),0) AS quota,
                            COALESCE(SUM(tc.sold_qty),0) AS sold_qty,
                            COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty),0) AS available_qty
                     FROM events e
                     JOIN event_categories ec ON ec.id = e.category_id
                     LEFT JOIN ticket_categories tc ON tc.event_id = e.id AND tc.deleted_at IS NULL
                     WHERE e.deleted_at IS NULL' . $orgSql . $eventSql . '
                     GROUP BY e.id, e.event_name, ec.category_name, e.event_date, e.venue, e.status
                     ORDER BY e.event_date ASC',
                    $params
                )->getResultArray();
                return [
                    'title'   => 'Laporan Daftar Acara',
                    'headers' => ['Nama Acara', 'Kategori', 'Tanggal', 'Lokasi', 'Status', 'Kuota', 'Terjual', 'Tersisa'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'], $r['category_name'], (string) $r['event_date'], $r['venue'],
                        ucfirst($r['status']), (int) $r['quota'], (int) $r['sold_qty'], (int) $r['available_qty'],
                    ], $rows),
                ];

            case 'payments':
                $dateExpr = $isSqlSrv ? 'CAST(p.created_at AS DATE)' : 'DATE(p.created_at)';
                $dateSql  = '';
                if ($startDate) {
                    $dateSql .= " AND {$dateExpr} >= ?";
                    $params[] = $startDate;
                }
                if ($endDate) {
                    $dateSql .= " AND {$dateExpr} <= ?";
                    $params[] = $endDate;
                }
                $rows = $db->query(
                    'SELECT p.payment_reference, b.booking_code, u.name AS customer_name, e.event_name,
                            p.payment_method, p.amount, p.payment_status, p.paid_at
                     FROM payments p
                     JOIN bookings b ON b.id = p.booking_id
                     JOIN events e ON e.id = b.event_id
                     JOIN users u ON u.id = b.user_id
                     WHERE 1=1' . $orgSql . $eventSql . $dateSql . '
                     ORDER BY p.created_at DESC',
                    $params
                )->getResultArray();
                return [
                    'title'   => 'Laporan Transaksi Pembayaran',
                    'headers' => ['Referensi', 'Kode Booking', 'Pelanggan', 'Acara', 'Metode', 'Nominal (Rp)', 'Status', 'Waktu Bayar'],
                    'rows'    => array_map(static fn($r) => [
                        $r['payment_reference'], $r['booking_code'], $r['customer_name'], $r['event_name'],
                        $r['payment_method'], (float) $r['amount'], $r['payment_status'], $r['paid_at'] ? (string) $r['paid_at'] : '-',
                    ], $rows),
                ];

            case 'revenue':
                $rows = $db->query(
                    "SELECT e.event_name, e.event_date,
                            COUNT(DISTINCT CASE WHEN b.status = 'Paid' THEN b.id END) AS paid_orders,
                            COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.subtotal ELSE 0 END), 0) AS ticket_revenue,
                            COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.admin_fee ELSE 0 END), 0) AS admin_revenue,
                            COALESCE(SUM(CASE WHEN b.status = 'Paid' THEN b.total_amount ELSE 0 END), 0) AS gross_revenue
                     FROM events e
                     LEFT JOIN bookings b ON b.event_id = e.id
                     WHERE e.deleted_at IS NULL" . $orgSql . $eventSql . '
                     GROUP BY e.id, e.event_name, e.event_date
                     ORDER BY gross_revenue DESC',
                    $params
                )->getResultArray();
                return [
                    'title'   => 'Laporan Pendapatan per Acara',
                    'headers' => ['Nama Acara', 'Tanggal', 'Transaksi Lunas', 'Subtotal Tiket (Rp)', 'Biaya Admin (Rp)', 'Total Pendapatan (Rp)'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'], (string) $r['event_date'], (int) $r['paid_orders'],
                        (float) $r['ticket_revenue'], (float) $r['admin_revenue'], (float) $r['gross_revenue'],
                    ], $rows),
                ];

            case 'attendance':
                $rows = $db->query(
                    "SELECT et.ticket_code, et.attendee_name, et.attendee_email, e.event_name,
                            tc.ticket_name, et.status,
                            (SELECT MAX(ci.checkin_time) FROM check_ins ci WHERE ci.e_ticket_id = et.id AND ci.status = 'success') AS checkin_time
                     FROM e_tickets et
                     JOIN booking_items bi ON bi.id = et.booking_item_id
                     JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
                     JOIN bookings b ON b.id = bi.booking_id
                     JOIN events e ON e.id = b.event_id
                     WHERE 1=1" . $orgSql . $eventSql . '
                     ORDER BY et.issued_at DESC',
                    $params
                )->getResultArray();
                return [
                    'title'   => 'Laporan Peserta & Kehadiran',
                    'headers' => ['Kode Tiket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Status Tiket', 'Waktu Check-in'],
                    'rows'    => array_map(static fn($r) => [
                        $r['ticket_code'], $r['attendee_name'], $r['attendee_email'], $r['event_name'],
                        $r['ticket_name'], $r['status'], $r['checkin_time'] ? (string) $r['checkin_time'] : 'Belum check-in',
                    ], $rows),
                ];

            case 'sales':
            default:
                $rows = $db->query(
                    'SELECT e.event_name, tc.ticket_name, tc.price, tc.quota, tc.reserved_qty, tc.sold_qty,
                            (tc.quota - tc.reserved_qty - tc.sold_qty) AS available_qty,
                            (tc.price * tc.sold_qty) AS est_revenue
                     FROM ticket_categories tc
                     JOIN events e ON e.id = tc.event_id
                     WHERE tc.deleted_at IS NULL AND e.deleted_at IS NULL' . $orgSql . $eventSql . '
                     ORDER BY e.event_date ASC, tc.price ASC',
                    $params
                )->getResultArray();
                return [
                    'title'   => 'Laporan Penjualan per Kategori Tiket',
                    'headers' => ['Nama Acara', 'Kategori Tiket', 'Harga (Rp)', 'Kuota', 'Reservasi', 'Terjual', 'Tersisa', 'Pendapatan (Rp)'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'], $r['ticket_name'], (float) $r['price'],
                        (int) $r['quota'], (int) $r['reserved_qty'], (int) $r['sold_qty'],
                        (int) $r['available_qty'], (float) $r['est_revenue'],
                    ], $rows),
                ];
        }
    }

    public function exportPdf(array $dataset, string $generatedBy): string
    {
        $html = view('pdf/report', [
            'dataset'     => $dataset,
            'generatedBy' => $generatedBy,
            'generatedAt' => date('d M Y, H:i') . ' WIB',
        ]);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    public function exportExcel(array $dataset): string
    {
        $esc = static fn($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml .= '<Styles>';
        $xml .= '<Style ss:ID="Title"><Font ss:Bold="1" ss:Size="13" ss:Color="#132238"/></Style>';
        $xml .= '<Style ss:ID="Header"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#146BC7" ss:Pattern="Solid"/></Style>';
        $xml .= '<Style ss:ID="Cell"><Font ss:Color="#132238"/></Style>';
        $xml .= '</Styles>';
        $xml .= '<Worksheet ss:Name="Laporan"><Table>';

        $xml .= '<Row><Cell ss:StyleID="Title"><Data ss:Type="String">' . $esc($dataset['title']) . ' - TIKETIN</Data></Cell></Row>';
        $xml .= '<Row><Cell><Data ss:Type="String">Dicetak pada: ' . date('d M Y H:i') . ' WIB</Data></Cell></Row>';
        $xml .= '<Row/>';

        $xml .= '<Row>';
        foreach ($dataset['headers'] as $h) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $esc($h) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($dataset['rows'] as $row) {
            $xml .= '<Row>';
            foreach ($row as $cell) {
                $type = (is_int($cell) || is_float($cell)) ? 'Number' : 'String';
                $xml .= '<Cell ss:StyleID="Cell"><Data ss:Type="' . $type . '">' . $esc($cell) . '</Data></Cell>';
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        return $xml;
    }
}
