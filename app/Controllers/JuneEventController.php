<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Logger;
use App\Core\QrCode;
use App\Core\RateLimit;
use App\Core\Razorpay;
use App\Core\Request;
use App\Core\Response;
use App\Core\SendPulse;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\JuneEvent;

class JuneEventController
{
    /* ================================================================
     |  Landing page
     * ================================================================ */
    public function index(): string
    {
        return View::render('june_event/index', [
            'title'       => 'Pune Event – June 2026',
            'description' => 'Exhibition cum Training, Networking Dinner, and Stall Booking for the EIC Pune Event on 2nd June 2026.',
            'event'       => self::eventConfig(),
            'counts'      => JuneEvent::counts(),
        ]);
    }

    /* ================================================================
     |  Exhibition registration (free)
     * ================================================================ */
    public function showExhibition(): string
    {
        return View::render('june_event/exhibition', [
            'title'   => 'Exhibition Registration – Pune Event',
            'event'   => self::eventConfig(),
            'sectors' => require BASE_PATH . '/config/sectors.php',
        ]);
    }

    public function submitExhibition(): never
    {
        if (RateLimit::tooManyAttempts(Request::ip(), 6, 600)) {
            Session::flash('error', 'Too many submissions. Please try again later.');
            Response::back();
        }

        $errors = $this->validateRegistrationCommon();
        $first  = trim((string) Request::input('first_name', ''));
        $last   = trim((string) Request::input('last_name', ''));
        $email  = trim((string) Request::input('email', ''));
        $mobile = trim((string) Request::input('mobile', ''));
        $company= trim((string) Request::input('company', ''));
        $category= trim((string) Request::input('category', ''));
        $sector = $this->collectSector();

        if ($sector === '') $errors['sector'][] = 'Please select at least one sector.';

        if (!empty($errors)) {
            Session::flashErrors($errors);
            Session::flashOld(Request::all());
            Session::flash('error', $errors[array_key_first($errors)][0] ?? 'Please complete the form.');
            Response::back();
        }

        $name   = trim($first . ' ' . $last);
        $regNo  = JuneEvent::generateRegNo($name);

        try {
            JuneEvent::insertExhibition([
                'name'            => $name,
                'email'           => $email,
                'company'         => $company,
                'mobile'          => $mobile,
                'category'        => $category,
                'sector'          => $sector,
                'reg_no'          => $regNo,
                'reminder_status' => 'Active',
            ]);
        } catch (\Throwable $e) {
            Logger::error('Exhibition insert failed: ' . $e->getMessage());
            Session::flash('error', 'Could not save your registration. Please try again.');
            Response::back();
        }

        $this->generateQr($regNo);
        $this->sendConfirmation($email, $name, $regNo, 'exhibition');

        Session::flash('success', 'Registration confirmed! Please check your email for your QR pass.');
        Response::redirect(url("/events/pune-june-2026/success?reg={$regNo}&type=exhibition"));
    }

    /* ================================================================
     |  Dinner registration (paid via Razorpay)
     * ================================================================ */
    public function showDinner(): string
    {
        return View::render('june_event/dinner', [
            'title'    => 'Networking Dinner Registration – Pune Event',
            'event'    => self::eventConfig(),
            'sectors'  => require BASE_PATH . '/config/sectors.php',
            'rzp_key'  => Razorpay::publicKey(),
        ]);
    }

    public function checkEicEmail(): never
    {
        $email = trim((string) Request::input('email', ''));
        $member = JuneEvent::isClubMember($email);
        $amount = $member
            ? (int) env('PUNE_DINNER_FEE_MEMBER', 1500)
            : (int) env('PUNE_DINNER_FEE_NONMEMBER', 5000);
        Response::json(['is_member' => $member, 'amount' => $amount]);
    }

    public function createDinnerOrder(): never
    {
        $email  = trim((string) Request::input('email', ''));
        $member = JuneEvent::isClubMember($email);
        $amount = $member
            ? (int) env('PUNE_DINNER_FEE_MEMBER', 1500)
            : (int) env('PUNE_DINNER_FEE_NONMEMBER', 5000);

        $order = Razorpay::createOrder($amount, 'dinner_' . time());
        if (!$order) {
            Response::json(['error' => 'Could not create payment order. Please try again.'], 500);
        }
        Response::json([
            'order_id'  => $order['id'],
            'amount'    => $order['amount'],
            'currency'  => $order['currency'],
            'is_member' => $member,
        ]);
    }

