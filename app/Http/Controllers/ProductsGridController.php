<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsGridController extends Controller
{
    public function index()
    {
        return view('admin.products-grid');
    }
}

