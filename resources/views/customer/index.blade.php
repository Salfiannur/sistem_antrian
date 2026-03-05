<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer - Sistem Antrian</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg text-center max-w-md w-full">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="bg-blue-700 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <h1 class="text-4xl font-bold mb-4">Sistem Antrian</h1>
            @if($current)
                <p class="text-2xl mb-2">Sekarang antrian nomor:</p>
                <p class="text-6xl font-bold text-blue-600 mb-4">{{ $current->nomor_antrian }}</p>
                <p class="text-xl">Estimasi waktu tunggu untuk antrian berikutnya:<span id="countdown" class="font-semibold">{{ $estimasi }}:00</span> menit</p>
                <p class="text-sm text-gray-500 mt-4">Jumlah antrian menunggu: {{ $waitingCount }}</p>
                
            @else
                <p class="text-2xl">Tidak ada antrian saat ini</p>
            @endif
            <div class="mt-6 text-center">
                    <a href="{{ route('customer.cek.form') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Cek Status Antrian Anda</a>
            </div>
        </div>
    </div>

    @if($estimasi > 0)
<script>
    (function() {
        let estimasiMenit = {{ $estimasi }};
        let totalDetik = estimasiMenit * 60;
        let countdownElement = document.getElementById('countdown');

        if (!countdownElement) {
            console.error('Elemen countdown tidak ditemukan!');
            return;
        }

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
    })();
</script>
@endif
</body>
</html>