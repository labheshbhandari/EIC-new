<?php

namespace App\Models;

use App\Core\Database;

class JuneEvent extends Model
{
    /**
     * Generate the next reg_no in the form: [first letter of name][counter].
     * Counter is shared across exhibition/dinner registrations and starts at 7777.
     */
    public static function generateRegNo(string $name): string
    {
        $first = strtoupper(substr(trim($name), 0, 1)) ?: 'X';

        $row = Database::fetch("SELECT id, counter FROM event_reg_counter LIMIT 1");
        if (!$row) {
            $id = Database::insert('event_reg_counter', ['counter' => 7777]);
            $counter = 7777;
        } else {
            $counter = (int) $row['counter'] + 1;
            Database::update('event_reg_counter', ['counter' => $counter], 'id = :id', ['id' => $row['id']]);
        }
        return $first . $counter;
    }

    /**
     * Check whether the given email belongs to an active EIC member.
     * Used for dinner pricing (members ₹1,500, others ₹5,000).
     */
    public static function isClubMember(string $email): bool
    {
        if ($email === '') return false;
        $row = Database::fetchColumn(
            "SELECT 1 FROM club_member
             WHERE status = 1 AND (p_email = :e_personal OR c_email = :e_company) LIMIT 1",
            ['e_personal' => $email, 'e_company' => $email]
        );
        return !empty($row);
    }

    public static function insertExhibition(array $data): int
    {
        return Database::insert('exhibition_registrations', $data);
    }

    public static function insertDinner(array $data): int
    {
        return Database::insert('dinner_registrations', $data);
    }

    public static function insertStall(array $data): int
    {
        return Database::insert('stall_bookings', $data);
    }

    /**
     * Find a registration by reg_no. Returns ['row' => ..., 'table' => ..., 'event_type' => ...] or null.
     */
    public static function findByRegNo(string $regNo): ?array
    {
        $row = Database::fetch("SELECT * FROM exhibition_registrations WHERE reg_no = :r LIMIT 1", ['r' => $regNo]);
        if ($row) return ['row' => $row, 'table' => 'exhibition_registrations', 'event_type' => 'Exhibition Registration'];

        $row = Database::fetch("SELECT * FROM dinner_registrations WHERE reg_no = :r LIMIT 1", ['r' => $regNo]);
        if ($row) return ['row' => $row, 'table' => 'dinner_registrations', 'event_type' => 'Evening Dinner Registration'];

        return null;
    }

    public static function markAttendance(string $regNo, string $table): bool
    {
        $allowed = ['exhibition_registrations', 'dinner_registrations'];
        if (!in_array($table, $allowed, true)) return false;
        $rows = Database::update($table, ['attendance' => 1], 'reg_no = :r', ['r' => $regNo]);
        return $rows > 0;
    }

    /** Pull registrations whose reminder is due. */
    public static function dueReminders(string $table, int $intervalHours): array
    {
        if (!in_array($table, ['exhibition_registrations', 'dinner_registrations'], true)) return [];
        $cutoff = date('Y-m-d H:i:s', time() - $intervalHours * 3600);
        return Database::fetchAll(
            "SELECT * FROM {$table}
             WHERE reminder_status = 'Active'
               AND (last_reminder_sent IS NULL OR last_reminder_sent < :c)",
            ['c' => $cutoff]
        );
    }

    public static function touchReminder(int $id, string $table): void
    {
        if (!in_array($table, ['exhibition_registrations', 'dinner_registrations'], true)) return;
        Database::update($table, ['last_reminder_sent' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
    }

    public static function stopAllReminders(): void
    {
        Database::query("UPDATE exhibition_registrations SET reminder_status = 'Stopped' WHERE reminder_status = 'Active'");
        Database::query("UPDATE dinner_registrations     SET reminder_status = 'Stopped' WHERE reminder_status = 'Active'");
    }

    /** Stats for the admin/event landing page. */
    public static function counts(): array
    {
        return [
            'exhibition' => (int) Database::fetchColumn("SELECT COUNT(*) FROM exhibition_registrations"),
            'dinner'     => (int) Database::fetchColumn("SELECT COUNT(*) FROM dinner_registrations"),
            'stall'      => (int) Database::fetchColumn("SELECT COUNT(*) FROM stall_bookings"),
        ];
    }
}