    public function submitDinner(): never
    {
        $orderId   = trim((string) Request::input('razorpay_order_id', ''));
        $paymentId = trim((string) Request::input('razorpay_payment_id', ''));
        $signature = trim((string) Request::input('razorpay_signature', ''));

        if (!$orderId || !$paymentId || !$signature) {
            Session::flash('error', 'Payment details missing. Please try again.');
            Response::redirect(url('/events/pune-june-2026/dinner-registration'));
        }

        if (!Razorpay::verifySignature($orderId, $paymentId, $signature)) {
            Logger::error("Razorpay signature verification failed for order {$orderId}");
            Session::flash('error', 'Payment verification failed. If you were charged, contact support with the order id.');
            Response::redirect(url('/events/pune-june-2026/dinner-registration'));
        }

        $errors = $this->validateRegistrationCommon();
        $sector = $this->collectSector();
        if ($sector === '') $errors['sector'][] = 'Please select at least one sector.';
        if (!empty($errors)) {
            Logger::error('Dinner form invalid POST after payment ' . $paymentId);
            Session::flash('error', 'Form validation failed after payment. Please contact support with reference: ' . $paymentId);
            Response::redirect(url('/events/pune-june-2026/dinner-registration'));
        }

        $first   = trim((string) Request::input('first_name', ''));
        $last    = trim((string) Request::input('last_name', ''));
        $email   = trim((string) Request::input('email', ''));
        $mobile  = trim((string) Request::input('mobile', ''));
        $company = trim((string) Request::input('company', ''));
        $category= trim((string) Request::input('category', ''));
        $name    = trim($first . ' ' . $last);

        $isMember = JuneEvent::isClubMember($email);
        $amount   = $isMember
            ? (int) env('PUNE_DINNER_FEE_MEMBER', 1500)
            : (int) env('PUNE_DINNER_FEE_NONMEMBER', 5000);

        $regNo = JuneEvent::generateRegNo($name);

        try {
            JuneEvent::insertDinner([
                'name'                    => $name,
                'email'                   => $email,
                'company'                 => $company,
                'mobile'                  => $mobile,
                'category'                => $category,
                'sector'                  => $sector,
                'reg_no'                  => $regNo,
                'reminder_status'         => 'Active',
                'amount_paid'             => $amount,
                'razorpay_transaction_id' => $paymentId,
            ]);
        } catch (\Throwable $e) {
            Logger::error('Dinner insert failed: ' . $e->getMessage() . ' (payment ' . $paymentId . ')');
            Session::flash('error', 'Saving registration failed. Contact support with payment ref: ' . $paymentId);
            Response::redirect(url('/events/pune-june-2026/dinner-registration'));
        }

        $this->generateQr($regNo);
        $this->sendConfirmation($email, $name, $regNo, 'dinner', [
            'amount' => $amount,
            'payment_id' => $paymentId,
        ]);

        Session::flash('success', 'Payment successful! Your seat is confirmed.');
        Response::redirect(url("/events/pune-june-2026/success?reg={$regNo}&type=dinner"));
    }

    /* ================================================================
     |  Stall booking
     * ================================================================ */
    public function showStall(): string
    {
        $industries = ['Logistics', 'CHA', 'Freight Forwarder', 'Exporter', 'Importer', 'Others'];
        return View::render('june_event/stall', [
            'title'      => 'Stall Booking – Pune Event',
            'event'      => self::eventConfig(),
            'industries' => $industries,
        ]);
    }

