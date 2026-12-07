<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApexChartController extends Controller
{
    public function index()
    {
        return view('admin.apex-chart');
    }
}

