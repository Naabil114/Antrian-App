<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomor Antrian Anda - Sistem Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @media print {
            body {
                background: white;
                display: flex;
                justify-content: center;
                align-items: center;
                height: auto;
                margin: 0;
            }
            .no-print {
                display: none;
            }
            .card {
                box-shadow: none;
                border: 1px solid #000;
                background: white;
                width: 100%;
                max-width: 400px;
                margin: 0;
                padding: 20px;
            }
            .queue-number {
                font-size: 4rem;
                line-height: 1;
            }
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md mx-4">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-6 shadow-md animate-fade-in no-print" role="alert">
                <div class="flex items-center justify-between">
                    <div>
                        <strong class="font-bold">Sukses!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                    <button class="text-green-600 hover:text-green-800 focus:outline-none" onclick="this.parentElement.parentElement.style.display='none'">
                        <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.697l-2.651 2.652a1.2 1.2 0 1 1-1.697-1.697L8.303 10 5.651 7.348a1.2 1.2 0 1 1 1.697-1.697L10 8.303l2.651-2.652a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 shadow-md animate-fade-in no-print" role="alert">
                <div class="flex items-center justify-between">
                    <div>
                        <strong class="font-bold">Terjadi Kesalahan!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                    <button class="text-red-600 hover:text-red-800 focus:outline-none" onclick="this.parentElement.parentElement.style.display='none'">
                        <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.697l-2.651 2.652a1.2 1.2 0 1 1-1.697-1.697L8.303 10 5.651 7.348a1.2 1.2 0 1 1 1.697-1.697L10 8.303l2.651-2.652a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Queue Number Card -->
        <div class="relative card bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg text-center animate-fade-in">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">Nomor Antrian Anda</h1>
            <div class="text-6xl sm:text-7xl font-bold text-blue-600 queue-number mb-4">{{ $antrian->nomor_antrian }}</div>
            <div class="text-lg sm:text-xl text-gray-700 mb-6">
                Silakan menunggu dipanggil ke <span class="font-semibold">Loket {{ $antrian->loket->nama_loket ?? $antrian->loket_id }}</span>
            </div>
            <button onclick="window.print()" class="inline-flex items-center bg-green-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-green-600 transition duration-300 transform hover:-translate-y-1 focus:ring-2 focus:ring-green-400 w-full sm:w-auto justify-center no-print">
                <i class="fas fa-print mr-2"></i> Cetak Nomor
            </button>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-ticket-alt text-blue-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
    </div>
</body>
</html>