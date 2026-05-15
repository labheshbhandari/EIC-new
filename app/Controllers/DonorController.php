<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class DonorController
{
    public function index(): string
    {
        $cities = Database::fetchAll('SELECT id, city_name FROM city_for_doner_register ORDER BY city_name');
        return View::render('donor/index', [
            'title'  => 'Blood Donor Registration',
            'cities' => $cities,
        ]);
    }

    public function submit(): never
    {
        if (RateLimit::tooManyAttempts(Request::ip(), 5, 600)) {
            Session::flash('error', 'Too many submissions. Try again later.');
            Response::back();
        }

        $data = Request::only([
            'f_name', 'm_name', 'l_name', 'city_id', 'other_city_name',
            'pmobile', 'omobile', 'p_email', 'o_email', 'blood_group',
        ]);

        $validator = Validator::make($data, [
            'f_name'      => 'required|min:2|max:20',
            'l_name'      => 'required|min:1|max:20',
            'city_id'     => 'required|integer',
            'pmobile'     => 'required|mobile',
            'p_email'     => 'required|email|max:50',
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please fix the errors.');
            Response::back();
        }

        Database::insert('registr_doner', [
            'city_id'         => (int) $data['city_id'],
            'blood_bank_id'   => 0,
            'f_name'          => $data['f_name'],
            'm_name'          => $data['m_name'] ?? '',
            'l_name'          => $data['l_name'],
            'other_city_name' => $data['other_city_name'] ?? '',
            'pmobile'         => $data['pmobile'],
            'omobile'         => $data['omobile'] ?? '',
            'p_email'         => $data['p_email'],
            'o_email'         => $data['o_email'] ?? '',
            'blood_group'     => $data['blood_group'],
            'registered_date' => date('Y-m-d'),
            'before1day_date' => '',
            'remind_flag'     => 0,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        Session::flash('success', 'Thank you for registering as a blood donor. You\'re now part of the EIC emergency response network.');
        Response::redirect(url('/donor-registration'));
    }
}
