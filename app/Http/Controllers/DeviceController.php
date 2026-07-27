<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.devices.index', compact('devices'));
    }

    public function create()
    {
        return view('user.devices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_name' => 'required|max:100',
        ]);

        Device::create([
            'user_id' => auth()->id(),
            'device_name' => $request->device_name,
            'phone_number' => null,
            'device_id' => uniqid('DEV-'),
            'status' => 'offline',
            'session' => null,
        ]);

        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil ditambahkan.');
    }

    public function destroy(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403);
        }

        $device->delete();

        return back()->with('success', 'Device berhasil dihapus.');
    }

    public function scan(Request $request)
{
    $request->validate([
        'device_name' => 'required|max:100',
    ]);

    $device = Device::create([
        'user_id' => auth()->id(),
        'device_name' => $request->device_name,
        'phone_number' => null,
        'device_id' => uniqid('DEV-'),
        'status' => 'offline',
        'session' => null,
    ]);

    return redirect()
        ->route('user.dashboard')
        ->with('success', 'Device berhasil dibuat. Integrasi QR akan ditambahkan pada langkah berikutnya.');
    }

    public function scanQR()
{
    return view('user.devices.scan-qr');
}

public function qrStatus()
{
    try {

        $response = Http::timeout(5)->get('http://localhost:3000/qr');

        return response()->json($response->json());

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'connected' => false,
            'message' => 'Gateway WhatsApp tidak dapat dihubungi.'
        ], 500);

    }
}
}