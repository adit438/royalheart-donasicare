<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function ecommerceProducts()
    {
        return view('admin.ecommerce-products');
    }

    public function ecommerceOrderDetails()
    {
        return view('admin.ecommerce-order-details');
    }

    public function pricingTable()
    {
        return view('admin.pricing-table');
    }

    public function tableBasic()
    {
        return view('admin.table-basic-table');
    }

    public function tableDatatable()
    {
        return view('admin.table-datatable');
    }

    public function timeline()
    {
        return view('admin.timeline');
    }

    public function userProfile()
    {
        return view('admin.user-profil');
    }

    public function widgetData()
    {
        return view('admin.widget-data');
    }

    public function widgetStatic()
    {
        return view('admin.widget-static');
    }

    public function starterPage()
    {
        return view('admin.pages-starter-page');
    }

    public function error403()
    {
        return view('admin.pages-error-403');
    }

    public function error404()
    {
        return view('admin.pages-error-404');
    }

    public function error500()
    {
        return view('admin.pages-error-500');
    }
}

