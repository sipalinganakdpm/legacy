<?php

namespace App\Http\Controllers;

use App\Models\Device;

class UserController extends Controller
{
    public function dashboard()
    {
        $devices = Device::where('user_id', auth()->id())->get();

        $total = $devices->count();

        $online = $devices->where('status', 'online')->count();

        $offline = $devices->where('status', 'offline')->count();

        return view('user.dashboard', compact(
            'devices',
            'total',
            'online',
            'offline'
        ));
    }
}