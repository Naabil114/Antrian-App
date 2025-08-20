@extends('admin.index')
@section('content')
 <!-- Laporan Page -->
        <div id="laporan" class="page hidden">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Laporan</h2>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                        <input type="date" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                </div>
                
                <button class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 mb-6">
                    Generate Laporan
                </button>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-4 bg-blue-50 rounded">
                        <h4 class="text-lg font-bold text-blue-600">Total Pengunjung</h4>
                        <p class="text-3xl font-bold text-blue-800">1,234</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded">
                        <h4 class="text-lg font-bold text-green-600">Rata-rata Waktu Tunggu</h4>
                        <p class="text-3xl font-bold text-green-800">12 menit</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded">
                        <h4 class="text-lg font-bold text-purple-600">Tingkat Kepuasan</h4>
                        <p class="text-3xl font-bold text-purple-800">85%</p>
                    </div>
                </div>
            </div>
        </div>
@endsection