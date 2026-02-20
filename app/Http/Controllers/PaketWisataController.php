<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaketWisataController extends Controller
{
    public function index()
    {
        return view('paket-wisata'); // pastikan ada file resources/views/paket-wisata.blade.php
    }
}
