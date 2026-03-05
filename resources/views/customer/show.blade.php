<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Antrian</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
            <h1 class="text-3xl font-bold mb-6 text-center">Status Antrian</h1>

            <div class="mb-4 p-4 bg-blue-50 rounded">
                <p class="text-lg"><span class="font-semibold">Nomor Antrian:</span> {{ $antrian->nomor_antrian }}</p>
                <p class="text-lg"><span class="font-semibold">Status:</span> 
                    @if($antrian->status == 'waiting')
                        <span class="text-yellow-600">Menunggu</span>
                    @elseif($antrian->status == 'serving')
                        <span class="text-green-600">Sedang Dilayani</span>
                    @else
                        <span class="text-gray-600">Selesai</span>
                    @endif
                </p>

                @if($antrian->status == 'waiting')
                    <p class="text-lg"><span class="font-semibold">Posisi Antrian:</span> {{ $posisi }} dari {{ $waitingCount }} antrian</p>
                    <p class="text-lg"><span class="font-semibold">Estimasi Waktu:</span> 
                        <span id="countdown" class="font-mono">{{ $estimasi }}:00</span> menit
                    </p>
                @elseif($antrian->status == 'serving')
                    <p class="text-lg"><span class="font-semibold">Sedang Dilayani</span> - Silakan menuju loket.</p>
                    <p class="text-lg"><span class="font-semibold">Estimasi Selesai:</span> 
                        <span id="countdown" class="font-mono">{{ $estimasi }}:00</span> menit
                    </p>
                @else
                    <p class="text-lg"><span class="font-semibold">Antrian telah selesai.</span></p>
                @endif
            </div>

            <div class="text-center">
                <a href="{{ route('customer.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    @if(($antrian->status == 'waiting' || $antrian->status == 'serving') && $estimasi > 0)
    <script>
        let estimasiMenit = {{ $estimasi }};
        let totalDetik = estimasiMenit * 60;
        let countdownElement = document.getElementById('countdown');

        function updateCountdown() {
            if (totalDetik <= 0) {
                countdownElement.innerText = "00:00";
                return;
            }
            let menit = Math.floor(totalDetik / 60);
            let detik = totalDetik % 60;
            countdownElement.innerText = 
                String(menit).padStart(2, '0') + ':' + 
                String(detik).padStart(2, '0');
            totalDetik--;
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
    @endif
</body>
</html>