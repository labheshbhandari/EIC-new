<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\ClubMember;

class AuthController
{
    public function showLogin(): string
    {
        return View::render('auth/login', ['title' => 'Login']);
    }

    public function login(): never
    {
        $email = trim((string) Request::input('email', ''));
        $password = (string) Request::input('password', '');

        if (RateLimit::tooManyAttempts($email ?: Request::ip(), 5, 900)) {
            Session::flash('error', 'Too many login attempts. Please wait 15 minutes and try again.');
            Response::back();
        }

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email'    => 'required|email',
            'password' => 'required|min:1',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld(['email' => $email]);
            Session::flash('error', 'Please enter a valid email and password.');
            Response::back();
        }

        if (!Auth::attemptMember($email, $password)) {
            Session::flashOld(['email' => $email]);
            Session::flash('error', 'Invalid credentials, or your account is not yet active.');
            Response::back();
        }

        Session::flash('success', 'Welcome back!');
        Response::redirect(url('/member/dashboard'));
    }

    public function showRegister(): string
    {
        $cities = [
            'PNQ-PUNE', 'MUM-MUMBAI', 'DEL-DELHI', 'AMD-AHMEDABAD',
            'BAN-BARODA', 'BAN-BANGALORE', 'CHE-CHENNAI', 'HYD-HYDERABAD',
            'CAL-KOLKATTA(CULCATTA)', 'NAG-NAGPUR', 'NSK-NASIK', 'PAT-PATNA', 'OTHER',
        ];
        $workTypes = [
            'CUSTOM CLEARANCE', 'FREIGHT', 'LOGISTICS', 'SHIPPING LINE',
            'CONSOL AGENT', 'YARD/ICD/CWC/CONCONRD', 'NVOCC', 'TRANSPORTER', 'OTHER',
        ];
        return View::render('auth/register', [
            'title'     => 'Join the Club',
            'cities'    => $cities,
            'workTypes' => $workTypes,
        ]);
    }

    public function register(): never
    {
        $data = Request::only([
            'f_name', 'm_name', 'l_name', 'c_name', 'city_port',
            'p_email', 'c_email', 'pmobile', 'cmobile',
            'address', 'dob', 'work_type', 'p_specify',
            'password', 'password_confirmation', 'agree',
        ]);

        $validator = Validator::make($data, [
            'f_name'    => 'required|min:2|max:100',
            'l_name'    => 'required|min:1|max:100',
            'c_name'    => 'required|min:2|max:100',
            'city_port' => 'required|max:100',
            'p_email'   => 'required|email|max:50|unique:club_member,p_email',
            'pmobile'   => 'required|mobile|unique:club_member,pmobile',
            'address'   => 'required|min:5|max:500',
            'dob'       => 'required|date',
            'work_type' => 'required|max:200',
            'password'  => 'required|min:8|max:72|confirmed',
            'agree'     => 'required|accepted',
        ], [
            'agree.required' => 'You must accept the terms to continue.',
            'agree.accepted' => 'You must accept the terms to continue.',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please fix the errors below.');
            Response::back();
        }

        $hash = password_hash($data['password'], PASSWORD_ARGON2ID);
        $eximId = ClubMember::nextEximId();

        $insertId = Database::insert('club_member', [
            'eximid'        => $eximId,
            'f_name'        => $data['f_name'],
            'm_name'        => $data['m_name'] ?? '',
            'l_name'        => $data['l_name'],
            'c_name'        => $data['c_name'],
            'city_port'     => $data['city_port'],
            'p_email'       => $data['p_email'],
            'c_email'       => $data['c_email'] ?? null,
            'pmobile'       => $data['pmobile'],
            'cmobile'       => $data['cmobile'] ?? null,
            'address'       => $data['address'],
            'dob'           => $data['dob'],
            'work_type'     => $data['work_type'],
            'p_specify'     => $data['p_specify'] ?? '',
            'pass'          => '',
            'password_hash' => $hash,
            'status'        => 0,  // pending admin approval
            'color'         => '',
        ]);

        Session::flash('success', "Registration received! Your member ID is {$eximId}. We'll email you once your account is approved.");
        Response::redirect(url('/login'));
    }

    public function logout(): never
    {
        Auth::logoutMember();
        Session::flash('success', 'You\'ve been logged out.');
        Response::redirect(url('/'));
    }

    public function showForgot(): string
    {
        return View::render('auth/forgot', ['title' => 'Forgot Password']);
    }

    public function sendReset(): never
    {
        $email = trim((string) Request::input('email', ''));

        $validator = Validator::make(['email' => $email], ['email' => 'required|email']);
        if ($validator->fails()) {
            Session::flash('error', 'Please enter a valid email.');
            Response::back();
        }

        $member = ClubMember::findByEmail($email);
        if ($member) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            Database::insert('password_resets', [
                'user_type'  => 'member',
                'user_id'    => $member['id'],
                'email'      => $email,
                'token_hash' => $hash,
                'expires_at' => date('Y-m-d H:i:s', time() + 3600),
                'ip_address' => Request::ip(),
            ]);
            // TODO: send email with link to /reset-password/{$token}
        }

        // Always show same message (don't leak which emails exist)
        Session::flash('success', 'If that email is in our system, a password reset link has been sent. Check your inbox.');
        Response::redirect(url('/login'));
    }

    public function showReset(string $token): string
    {
        return View::render('auth/reset', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function resetPassword(): never
    {
        $data = Request::only(['token', 'password', 'password_confirmation']);
        $validator = Validator::make($data, [
            'token'    => 'required|min:64',
            'password' => 'required|min:8|max:72|confirmed',
        ]);
        if ($validator->fails()) {
            Session::flash('error', $validator->firstError() ?? 'Please check the form.');
            Response::back();
        }

        $hash = hash('sha256', $data['token']);
        $reset = Database::fetch(
            'SELECT * FROM password_resets WHERE token_hash = :h AND used_at IS NULL AND expires_at > NOW() LIMIT 1',
            ['h' => $hash]
        );
        if (!$reset) {
            Session::flash('error', 'This reset link is invalid or expired.');
            Response::redirect(url('/forgot-password'));
        }

        $newHash = password_hash($data['password'], PASSWORD_ARGON2ID);
        Database::update('club_member',
            ['password_hash' => $newHash, 'pass' => ''],
            'id = :id', ['id' => $reset['user_id']]);

        Database::update('password_resets',
            ['used_at' => date('Y-m-d H:i:s')],
            'id = :id', ['id' => $reset['id']]);

        Session::flash('success', 'Your password has been reset. You can now log in.');
        Response::redirect(url('/login'));
    }
}
