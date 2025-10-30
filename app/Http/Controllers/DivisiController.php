<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function bidang1()
    {
        return view('bidang1'); // akan memanggil resources/views/bidang1.blade.php
    }
}
