<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;

class IntegrityController extends Controller
{
    public function index()
    {
        $report = Attendance::verifyChain();

        return view('admin.integrity', compact('report'));
    }
}