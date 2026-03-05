<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    // Tampilkan dashboard admin
    public function index()
    {
        $antrians = Antrian::orderBy('created_at')->get();
        $current = Antrian::where('status', 'serving')->first();
        $waiting = Antrian::where('status', 'waiting')->count();
        return view('dashboard', compact('antrians', 'current', 'waiting'));
    }

    // Panggil antrian berikutnya
    public function next()
    {
        // Selesaikan antrian yang sedang dilayani (jika ada)
        $current = Antrian::where('status', 'serving')->first();
        if ($current) {
            $current->status = 'done';
            $current->save();
        }

        // Ambil antrian waiting pertama
        $next = Antrian::where('status', 'waiting')->orderBy('created_at')->first();
        if ($next) {
            $next->status = 'serving';
            $next->waktu_mulai = now();
            $next->save();
        }

        return redirect()->route('dashboard')->with('success', 'Antrian dipanggil.');
    }
    // Reset semua antrian (hati-hati!)
    public function reset()
    {
        Antrian::truncate();
        return redirect()->route('dashboard')->with('success', 'Semua antrian direset.');
    }
    public function updateEstimasi(Request $request, Antrian $antrian)
{
    $request->validate([
        'estimasi' => 'required|integer|min:1|max:999'
    ]);

    $antrian->estimasi = $request->estimasi;
    $antrian->save();

    return redirect()->route('dashboard')->with('success', 'Estimasi berhasil diperbarui.');
}
public function add(Request $request)
{
    $request->validate([
        'phone' => 'required|string',
        'estimasi' => 'required|integer|min:1|max:999'
    ]);

    $nomor = Antrian::generateNomor();
    $antrian = Antrian::create([
        'nomor_antrian' => $nomor,
        'phone' => $request->phone,
        'status' => 'waiting',
        'estimasi' => $request->estimasi,
    ]);

    // Jika tidak ada antrian yang sedang dilayani, langsung set antrian baru menjadi serving
    $current = Antrian::where('status', 'serving')->first();
    if (!$current) {
        $antrian->status = 'serving';
        $antrian->waktu_mulai = now();
        $antrian->save();
    }

    // Buat link WhatsApp
    $phone = $antrian->phone;
    $nomor = $antrian->nomor_antrian;
    $estimasi = $antrian->estimasi;
    $link = route('customer.antrian.show', $antrian->id);
    $message = "Halo Sayang, pesanan Anda dengan nomor antrian *$nomor* akan siap dalam estimasi *$estimasi menit*. Cek status di: $link";
    $waUrl = "https://wa.me/$phone?text=" . urlencode($message);

    session()->flash('wa_link', $waUrl);

    return redirect()->route('dashboard')->with('success', 'Antrian ditambahkan.');
}

    public function done()
    {
        $current = Antrian::where('status', 'serving')->first();
        if ($current) {
            $current->status = 'done';
            $current->save();
        }
        return redirect()->route('dashboard')->with('success', 'Antrian selesai.');
    }

    private function sendWhatsApp($antrian)
    {
        $phone = $antrian->phone;
        $nomor = $antrian->nomor_antrian;
        $estimasi = $antrian->estimasi;
        $link = route('customer.antrian.show', $antrian->id);
        $message = "Halo sayang, pesanan Anda dengan nomor antrian *$nomor* akan siap dalam estimasi *$estimasi menit*. Cek status di: $link";
        $url = "https://wa.me/$phone?text=" . urlencode($message);
        session()->flash('wa_link', $url);
    }
}