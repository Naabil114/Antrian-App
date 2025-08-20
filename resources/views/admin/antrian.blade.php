@extends('admin.index')

@section('content')
<!-- Dashboard Petugas Page -->
<div id="dashboard-petugas" class="page space-y-8 animate-fade-in">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-3xl font-bold text-gray-900">Dashboard Petugas</h2>
        <!-- Tombol Reset Antrian -->
        <form action="{{ route('antrian.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN! Anda akan menghapus SEMUA data antrian. Tindakan ini tidak bisa dibatalkan. Lanjutkan?');">
            @csrf
            <button type="submit" class="inline-flex items-center bg-red-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-red-700 transition duration-300 focus:ring-2 focus:ring-red-400 transform hover:-translate-y-1">
                <i class="fas fa-trash-alt mr-2"></i> Reset Semua Antrian
            </button>
        </form>
    </div>

    <!-- Pesan Sukses/Error -->
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg relative mb-6 shadow-md animate-fade-in" role="alert">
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
        <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg relative mb-6 shadow-md animate-fade-in" role="alert">
            <div class="flex items-center justify-between">
                <div>
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
                <button class="text-red-600 hover:text-red-800 focus:outline-none" onclick="this.parentElement.parentElement.style.display='none'">
                    <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.697l-2.651 2.652a1.2 1.2 0 1 1-1.697-1.697L8.303 10 5.651 7.348a1.2 1.2 0 1 1 1.697-1.697L10 8.303l2.651-2.652a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Current Queue Table -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Antrian Saat Ini</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left table-auto">
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">
                        <th class="py-4 px-4 font-semibold text-gray-600">No</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Nomor</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Pemohon</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Layanan</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Loket</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Status</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($antrian as $a)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">
                            <td class="py-4 px-4 text-gray-700">{{ $loop->iteration }}</td>
                            <td class="py-4 px-4 font-bold text-gray-800">{{ $a->nomor_antrian }}</td>
                            <td class="py-4 px-4 text-gray-700">{{ $a->nama_pemohon }}</td>
                            <td class="py-4 px-4 text-gray-700">{{ $a->layanan->nama_layanan ?? '-' }}</td>
                            <td class="py-4 px-4 text-gray-700">{{ $a->loket->nama_loket ?? '-' }}</td>
                            <td class="py-4 px-4">
                                @php
                                    $statusClass = match($a->status) {
                                        'menunggu' => 'bg-yellow-100 text-yellow-800',
                                        'dipanggil' => 'bg-blue-100 text-blue-800',
                                        'selesai' => 'bg-green-100 text-green-800',
                                        default => 'bg-gray-100 text-gray-800'
                                    };
                                    $statusIcon = match($a->status) {
                                        'menunggu' => 'fas fa-hourglass-start',
                                        'dipanggil' => 'fas fa-phone',
                                        'selesai' => 'fas fa-check-circle',
                                        default => 'fas fa-circle'
                                    };
                                @endphp
                                <span class="inline-flex items-center {{ $statusClass }} px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="{{ $statusIcon }} mr-2"></i> {{ ucfirst($a->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 flex items-center space-x-2">
                                @if($a->status === 'menunggu')
                                    <form action="{{ route('antrian.panggil', $a->antrian_id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600 transition duration-300 shadow-sm hover:shadow-md">
                                            <i class="fas fa-phone mr-2"></i> Panggil
                                        </button>
                                    </form>
                                @elseif($a->status === 'dipanggil')
                                    <form action="{{ route('antrian.selesai', $a->antrian_id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600 transition duration-300 shadow-sm hover:shadow-md">
                                            <i class="fas fa-check mr-2"></i> Selesai
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    @if($antrian->isEmpty())
                        <tr>
                            <td colspan="7" class="py-4 px-4 text-center text-gray-500 font-medium">Tidak ada antrian yang tersedia.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out;
    }
</style>
@endsection