<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
{
    $current = Antrian::where('status', 'serving')->first();
    $waitingCount = Antrian::where('status', 'waiting')->count();
    $estimasiTotal = Antrian::where('status', 'waiting')->sum('estimasi');

    $next = null;
    $estimasi = 0;

    if ($current) {
        $estimasi = $estimasiTotal;
    } else {
        $next = Antrian::where('status', 'waiting')->orderBy('created_at')->first();
        if ($next) {
            $estimasi = $next->estimasi;
        }
    }

    return view('customer.index', compact('current', 'waitingCount', 'estimasi', 'next'));
}
    public function cekForm()
    {
        return view('customer.cek');
    }

    public function cekStatus(Request $request)
{
    $request->validate([
        'nomor' => 'required|string'
    ]);

    $antrian = Antrian::where('nomor_antrian', $request->nomor)->first();

    if (!$antrian) {
        return back()->with('error', 'Nomor antrian tidak ditemukan.');
    }

    $current = Antrian::where('status', 'serving')->first();
    $waitingCount = Antrian::where('status', 'waiting')->count();

    if ($antrian->status == 'waiting') {
        $antrianDepan = Antrian::where('status', 'waiting')
                ->where('created_at', '<', $antrian->created_at)
                ->get();
        $posisi = $antrianDepan->count() + 1;
        $estimasi = $antrianDepan->sum('estimasi');
    } elseif ($antrian->status == 'serving') {
        $posisi = 'Sedang dilayani';
        $estimasi = 0;
    } else {
        $posisi = 'Selesai';
        $estimasi = 0;
    }

    return view('customer.hasil', compact('antrian', 'current', 'posisi', 'estimasi', 'waitingCount'));
}
public function show($id)
{
    $antrian = Antrian::findOrFail($id);
    $current = Antrian::where('status', 'serving')->first();
    $waitingCount = Antrian::where('status', 'waiting')->count();

    if ($antrian->status == 'waiting') {
        $antrianDepan = Antrian::where('status', 'waiting')
                        ->where('created_at', '<', $antrian->created_at)
                        ->get();
        $posisi = $antrianDepan->count() + 1;
        $estimasi = $antrianDepan->sum('estimasi');
    } elseif ($antrian->status == 'serving') {
        $posisi = 'Sedang dilayani';
        $estimasi = $antrian->estimasi;
    } else {
        $posisi = 'Selesai';
        $estimasi = 0;
    }

    return view('customer.show', compact('antrian', 'current', 'posisi', 'estimasi', 'waitingCount'));
}
}