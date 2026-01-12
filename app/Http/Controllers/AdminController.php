<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login() {
        return view('admin.login');
    }

    public function dashboard() {
        // Simulasi data pesanan masuk
        $orders = [
            ['guest' => 'Budi Santoso', 'room' => 'Royal Maroon', 'checkin' => '12 Jan 2026', 'status' => 'Confirmed'],
            ['guest' => 'Siti Aminah', 'room' => 'Midnight Deluxe', 'checkin' => '13 Jan 2026', 'status' => 'Pending'],
            ['guest' => 'Joko Anwar', 'room' => 'Executive Twin', 'checkin' => '14 Jan 2026', 'status' => 'Cancelled'],
        ];
        return view('admin.dashboard', ['orders' => $orders]);
    }
}