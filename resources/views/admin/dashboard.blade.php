@extends('admin.index')

@section('content')
<!-- Dashboard Page -->
<div id="dashboard" class="page space-y-8 animate-fade-in">
    <h2 class="text-3xl font-bold text-gray-900">Dashboard</h2>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="relative bg-gradient-to-br from-white to-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <h3 class="text-gray-500 text-sm font-medium">Total Antrian Hari Ini</h3>
            <p class="text-4xl font-bold text-blue-600 mt-2">156</p>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-users text-blue-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
        <div class="relative bg-gradient-to-br from-white to-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <h3 class="text-gray-500 text-sm font-medium">Antrian Menunggu</h3>
            <p class="text-4xl font-bold text-yellow-600 mt-2">23</p>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-hourglass-half text-yellow-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
        <div class="relative bg-gradient-to-br from-white to-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <h3 class="text-gray-500 text-sm font-medium">Loket Aktif</h3>
            <p class="text-4xl font-bold text-green-600 mt-2">5</p>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-ticket-alt text-green-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
        <div class="relative bg-gradient-to-br from-white to-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <h3 class="text-gray-500 text-sm font-medium">Selesai Hari Ini</h3>
            <p class="text-4xl font-bold text-gray-600 mt-2">133</p>
            <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                <i class="fas fa-check-circle text-gray-600 text-4xl mt-4 mr-4"></i>
            </div>
        </div>
    </div>

    <!-- Current Queue -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Antrian Saat Ini</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left table-auto">
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">
                        <th class="py-4 px-4 font-semibold text-gray-600">Nomor</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Loket</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Status</th>
                        <th class="py-4 px-4 font-semibold text-gray-600">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">
                        <td class="py-4 px-4 font-bold text-gray-800">A001</td>
                        <td class="py-4 px-4 text-gray-700">Loket 1</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check mr-2"></i>Sedang Dilayani
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-700">10:30</td>
                    </tr>
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">
                        <td class="py-4 px-4 font-bold text-gray-800">A002</td>
                        <td class="py-4 px-4 text-gray-700">-</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-hourglass-start mr-2"></i>Menunggu
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-700">10:35</td>
                    </tr>
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">
                        <td class="py-4 px-4 font-bold text-gray-800">A003</td>
                        <td class="py-4 px-4 text-gray-700">-</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-hourglass-start mr-2"></i>Menunggu
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-700">10:40</td>
                    </tr>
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