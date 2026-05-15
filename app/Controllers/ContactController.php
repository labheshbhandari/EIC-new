<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class ContactController
{
    public function index(): string
    {
        return View::render('contact/index', [
            'title'       => 'Contact',
            'description' => 'Get in touch with Exim Integrated Club — for membership, events, partnerships, or general queries.',
        ]);
    }

    public function submit(): never
    {
        // Honeypot field "website" — bots fill it, humans don't
        if (!empty(Request::input('website'))) {
            Response::redirect(url('/contact'));
        }

        // Basic IP rate-limit
        if (RateLimit::tooManyAttempts(Request::ip(), 8, 600)) {
            Session::flash('error', 'Too many submissions. Please try again later.');
            Response::back();
        }

        $data = Request::only(['contact_name', 'contact_email', 'contact_subject', 'contact_message']);
        $validator = Validator::make($data, [
            'contact_name'    => 'required|min:2|max:200',
            'contact_email'   => 'required|email|max:100',
            'contact_subject' => 'required|min:3|max:100',
            'contact_message' => 'required|min:10|max:5000',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please check the form and try again.');
            Response::back();
        }

        Database::insert('contact_form', [
            'contact_name'    => $data['contact_name'],
            'contact_email'   => $data['contact_email'],
            'contact_url'     => '',
            'contact_subject' => $data['contact_subject'],
            'contact_message' => $data['contact_message'],
        ]);

        Session::flash('success', 'Thanks — your message is in. We\'ll get back to you within 1-2 working days.');
        Response::redirect(url('/contact'));
    }
}
