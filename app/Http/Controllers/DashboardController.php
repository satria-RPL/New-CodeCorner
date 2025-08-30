<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $json = file_get_contents(storage_path('app/dummy.json'));
        $data = json_decode($json, true); // <- pakai true biar jadi array

        return view('dashboard.index', compact('data'));
    }
}
