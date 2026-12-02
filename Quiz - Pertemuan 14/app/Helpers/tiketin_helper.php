<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        return 'Rp' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (!function_exists('format_date_id')) {
    function format_date_id(?string $date, bool $withTime = false): string
    {
        if (!$date) {
            return '-';
        }
        $ts = strtotime($date);
        if (!$ts) {
            return $date;
        }
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $formatted = date('d', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        if ($withTime) {
            $formatted .= ', ' . date('H:i', $ts) . ' WIB';
        }
        return $formatted;
    }
}

if (!function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match ($role) {
            'super_admin'     => 'Super Admin',
            'event_organizer' => 'Event Organizer',
            'ticket_officer'  => 'Ticket Officer',
            'customer'        => 'Customer',
            default           => ucfirst((string) $role),
        };
    }
}

if (!function_exists('status_badge_class')) {
    function status_badge_class(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'paid', 'valid', 'published', 'active', 'success' => 'badge-tone-positive',
            'pending', 'draft', 'used'                        => 'badge-tone-accent',
            'expired', 'cancelled', 'failed', 'inactive', 'rejected', 'archived' => 'badge-tone-negative',
            'refunded'                                        => 'badge-tone-neutral',
            default                                           => 'badge-tone-neutral',
        };
    }
}

if (!function_exists('event_poster_url')) {
    function event_poster_url(?string $poster): string
    {
        if (!$poster) {
            return base_url('assets/img/poster-seminar.svg');
        }
        if (str_starts_with($poster, 'http://') || str_starts_with($poster, 'https://')) {
            return $poster;
        }
        return base_url(ltrim($poster, '/'));
    }
}
