<?php

namespace App\Controllers\Member;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class ProfileController
{
    public function edit(): string
    {
        return View::render('members/profile', [
            'title'  => 'My Profile',
            'member' => Auth::member(),
        ]);
    }

    public function update(): never
    {
        $member = Auth::member();
        $data = Request::only(['f_name', 'm_name', 'l_name', 'c_name', 'pmobile', 'cmobile', 'address', 'c_email', 'work_type']);

        $validator = Validator::make($data, [
            'f_name'    => 'required|min:1|max:100',
            'l_name'    => 'required|min:1|max:100',
            'c_name'    => 'required|min:1|max:100',
            'pmobile'   => 'required|mobile',
            'address'   => 'required|min:5|max:500',
            'work_type' => 'required|max:200',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please check the form.');
            Response::back();
        }

        Database::update('club_member', $data, 'id = :id', ['id' => $member['id']]);
        Session::flash('success', 'Profile updated.');
        Response::redirect(url('/member/profile'));
    }
}
