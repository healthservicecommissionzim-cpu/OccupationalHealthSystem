<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CaseWorkflowController extends Controller
{
    /**
     * Display the case workflow diagram page.
     */
    public function index()
    {
        return view('system.case_workflow');
    }
}
