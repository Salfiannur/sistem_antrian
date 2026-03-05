@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-4">Dashboard Antrian</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('wa_link'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                         <p>Link WhatsApp: <a href="{{ session('wa_link') }}" target="_blank" class="underline">Klik untuk kirim ke customer</a></p>
                    </div>
                @endif

                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-100 p-4 rounded">
                        <p class="text-sm">Sedang Dilayani</p>
                        <p class="text-2xl font-bold">{{ $current->nomor_antrian ?? '-' }}</p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded">
                        <p class="text-sm">Menunggu</p>
                        <p class="text-2xl font-bold">{{ $waiting }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded">
                        <p class="text-sm">Total Antrian</p>
                        <p class="text-2xl font-bold">{{ $antrians->count() }}</p>
                    </div>
                </div>

                <!-- Tombol aksi -->
                <div class="mb-6 p-4 bg-gray-50 rounded">
    <h3 class="text-lg font-semibold mb-2">Tambah Antrian Baru</h3>
    <form method="POST" action="{{ route('antrian.add') }}" class="flex items-end gap-4 flex-wrap">
        @csrf
        <div class="flex-1 min-w-[200px]">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp Customer</label>
            <input type="text" name="phone" id="phone" placeholder="628123456789" class="w-full px-3 py-2 border rounded-md" required>
        </div>
        <div class="w-32">
            <label for="estimasi" class="block text-sm font-medium text-gray-700 mb-1">Estimasi (menit)</label>
            <input type="number" name="estimasi" id="estimasi" value="5" min="1" max="999" class="w-full px-3 py-2 border rounded-md" required>
        </div>
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Tambah Antrian
        </button>
    </form>
</div>

<!-- Tombol aksi lainnya (Next, Done, Reset) -->
<div class="flex flex-wrap gap-4 mb-6">
    <form method="POST" action="{{ route('antrian.next') }}">
        @csrf
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Panggil Selanjutnya
        </button>
    </form>
    <form method="POST" action="{{ route('antrian.done') }}">
        @csrf
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            Orderan Done
        </button>
    </form>
    <form method="POST" action="{{ route('antrian.reset') }}" onsubmit="return confirm('Reset semua antrian?')">
        @csrf
        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
            Reset
        </button>
    </form>
</div>

                <!-- Tabel daftar antrian -->
                <h3 class="text-lg font-semibold mb-2">Daftar Antrian</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
    <thead>
        <tr>
            <th class="py-2 px-4 border-b">Nomor</th>
            <th class="py-2 px-4 border-b">Status</th>
            <th class="py-2 px-4 border-b">Estimasi (menit)</th>
            <th class="py-2 px-4 border-b">Waktu Mulai</th>
            <th class="py-2 px-4 border-b">Aksi</th> {{-- Kolom baru --}}
        </tr>
    </thead>
    <tbody>
        @foreach($antrians as $antrian)
        <tr>
            <td class="py-2 px-4 border-b">{{ $antrian->nomor_antrian }}</td>
            <td class="py-2 px-4 border-b">
                @if($antrian->status == 'waiting')
                    <span class="text-yellow-600">Menunggu</span>
                @elseif($antrian->status == 'serving')
                    <span class="text-green-600">Sedang Dilayani</span>
                @else
                    <span class="text-gray-600">Selesai</span>
                @endif
            </td>
            <td class="py-2 px-4 border-b">
                {{-- Tampilkan estimasi saat ini --}}
                {{ $antrian->estimasi }}
            </td>
            <td class="py-2 px-4 border-b">
                {{ $antrian->waktu_mulai ? \Carbon\Carbon::parse($antrian->waktu_mulai)->format('H:i') : '-' }}
            </td>
            <td class="py-2 px-4 border-b">
                {{-- Form edit estimasi --}}
                <form method="POST" action="{{ route('antrian.updateEstimasi', $antrian) }}" class="flex items-center space-x-2">
                    @csrf
                    @method('PATCH')
                    <input type="number" name="estimasi" value="{{ $antrian->estimasi }}" min="1" max="999" class="w-16 px-2 py-1 border rounded text-sm">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded">
                        Update
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection