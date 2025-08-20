<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Antrian - Sistem Antrian</title>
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
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md mx-4">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-6 shadow-md animate-fade-in" role="alert">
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
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 shadow-md animate-fade-in" role="alert">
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
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 shadow-md animate-fade-in" role="alert">
                <div class="flex items-center justify-between">
                    <div>
                        <strong class="font-bold">Terjadi Kesalahan Validasi!</strong>
                        <ul class="mt-3 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="text-red-600 hover:text-red-800 focus:outline-none" onclick="this.parentElement.parentElement.style.display='none'">
                        <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.697l-2.651 2.652a1.2 1.2 0 1 1-1.697-1.697L8.303 10 5.651 7.348a1.2 1.2 0 1 1 1.697-1.697L10 8.303l2.651-2.652a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Form Ambil Antrian -->
        <div class="relative bg-gradient-to-br from-white to-gray-50 p-8 rounded-xl shadow-lg text-center animate-fade-in">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Ambil Nomor Antrian</h1>
            <form action="{{ route('antrian.ambil') }}" method="POST">
                @csrf
                <div class="mb-4 text-left">
                    <label for="loket_id" class="block text-gray-700 text-sm font-bold mb-2">
                        <i class="fas fa-ticket-alt mr-2"></i> Pilih Loket:
                    </label>
                    <select name="loket_id" id="loket_id" required 
                            class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('loket_id') border-red-500 @enderror">
                        @foreach($lokets as $loket)
                            <option value="{{ $loket->loket_id }}" {{ old('loket_id') == $loket->loket_id ? 'selected' : '' }}>
                                {{ $loket->kode_loket }} - {{ $loket->nama_loket }}
                            </option>
                        @endforeach
                    </select>
                    @error('loket_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4 text-left">
                    <label for="layanan_id" class="block text-gray-700 text-sm font-bold mb-2">
                        <i class="fas fa-concierge-bell mr-2"></i> Pilih Layanan:
                    </label>
                    <select name="layanan_id" id="layanan_id" required 
                            class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('layanan_id') border-red-500 @enderror">
                        @foreach($layanans as $layanan)
                            <option value="{{ $layanan->layanan_id }}" {{ old('layanan_id') == $layanan->layanan_id ? 'selected' : '' }}>
                                {{ $layanan->nama_layanan }}
                            </option>
                        @endforeach
                    </select>
                    @error('layanan_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6 text-left">
                    <label for="nama_pemohon" class="block text-gray-700 text-sm font-bold mb-2">
                        <i class="fas fa-user mr-2"></i> Nama Pemohon:
                    </label>
                    <input type="text" name="nama_pemohon" id="nama_pemohon" placeholder="Masukkan Nama Pemohon" 
                           value="{{ old('nama_pemohon') }}" required 
                           class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nama_pemohon') border-red-500 @enderror">
                    @error('nama_pemohon')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="inline-flex items-center bg-blue-600 text-white px-6 py-2 rounded-lg shadow-md hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1 focus:ring-2 focus:ring-blue-400 w-full justify-center">
                    <i class="fas fa-ticket-alt mr-2"></i> Ambil Nomor
                </button>
            </form>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-ticket-alt text-blue-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
    </div>
</body>
</html>