    public function submitStall(): never
    {
        if (RateLimit::tooManyAttempts(Request::ip(), 5, 600)) {
            Session::flash('error', 'Too many submissions. Try again later.');
            Response::back();
        }

        $data = Request::only(['company_name', 'contact_person', 'mobile', 'email', 'industry_type', 'company_profile', 'city']);
        $validator = Validator::make($data, [
            'company_name'    => 'required|min:2|max:255',
            'contact_person'  => 'required|min:2|max:255',
            'mobile'          => 'required|mobile',
            'email'           => 'required|email|max:255',
            'industry_type'   => 'required|in:Logistics,CHA,Freight Forwarder,Exporter,Importer,Others',
            'company_profile' => 'required|min:10|max:5000',
            'city'            => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please check the form.');
            Response::back();
        }

        try {
            JuneEvent::insertStall(array_merge($data, ['payment_status' => 'pending']));
        } catch (\Throwable $e) {
            Logger::error('Stall insert failed: ' . $e->getMessage());
            Session::flash('error', 'Could not save your booking. Please try again.');
            Response::back();
        }

        $this->sendStallConfirmation($data['email'], $data['contact_person'], $data['company_name']);

        Session::flash('success', 'Stall booking enquiry received! Our team will reach out within 1–2 working days.');
        Response::redirect(url('/events/pune-june-2026/stall-booking/success'));
    }

    public function stallSuccess(): string
    {
        return View::render('june_event/stall_success', [
            'title' => 'Stall Booking Received',
            'event' => self::eventConfig(),
        ]);
    }

    /* ================================================================
     |  Success screen for exhibition/dinner
     * ================================================================ */
    public function success(): string
    {
        $regNo = trim((string) Request::input('reg', ''));
        $type  = trim((string) Request::input('type', 'exhibition'));
        if ($regNo === '') Response::redirect(url('/events/pune-june-2026'));

        $found = JuneEvent::findByRegNo($regNo);
        if (!$found) {
            Response::abort(404, 'Registration not found.');
        }

        return View::render('june_event/success', [
            'title' => 'Registration Confirmed',
            'event' => self::eventConfig(),
            'reg'   => $found['row'],
            'eventType' => $found['event_type'],
            'qrUrl' => QrCode::urlFor($regNo),
            'downloadUrl' => url('/qr/' . rawurlencode($regNo) . '/download'),
        ]);
    }

    /* ================================================================
     |  QR endpoints + attendance
     * ================================================================ */
    public function qrServe(string $regNo): never
    {
        QrCode::serve(urldecode($regNo));
    }

    public function qrDownload(string $regNo): never
    {
        QrCode::download(urldecode($regNo));
    }

    public function markAttendance(string $regNo): string
    {
        $regNo = trim(urldecode($regNo));
        if ($regNo === '') {
            return View::render('june_event/mark_attendance', [
                'title' => 'Attendance', 'status' => 'invalid',
                'message' => 'Invalid QR code.', 'event' => self::eventConfig(),
            ]);
        }

        $found = JuneEvent::findByRegNo($regNo);
        if (!$found) {
            return View::render('june_event/mark_attendance', [
                'title' => 'Attendance', 'status' => 'invalid',
                'message' => 'Registration not found for ID: ' . $regNo, 'event' => self::eventConfig(),
            ]);
        }

        $row = $found['row'];
        if ((int) ($row['attendance'] ?? 0) === 1) {
            return View::render('june_event/mark_attendance', [
                'title' => 'Attendance', 'status' => 'already',
                'message' => 'Attendance already marked.',
                'name' => $row['name'], 'reg_no' => $row['reg_no'],
                'event_type' => $found['event_type'], 'event' => self::eventConfig(),
            ]);
        }

        JuneEvent::markAttendance($regNo, $found['table']);

        return View::render('june_event/mark_attendance', [
            'title' => 'Attendance Marked', 'status' => 'success',
            'message' => 'Attendance marked successfully!',
            'name' => $row['name'], 'reg_no' => $row['reg_no'],
            'event_type' => $found['event_type'], 'event' => self::eventConfig(),
        ]);
    }

    /* ================================================================
     |  Reminder cron — call from a scheduled task / wget
     * ================================================================ */
    public function sendReminders(): never
    {
        $event = self::eventConfig();
        $today = new \DateTimeImmutable();
        $eventDate = new \DateTimeImmutable($event['date']);

        if ($today > $eventDate) {
            JuneEvent::stopAllReminders();
            Response::json(['done' => true, 'message' => 'Event past — reminders stopped.']);
        }

        $daysLeft = (int) $today->diff($eventDate)->days;
        $intervalHours = $daysLeft <= 2 ? 24 : 168;

        $sent = 0;
        foreach (['exhibition_registrations' => 'Exhibition', 'dinner_registrations' => 'Networking Dinner'] as $table => $type) {
            $rows = JuneEvent::dueReminders($table, $intervalHours);
            foreach ($rows as $r) {
                $countdown = $daysLeft > 1 ? ($daysLeft . ' days') : '1 day';
                $this->sendReminder($r['email'], $r['name'], $r['reg_no'], $type, $countdown);
                JuneEvent::touchReminder((int) $r['id'], $table);
                $sent++;
            }
        }
        Response::json(['done' => true, 'sent' => $sent, 'days_left' => $daysLeft]);
    }

    /* ================================================================
     |  Helpers
     * ================================================================ */
    public static function eventConfig(): array
    {
        return [
            'date'           => env('PUNE_EVENT_DATE', '2026-06-02'),
            'date_display'   => env('PUNE_EVENT_DATE_DISPLAY', '2nd June 2026'),
            'name'           => env('PUNE_EVENT_NAME', 'Pune Event – June 2026'),
            'venue'          => env('PUNE_EVENT_VENUE', 'Pune'),
            'maps'           => env('PUNE_EVENT_MAPS', ''),
            'exhibition_time'=> env('PUNE_EXHIBITION_TIME', '10:00 AM – 5:00 PM'),
            'dinner_time'    => env('PUNE_DINNER_TIME', 'Evening – 7:00 PM'),
            'dinner_member'  => (int) env('PUNE_DINNER_FEE_MEMBER', 1500),
            'dinner_nonmember'=> (int) env('PUNE_DINNER_FEE_NONMEMBER', 5000),
        ];
    }

    private function validateRegistrationCommon(): array
    {
        $data = Request::only(['first_name', 'last_name', 'email', 'mobile', 'company', 'category']);
        $v = Validator::make($data, [
            'first_name' => 'required|min:1|max:80',
            'last_name'  => 'required|min:1|max:80',
            'email'      => 'required|email|max:120',
            'mobile'     => 'required|regex:/^\d{10}$/',
            'category'   => 'required|in:Service Provider,Exporter / Importer',
            'company'    => 'max:200',
        ], [
            'mobile.regex' => 'Mobile must be a 10-digit number.',
        ]);
        return $v->fails() ? $v->errors() : [];
    }

    private function collectSector(): string
    {
        $raw = Request::input('sector');
        if (is_array($raw)) {
            $clean = array_filter(array_map('trim', $raw), fn($s) => $s !== '');
            return implode(', ', $clean);
        }
        return trim((string) $raw);
    }

    private function generateQr(string $regNo): ?string
    {
        return QrCode::save(url('/mark-attendance/' . rawurlencode($regNo)), $regNo);
    }

    private function sendConfirmation(string $toEmail, string $toName, string $regNo, string $type, array $extra = []): void
    {
        $event = self::eventConfig();
        $template = $type === 'dinner' ? 'emails/dinner_confirmation' : 'emails/exhibition_confirmation';
        $subject  = $type === 'dinner'
            ? 'Registration Confirmation - Networking Dinner'
            : 'Registration Confirmation - Exhibition cum Training';

        $html = View::render($template, [
            'name'       => $toName,
            'regNo'      => $regNo,
            'qrUrl'      => QrCode::urlFor($regNo),
            'downloadUrl'=> url('/qr/' . rawurlencode($regNo) . '/download'),
            'event'      => $event,
            'amount'     => $extra['amount']     ?? null,
            'paymentId'  => $extra['payment_id'] ?? null,
            'paymentDate'=> date('d M Y, h:i A'),
        ]);

        $result = SendPulse::send($toEmail, $toName, $subject, $html);
        if (!($result['success'] ?? false)) {
            Logger::warn("Confirmation email failed for {$toEmail} ({$regNo})");
        }
    }

    private function sendStallConfirmation(string $toEmail, string $contact, string $company): void
    {
        $event = self::eventConfig();
        $html = View::render('emails/stall_confirmation', [
            'contactPerson' => $contact,
            'companyName'   => $company,
            'event'         => $event,
        ]);
        SendPulse::send($toEmail, $contact,
            'Stall Booking Application Received - Exhibition cum Training : Pune Event - June 2026',
            $html);
    }

    private function sendReminder(string $toEmail, string $toName, string $regNo, string $type, string $countdown): void
    {
        $event = self::eventConfig();
        $html = View::render('emails/reminder', [
            'name'      => $toName,
            'regNo'     => $regNo,
            'eventType' => $type,
            'countdown' => $countdown,
            'event'     => $event,
        ]);
        SendPulse::send($toEmail, $toName,
            "Reminder: {$event['name']} – {$countdown} to go!",
            $html);
    }
}
