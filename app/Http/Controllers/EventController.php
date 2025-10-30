<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // sementara: kirim data kosong agar tidak error
        $upcoming = [];

        return view('event', compact('upcoming'));
    }
}
