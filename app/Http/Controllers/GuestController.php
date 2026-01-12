<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    // Dummy Data (Simulasi Database)
    private $rooms = [
        [
            'name' => 'Royal Maroon Suite',
            'price' => 'Rp 2.500.000',
            'img' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            'desc' => 'Kamar terbaik dengan pemandangan kota dan interior marun mewah.'
        ],
        [
            'name' => 'Midnight Deluxe',
            'price' => 'Rp 1.800.000',
            'img' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
            'desc' => 'Desain full black untuk ketenangan maksimal.'
        ],
        [
            'name' => 'Executive Twin',
            'price' => 'Rp 1.200.000',
            'img' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80',
            'desc' => 'Kenyamanan standar bintang lima untuk perjalanan bisnis.'
        ]
    ];

    public function index() {
        return view('guest.home');
    }

    public function rooms() {
        return view('guest.rooms', ['rooms' => $this->rooms]);
    }

    public function history() {
        $history = [
            ['id' => 'INV-001', 'date' => '10 Jan 2026', 'room' => 'Midnight Deluxe', 'status' => 'Lunas', 'total' => 'Rp 1.800.000'],
            ['id' => 'INV-002', 'date' => '02 Dec 2025', 'room' => 'Executive Twin', 'status' => 'Selesai', 'total' => 'Rp 1.200.000']
        ];
        return view('guest.history', ['history' => $history]);
    }
}