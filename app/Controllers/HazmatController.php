<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class HazmatController
{
    public function index(): string
    {
        return View::render('hazmat/index', ['title' => 'Hazmat Training']);
    }

    public function submit(): never
    {
        if (RateLimit::tooManyAttempts(Request::ip(), 5, 600)) {
            Session::flash('error', 'Too many submissions. Try again later.');
            Response::back();
        }

        $data = Request::only(['f_name', 'l_name', 'email', 'mobile']);
        $validator = Validator::make($data, [
            'f_name' => 'required|min:2|max:30',
            'l_name' => 'required|min:1|max:30',
            'email'  => 'required|email|max:30',
            'mobile' => 'required|mobile',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please fix the errors.');
            Response::back();
        }

        Database::insert('hazmat', $data);
        Session::flash('success', 'Thanks! Your Hazmat training enquiry is registered. We\'ll be in touch.');
        Response::redirect(url('/hazmat'));
    }
}
