<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class StallBookingController
{
    public function index(): string
    {
        // Stall booking is part of the Pune June 2026 event — forward there.
        Response::redirect(url('/events/pune-june-2026/stall-booking'));
    }

    public function submit(): never
    {
        if (!empty(Request::input('website'))) Response::redirect(url('/stall-booking'));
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
            'industry_type'   => 'required|max:100',
            'city'            => 'required|max:100',
            'company_profile' => 'max:5000',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please check the form.');
            Response::back();
        }

        Database::insert('stall_bookings', [
            'company_name'   => $data['company_name'],
            'contact_person' => $data['contact_person'],
            'mobile'         => $data['mobile'],
            'email'          => $data['email'],
            'industry_type'  => $data['industry_type'],
            'company_profile'=> $data['company_profile'] ?? '',
            'city'           => $data['city'],
            'payment_status' => 'pending',
        ]);

        Session::flash('success', 'Thanks! Your stall enquiry is in. Our team will reach out within 1-2 working days.');
        Response::redirect(url('/stall-booking'));
    }
}
