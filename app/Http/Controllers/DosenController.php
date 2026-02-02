<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = [
            [
                'nama' => 'Andi Pratama',
                'nidn' => '123456789'
            ],
            [
                'nama' => 'Siti Ayu',
                'nidn' => '987654321'
            ],
            [
                'nama' => 'Bambang Prasetyo',
                'nidn' => '456789123'
            ]
        ];

        return view('dosen.index', compact('dosens'));
    }
}
