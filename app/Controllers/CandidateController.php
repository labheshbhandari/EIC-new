<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimit;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;

class CandidateController
{
    public function index(): string
    {
        return View::render('candidate/index', ['title' => 'Candidate Registration']);
    }

    public function submit(): never
    {
        if (RateLimit::tooManyAttempts(Request::ip(), 5, 600)) {
            Session::flash('error', 'Too many submissions. Try again later.');
            Response::back();
        }

        $data = Request::only([
            'c_name', 'c_number', 'c_email', 'company_name', 'position',
            'work_exp', 'work_dep', 'area_of_job', 'work_type', 'c_areas',
            'c_education', 'c_achievements', 'salary_from_date', 'salary_to_date',
        ]);

        $validator = Validator::make($data, [
            'c_name'        => 'required|min:2|max:50',
            'c_number'      => 'required|mobile',
            'c_email'       => 'required|email|max:50',
            'company_name'  => 'max:50',
            'position'      => 'max:50',
            'work_exp'      => 'required|max:10',
            'c_education'   => 'required|max:255',
        ]);

        if ($validator->fails()) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', $validator->firstError() ?? 'Please fix the errors.');
            Response::back();
        }

        // Handle resume upload
        $resumePath = '';
        $file = Request::file('resume_file');
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $allowed = ['pdf', 'doc', 'docx'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $size = $file['size'];
            if (in_array($ext, $allowed, true) && $size <= 5 * 1024 * 1024) {
                $newName = 'resume_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $dest = BASE_PATH . '/storage/uploads/resumes/' . $newName;
                if (!is_dir(dirname($dest))) {
                    mkdir(dirname($dest), 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $resumePath = 'resumes/' . $newName;
                }
            }
        }

        Database::insert('request', array_merge($data, [
            'c_areas'        => $data['c_areas'] ?? '',
            'c_achievements' => $data['c_achievements'] ?? '',
            'resume_file'    => $resumePath,
            'websit_name'    => '',
            'referral'       => '',
        ]));

        Session::flash('success', 'Thanks! Your candidate profile is registered. Recruiters will reach out via email.');
        Response::redirect(url('/candidate-registration'));
    }
}
