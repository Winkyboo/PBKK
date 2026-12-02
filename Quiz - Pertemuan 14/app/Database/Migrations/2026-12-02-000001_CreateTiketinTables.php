<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinTables extends Migration
{
    public function up()
    {
        // 1. roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'role_name'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('role_name');
        $this->forge->createTable('roles', true);

        // 2. users
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'role_id'          => ['type' => 'INT'],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'            => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'reset_token'      => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true],
            'reset_expires_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', '', 'NO ACTION');
        $this->forge->createTable('users', true);

        // 3. event_categories
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 1000, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('category_name');
        $this->forge->createTable('event_categories', true);

        // 4. events
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'organizer_id' => ['type' => 'INT'],
            'category_id'  => ['type' => 'INT'],
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 4000, 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME'],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 160],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 500],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('organizer_id');
        $this->forge->addKey('category_id');
        $this->forge->addKey('status');
        $this->forge->addKey('event_date');
        $this->forge->addForeignKey('organizer_id', 'users', 'id', '', 'NO ACTION');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', '', 'NO ACTION');
        $this->forge->createTable('events', true);

        // 5. ticket_categories
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'auto_increment' => true],
            'event_id'      => ['type' => 'INT'],
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'         => ['type' => 'INT', 'default' => 0],
            'reserved_qty'  => ['type' => 'INT', 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'default' => 5],
            'sale_start'    => ['type' => 'DATETIME', 'null' => true],
            'sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('event_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('event_id', 'events', 'id', '', 'NO ACTION');
        $this->forge->createTable('ticket_categories', true);

        // 6. bookings
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'booking_code' => ['type' => 'VARCHAR', 'constraint' => 40],
            'user_id'      => ['type' => 'INT'],
            'event_id'     => ['type' => 'INT'],
            'booking_date' => ['type' => 'DATETIME'],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'admin_fee'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'discount'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Pending'],
            'expired_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('event_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', '', 'NO ACTION');
        $this->forge->addForeignKey('event_id', 'events', 'id', '', 'NO ACTION');
        $this->forge->createTable('bookings', true);

        // 7. booking_items
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'auto_increment' => true],
            'booking_id'         => ['type' => 'INT'],
            'ticket_category_id' => ['type' => 'INT'],
            'quantity'           => ['type' => 'INT'],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'attendee_notes'     => ['type' => 'VARCHAR', 'constraint' => 4000, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('booking_id');
        $this->forge->addKey('ticket_category_id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', '', 'NO ACTION');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', '', 'NO ACTION');
        $this->forge->createTable('booking_items', true);

        // 8. payments
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'auto_increment' => true],
            'booking_id'        => ['type' => 'INT'],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 80],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'payment_status'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Pending'],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('payment_reference');
        $this->forge->addKey('booking_id');
        $this->forge->addKey('payment_status');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', '', 'NO ACTION');
        $this->forge->createTable('payments', true);

        // 9. e_tickets
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'booking_item_id' => ['type' => 'INT'],
            'ticket_code'     => ['type' => 'VARCHAR', 'constraint' => 45],
            'attendee_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'attendee_email'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'qr_token'        => ['type' => 'VARCHAR', 'constraint' => 128],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Valid'],
            'issued_at'       => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->addUniqueKey('qr_token');
        $this->forge->addKey('booking_item_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', '', 'NO ACTION');
        $this->forge->createTable('e_tickets', true);

        // 10. check_ins
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'e_ticket_id'  => ['type' => 'INT'],
            'officer_id'   => ['type' => 'INT'],
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'success'],
            'notes'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('e_ticket_id');
        $this->forge->addKey('officer_id');
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', '', 'NO ACTION');
        $this->forge->addForeignKey('officer_id', 'users', 'id', '', 'NO ACTION');
        $this->forge->createTable('check_ins', true);

        // 11. payment_logs
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'payment_id'       => ['type' => 'INT'],
            'gateway_event_id' => ['type' => 'VARCHAR', 'constraint' => 100],
            'payload'          => ['type' => 'VARCHAR', 'constraint' => 4000],
            'signature_valid'  => ['type' => 'SMALLINT', 'default' => 0],
            'processed_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('gateway_event_id');
        $this->forge->addKey('payment_id');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', '', 'NO ACTION');
        $this->forge->createTable('payment_logs', true);

        // 12. activity_logs
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'null' => true],
            'activity'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'VARCHAR', 'constraint' => 1000, 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('activity');
        $this->forge->addForeignKey('user_id', 'users', 'id', '', 'NO ACTION');
        $this->forge->createTable('activity_logs', true);

        // 13. event_officers
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'event_id'    => ['type' => 'INT'],
            'officer_id'  => ['type' => 'INT'],
            'assigned_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['event_id', 'officer_id']);
        $this->forge->addForeignKey('event_id', 'events', 'id', '', 'NO ACTION');
        $this->forge->addForeignKey('officer_id', 'users', 'id', '', 'NO ACTION');
        $this->forge->createTable('event_officers', true);
    }

    public function down()
    {
        $this->forge->dropTable('event_officers', true);
        $this->forge->dropTable('activity_logs', true);
        $this->forge->dropTable('payment_logs', true);
        $this->forge->dropTable('check_ins', true);
        $this->forge->dropTable('e_tickets', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('booking_items', true);
        $this->forge->dropTable('bookings', true);
        $this->forge->dropTable('ticket_categories', true);
        $this->forge->dropTable('events', true);
        $this->forge->dropTable('event_categories', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}
