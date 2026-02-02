<?php

namespace App\Http\Controllers;

class DosenController extends Controller
{
    public function index()
{
    $data = [
        'nama' => 'Dr. Andi Wijaya',
        'nip' => '0123456789'
    ];

    return view('dosen.index', $data);
}

}
