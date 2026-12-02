<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Roles (do not pass explicit identity IDs so SQL Server IDENTITY works natively)
        $roles = [
            ['role_name' => 'super_admin', 'description' => 'Akses penuh terhadap pengguna, acara, transaksi, konfigurasi, dan laporan'],
            ['role_name' => 'event_organizer', 'description' => 'Mengelola acara, kategori tiket, kuota, peserta, dan laporan acara milik sendiri'],
            ['role_name' => 'ticket_officer', 'description' => 'Memindai QR Code, memvalidasi tiket, dan mencatat kehadiran pada acara ditugaskan'],
            ['role_name' => 'customer', 'description' => 'Mencari acara, memesan tiket, membayar, dan mengunduh e-ticket'],
        ];
        $roleMap = [];
        foreach ($roles as $r) {
            $exists = $this->db->table('roles')->where('role_name', $r['role_name'])->get()->getRowArray();
            if (!$exists) {
                $this->db->table('roles')->insert($r);
                $roleMap[$r['role_name']] = (int) $this->db->insertID();
            } else {
                $roleMap[$r['role_name']] = (int) $exists['id'];
            }
        }

        // 2. Users (password for all demo accounts: tiketin123)
        $hash = password_hash('tiketin123', PASSWORD_BCRYPT);
        $users = [
            ['role_id' => $roleMap['super_admin'], 'name' => 'Raka Pradipta', 'email' => 'admin@tiketin.id', 'password' => $hash, 'phone' => '081234560001', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleMap['event_organizer'], 'name' => 'Nadia Kusuma', 'email' => 'organizer@tiketin.id', 'password' => $hash, 'phone' => '081234560002', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleMap['event_organizer'], 'name' => 'Bima Santoso', 'email' => 'bima.eo@tiketin.id', 'password' => $hash, 'phone' => '081234560005', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleMap['ticket_officer'], 'name' => 'Dimas Wijaya', 'email' => 'officer@tiketin.id', 'password' => $hash, 'phone' => '081234560003', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleMap['customer'], 'name' => 'Alya Rahmawati', 'email' => 'customer@tiketin.id', 'password' => $hash, 'phone' => '081234560004', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleMap['customer'], 'name' => 'Farhan Mahendra', 'email' => 'farhan@tiketin.id', 'password' => $hash, 'phone' => '081234560006', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($users as $u) {
            if (!$this->db->table('users')->where('email', $u['email'])->get()->getRowArray()) {
                $this->db->table('users')->insert($u);
            }
        }

        $adminId     = (int) $this->db->table('users')->where('email', 'admin@tiketin.id')->get()->getRowArray()['id'];
        $org1Id      = (int) $this->db->table('users')->where('email', 'organizer@tiketin.id')->get()->getRowArray()['id'];
        $org2Id      = (int) $this->db->table('users')->where('email', 'bima.eo@tiketin.id')->get()->getRowArray()['id'];
        $officerId   = (int) $this->db->table('users')->where('email', 'officer@tiketin.id')->get()->getRowArray()['id'];
        $cust1Id     = (int) $this->db->table('users')->where('email', 'customer@tiketin.id')->get()->getRowArray()['id'];
        $cust2Id     = (int) $this->db->table('users')->where('email', 'farhan@tiketin.id')->get()->getRowArray()['id'];

        // 3. Event Categories (5 PRD categories)
        $categories = [
            ['category_name' => 'Seminar & Workshop', 'description' => 'Konferensi teknologi, diskusi panel, dan lokakarya praktik langsung'],
            ['category_name' => 'Konser & Pertunjukan', 'description' => 'Pertunjukan musik akustik, resital, dan pentas seni panggung'],
            ['category_name' => 'Kegiatan Pendidikan', 'description' => 'Kuliah tamu, bootcamp pemrograman, dan kelas desain'],
            ['category_name' => 'Festival & Pameran', 'description' => 'Pameran karya kreatif, pasar desain, dan festival kampus'],
            ['category_name' => 'Kegiatan Komunitas', 'description' => 'Turnamen olahraga mahasiswa, temu komunitas, dan gelar wicara'],
        ];
        foreach ($categories as $cat) {
            if (!$this->db->table('event_categories')->where('category_name', $cat['category_name'])->get()->getRowArray()) {
                $cat['created_at'] = $now;
                $cat['updated_at'] = $now;
                $this->db->table('event_categories')->insert($cat);
            }
        }

        $catRows = $this->db->table('event_categories')->get()->getResultArray();
        $catMap  = [];
        foreach ($catRows as $cr) {
            $catMap[$cr['category_name']] = (int) $cr['id'];
        }

        // 4. Events (6 rich, realistic Indonesian campus & creative events)
        $events = [
            [
                'organizer_id' => $org1Id,
                'category_id'  => $catMap['Seminar & Workshop'],
                'event_name'   => 'Surabaya Web Architecture Summit 2026',
                'slug'         => 'surabaya-web-architecture-summit-2026',
                'description'  => 'Forum satu hari membahas arsitektur backend modern, keamanan transaksi, dan skalabilitas aplikasi web berbasis PHP dan CodeIgniter 4 bersama praktisi rekayasa perangkat lunak.',
                'poster'       => 'assets/img/poster-seminar.svg',
                'event_date'   => '2026-12-19',
                'start_time'   => '09:00:00',
                'end_time'     => '16:30:00',
                'venue'        => 'Graha Sepuluh Nopember, Sukolilo',
                'address'      => 'Jl. Teknik Kimia, Kampus ITS Sukolilo, Surabaya',
                'status'       => 'published',
            ],
            [
                'organizer_id' => $org1Id,
                'category_id'  => $catMap['Konser & Pertunjukan'],
                'event_name'   => 'Senja Akustik: Konser Ruang Terbuka',
                'slug'         => 'senja-akustik-konser-ruang-terbuka',
                'description'  => 'Pertunjukan musik akustik di lapangan terbuka kampus menampilkan empat ansambel indie Surabaya dan orkestra kamar mahasiswa di bawah langit sore.',
                'poster'       => 'assets/img/poster-concert.svg',
                'event_date'   => '2026-12-26',
                'start_time'   => '17:30:00',
                'end_time'     => '22:00:00',
                'venue'        => 'Taman Alumni Amphitheater',
                'address'      => 'Jl. Raya ITS, Keputih, Surabaya',
                'status'       => 'published',
            ],
            [
                'organizer_id' => $org2Id,
                'category_id'  => $catMap['Festival & Pameran'],
                'event_name'   => 'Pekan Ilustrasi & Zine Nusantara',
                'slug'         => 'pekan-ilustrasi-zine-nusantara',
                'description'  => 'Pameran karya 45 ilustrator muda, stan cetak risograph, diskusi buku sketsa, dan lokakarya warna cat air selama akhir pekan.',
                'poster'       => 'assets/img/poster-festival.svg',
                'event_date'   => '2027-01-09',
                'start_time'   => '10:00:00',
                'end_time'     => '19:00:00',
                'venue'        => 'Balai Pemuda Creative Hall',
                'address'      => 'Jl. Gubernur Suryo No. 15, Genteng, Surabaya',
                'status'       => 'published',
            ],
            [
                'organizer_id' => $org1Id,
                'category_id'  => $catMap['Kegiatan Komunitas'],
                'event_name'   => 'Blue Court Invitational: Basket & Bulu Tangkis',
                'slug'         => 'blue-court-invitational-basket-bulu-tangkis',
                'description'  => 'Kejuaraan persahabatan antarkampus untuk cabang bola basket 3x3 dan bulu tangkis ganda campuran di gelanggang olahraga indoor pagi hari.',
                'poster'       => 'assets/img/poster-community.svg',
                'event_date'   => '2027-01-17',
                'start_time'   => '07:30:00',
                'end_time'     => '17:00:00',
                'venue'        => 'GOR Pertamina ITS',
                'address'      => 'Jl. Arief Rahman Hakim, Sukolilo, Surabaya',
                'status'       => 'published',
            ],
            [
                'organizer_id' => $org2Id,
                'category_id'  => $catMap['Kegiatan Pendidikan'],
                'event_name'   => 'Bootcamp UI Craft & Design Systems',
                'slug'         => 'bootcamp-ui-craft-design-systems',
                'description'  => 'Kelas praktik intensif menyusun tipografi, sistem warna netral, spasi grid 4px, dan komponen antarmuka yang tahan lama tanpa bergantung pada templat.',
                'poster'       => 'assets/img/poster-education.svg',
                'event_date'   => '2027-01-24',
                'start_time'   => '09:30:00',
                'end_time'     => '15:30:00',
                'venue'        => 'Ruang Sidang Tower 2 Informatika',
                'address'      => 'Departemen Teknik Informatika, Sukolilo, Surabaya',
                'status'       => 'published',
            ],
            [
                'organizer_id' => $org1Id,
                'category_id'  => $catMap['Seminar & Workshop'],
                'event_name'   => 'Forum Keamanan Aplikasi & Audit API',
                'slug'         => 'forum-keamanan-aplikasi-audit-api',
                'description'  => 'Bedah kasus pencegahan SQL Injection, validasi signature webhook, idempotency transaksi pembayaran, dan audit log pada sistem web skala produksi.',
                'poster'       => 'assets/img/poster-seminar.svg',
                'event_date'   => '2027-02-06',
                'start_time'   => '09:00:00',
                'end_time'     => '14:30:00',
                'venue'        => 'Auditorium Pascasarjana',
                'address'      => 'Jl. Teknik Elektro, Surabaya',
                'status'       => 'published',
            ],
        ];

        $eventIds = [];
        foreach ($events as $ev) {
            $existing = $this->db->table('events')->where('slug', $ev['slug'])->get()->getRowArray();
            if (!$existing) {
                $ev['created_at'] = $now;
                $ev['updated_at'] = $now;
                $this->db->table('events')->insert($ev);
                $eventIds[$ev['slug']] = (int) $this->db->insertID();
            } else {
                $eventIds[$ev['slug']] = (int) $existing['id'];
            }
        }

        // Assign Ticket Officer to first 4 events
        foreach (array_slice(array_values($eventIds), 0, 4) as $evId) {
            $assigned = $this->db->table('event_officers')->where(['event_id' => $evId, 'officer_id' => $officerId])->get()->getRowArray();
            if (!$assigned) {
                $this->db->table('event_officers')->insert([
                    'event_id'    => $evId,
                    'officer_id'  => $officerId,
                    'assigned_at' => $now,
                ]);
            }
        }

        // 5. Ticket Categories (Early Bird, Regular, VIP)
        $ticketDefs = [
            'surabaya-web-architecture-summit-2026' => [
                ['Early Bird', 75000, 60, 0, 42, 3],
                ['Regular', 125000, 120, 2, 54, 5],
                ['VIP Workshop', 250000, 40, 0, 18, 2],
            ],
            'senja-akustik-konser-ruang-terbuka' => [
                ['Festival Standing', 85000, 200, 0, 118, 4],
                ['Tribun Duduk', 140000, 100, 0, 62, 4],
                ['Front Row Pass', 220000, 35, 0, 24, 2],
            ],
            'pekan-ilustrasi-zine-nusantara' => [
                ['Tiket Harian', 35000, 250, 0, 96, 5],
                ['Weekend Pass + Workshop', 95000, 80, 0, 31, 3],
            ],
            'blue-court-invitational-basket-bulu-tangkis' => [
                ['Tribun Pelajar', 25000, 180, 0, 84, 5],
                ['Courtside Pass', 65000, 50, 0, 22, 3],
            ],
            'bootcamp-ui-craft-design-systems' => [
                ['Mahasiswa', 90000, 50, 0, 28, 2],
                ['Umum & Profesional', 180000, 40, 0, 15, 3],
            ],
            'forum-keamanan-aplikasi-audit-api' => [
                ['Regular Seat', 110000, 100, 0, 34, 4],
                ['Lab Hands-On', 210000, 30, 0, 12, 2],
            ],
        ];

        $ticketIdMap = [];
        foreach ($ticketDefs as $slug => $tiers) {
            $evId = $eventIds[$slug];
            foreach ($tiers as [$name, $price, $quota, $reserved, $sold, $maxOrder]) {
                $existing = $this->db->table('ticket_categories')->where(['event_id' => $evId, 'ticket_name' => $name])->get()->getRowArray();
                if (!$existing) {
                    $this->db->table('ticket_categories')->insert([
                        'event_id'      => $evId,
                        'ticket_name'   => $name,
                        'price'         => $price,
                        'quota'         => $quota,
                        'reserved_qty'  => $reserved,
                        'sold_qty'      => $sold,
                        'max_per_order' => $maxOrder,
                        'sale_start'    => '2026-11-01 00:00:00',
                        'sale_end'      => '2027-02-05 23:59:59',
                        'status'        => 'active',
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                    $ticketIdMap[$slug . '|' . $name] = (int) $this->db->insertID();
                } else {
                    $ticketIdMap[$slug . '|' . $name] = (int) $existing['id'];
                }
            }
        }

        // 6. Seed realistic bookings, payments, e-tickets, and check-ins (only once)
        if ($this->db->table('bookings')->countAllResults() === 0) {
            $sampleBookings = [
                [
                    'code'        => 'TKT-20261128-0101',
                    'user_id'     => $cust1Id,
                    'slug'        => 'surabaya-web-architecture-summit-2026',
                    'tier'        => 'VIP Workshop',
                    'qty'         => 2,
                    'price'       => 250000,
                    'status'      => 'Paid',
                    'method'      => 'QRIS',
                    'days_ago'    => 4,
                    'attendees'   => [['Alya Rahmawati', 'customer@tiketin.id'], ['Rendra Saputra', 'rendra@mail.id']],
                    'checkin_idx' => 0,
                ],
                [
                    'code'        => 'TKT-20261129-0102',
                    'user_id'     => $cust1Id,
                    'slug'        => 'senja-akustik-konser-ruang-terbuka',
                    'tier'        => 'Tribun Duduk',
                    'qty'         => 1,
                    'price'       => 140000,
                    'status'      => 'Paid',
                    'method'      => 'Virtual Account BCA',
                    'days_ago'    => 3,
                    'attendees'   => [['Alya Rahmawati', 'customer@tiketin.id']],
                    'checkin_idx' => null,
                ],
                [
                    'code'        => 'TKT-20261130-0103',
                    'user_id'     => $cust2Id,
                    'slug'        => 'blue-court-invitational-basket-bulu-tangkis',
                    'tier'        => 'Courtside Pass',
                    'qty'         => 2,
                    'price'       => 65000,
                    'status'      => 'Paid',
                    'method'      => 'E-Wallet GoPay',
                    'days_ago'    => 2,
                    'attendees'   => [['Farhan Mahendra', 'farhan@tiketin.id'], ['Siti Hapsari', 'siti@mail.id']],
                    'checkin_idx' => 0,
                ],
                [
                    'code'        => 'TKT-20261201-0104',
                    'user_id'     => $cust2Id,
                    'slug'        => 'pekan-ilustrasi-zine-nusantara',
                    'tier'        => 'Weekend Pass + Workshop',
                    'qty'         => 2,
                    'price'       => 95000,
                    'status'      => 'Paid',
                    'method'      => 'QRIS',
                    'days_ago'    => 1,
                    'attendees'   => [['Farhan Mahendra', 'farhan@tiketin.id'], ['Naufal Azhari', 'naufal@mail.id']],
                    'checkin_idx' => null,
                ],
                [
                    'code'        => 'TKT-20261202-0105',
                    'user_id'     => $cust1Id,
                    'slug'        => 'surabaya-web-architecture-summit-2026',
                    'tier'        => 'Regular',
                    'qty'         => 2,
                    'price'       => 125000,
                    'status'      => 'Pending',
                    'method'      => 'Virtual Account Mandiri',
                    'days_ago'    => 0,
                    'attendees'   => [['Alya Rahmawati', 'customer@tiketin.id'], ['Dina Lestari', 'dina@mail.id']],
                    'checkin_idx' => null,
                ],
            ];

            foreach ($sampleBookings as $idx => $sb) {
                $bookingDate = date('Y-m-d H:i:s', strtotime('-' . $sb['days_ago'] . ' days'));
                $subtotal    = $sb['price'] * $sb['qty'];
                $adminFee    = 5000;
                $total       = $subtotal + $adminFee;
                $expiredAt   = $sb['status'] === 'Pending'
                    ? date('Y-m-d H:i:s', strtotime('+15 minutes'))
                    : date('Y-m-d H:i:s', strtotime($bookingDate . ' +15 minutes'));

                $this->db->table('bookings')->insert([
                    'booking_code' => $sb['code'],
                    'user_id'      => $sb['user_id'],
                    'event_id'     => $eventIds[$sb['slug']],
                    'booking_date' => $bookingDate,
                    'subtotal'     => $subtotal,
                    'admin_fee'    => $adminFee,
                    'discount'     => 0,
                    'total_amount' => $total,
                    'status'       => $sb['status'],
                    'expired_at'   => $expiredAt,
                    'created_at'   => $bookingDate,
                    'updated_at'   => $bookingDate,
                ]);
                $bookingId = (int) $this->db->insertID();

                $tcId = $ticketIdMap[$sb['slug'] . '|' . $sb['tier']];
                $this->db->table('booking_items')->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $tcId,
                    'quantity'           => $sb['qty'],
                    'unit_price'         => $sb['price'],
                    'subtotal'           => $subtotal,
                    'attendee_notes'     => json_encode($sb['attendees']),
                ]);
                $itemId = (int) $this->db->insertID();

                $payRef = 'PAY-' . strtoupper(substr(md5($sb['code']), 0, 10));
                $this->db->table('payments')->insert([
                    'booking_id'        => $bookingId,
                    'payment_reference' => $payRef,
                    'payment_method'    => $sb['method'],
                    'amount'            => $total,
                    'payment_status'    => $sb['status'] === 'Paid' ? 'Paid' : 'Pending',
                    'paid_at'           => $sb['status'] === 'Paid' ? $bookingDate : null,
                    'created_at'        => $bookingDate,
                    'updated_at'        => $bookingDate,
                ]);
                $paymentId = (int) $this->db->insertID();

                if ($sb['status'] === 'Paid') {
                    $this->db->table('payment_logs')->insert([
                        'payment_id'       => $paymentId,
                        'gateway_event_id' => 'EVT-GW-' . ($idx + 1001),
                        'payload'          => json_encode([
                            'payment_reference' => $payRef,
                            'status'            => 'Paid',
                            'amount'            => $total,
                            'method'            => $sb['method'],
                        ]),
                        'signature_valid'  => 1,
                        'processed_at'     => $bookingDate,
                    ]);

                    foreach ($sb['attendees'] as $aIdx => [$attName, $attEmail]) {
                        $tCode   = sprintf('ETK-%d%02d%02d', 26, $idx + 1, $aIdx + 1);
                        $qrToken = bin2hex(random_bytes(20));
                        $isUsed  = ($sb['checkin_idx'] !== null && $sb['checkin_idx'] === $aIdx);

                        $this->db->table('e_tickets')->insert([
                            'booking_item_id' => $itemId,
                            'ticket_code'     => $tCode,
                            'attendee_name'   => $attName,
                            'attendee_email'  => $attEmail,
                            'qr_token'        => $qrToken,
                            'status'          => $isUsed ? 'Used' : 'Valid',
                            'issued_at'       => $bookingDate,
                        ]);
                        $ticketId = (int) $this->db->insertID();

                        if ($isUsed) {
                            $this->db->table('check_ins')->insert([
                                'e_ticket_id'  => $ticketId,
                                'officer_id'   => $officerId,
                                'checkin_time' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                                'status'       => 'success',
                                'notes'        => 'Check-in terverifikasi di pintu utama',
                            ]);
                        }
                    }
                }
            }

            // Seed initial activity logs
            $this->db->table('activity_logs')->insertBatch([
                ['user_id' => $adminId, 'activity' => 'system.init', 'description' => 'Inisialisasi data awal platform TIKETIN', 'ip_address' => '127.0.0.1', 'created_at' => $now],
                ['user_id' => $org1Id, 'activity' => 'event.publish', 'description' => 'Mempublikasikan Surabaya Web Architecture Summit 2026', 'ip_address' => '127.0.0.1', 'created_at' => $now],
                ['user_id' => $cust1Id, 'activity' => 'booking.paid', 'description' => 'Pembayaran TKT-20261128-0101 terverifikasi via QRIS', 'ip_address' => '127.0.0.1', 'created_at' => $now],
                ['user_id' => $officerId, 'activity' => 'checkin.success', 'description' => 'Validasi e-ticket ETK-260101 berhasil', 'ip_address' => '127.0.0.1', 'created_at' => $now],
            ]);
        }
    }
}
