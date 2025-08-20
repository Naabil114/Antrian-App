@extends('admin.index')

@section('content')
<!-- Manajemen Loket Page -->
<div id="loket" class="page space-y-8 animate-fade-in">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-3xl font-bold text-gray-900">Manajemen Loket</h2>
        <!-- Tombol Tambah Loket -->
        <button id="openAddLoketModalBtn" class="inline-flex items-center bg-blue-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1 focus:ring-2 focus:ring-blue-400">
            <i class="fas fa-plus mr-2"></i> Tambah Loket
        </button>
    </div>

    <!-- Pesan Sukses -->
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
    <!-- Pesan Error -->
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg relative mb-6 shadow-md animate-fade-in" role="alert">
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
    <!-- Pesan Validasi -->
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg relative mb-6 shadow-md animate-fade-in" role="alert">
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

    <!-- Loket Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($loket as $l)
            <div class="relative bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-md p-6 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">{{ $l->nama_loket }}</h3>
                    <span class="inline-flex items-center {{ $l->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas {{ $l->status == 'aktif' ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
                        {{ ucfirst($l->status) }}
                    </span>
                </div>
                <p class="text-gray-600 mb-4">
                    <span class="font-medium">Melayani:</span>
                    @php
                        $antrianMelayani = $l->antrians->where('status', 'dipanggil')->first();
                    @endphp
                    @if ($antrianMelayani)
                        {{ $antrianMelayani->nomor_antrian }}
                    @else
                        Belum ada antrian yang dipanggil
                    @endif
                </p>
                <div class="space-y-2">
                    <button class="w-full inline-flex items-center justify-center bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition duration-300 shadow-sm hover:shadow-md openEditLoketModalBtn"
                            data-loket-id="{{ $l->loket_id }}"
                            data-kode-loket="{{ $l->kode_loket }}"
                            data-nama-loket="{{ $l->nama_loket }}"
                            data-status="{{ $l->status }}">
                        <i class="fas fa-edit mr-2"></i> Edit Loket
                    </button>
                    <form action="{{ route('loket.destroy', $l->loket_id) }}" method="POST" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus loket {{ $l->nama_loket }}? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-sm hover:shadow-md">
                            <i class="fas fa-trash-alt mr-2"></i> Hapus Loket
                        </button>
                    </form>
                </div>
                <div class="absolute top-0 right-0 h-16 w-16 opacity-10">
                    <i class="fas fa-ticket-alt text-blue-600 text-4xl mt-4 mr-4"></i>
                </div>
            </div>
        @endforeach
        @if ($loket->isEmpty())
            <div class="md:col-span-3 bg-white rounded-xl shadow-lg p-6 text-center text-gray-500 font-medium">
                Belum ada data loket. Silakan tambahkan loket baru.
            </div>
        @endif
    </div>

    <!-- Modal Tambah Loket -->
    <div id="addLoketModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50 hidden animate-fade-in">
        <div class="bg-white rounded-xl shadow-xl p-8 max-w-lg w-full mx-auto relative transform transition-all duration-300 scale-95 modal-open:scale-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Tambah Loket Baru</h3>
            <button id="closeAddLoketModalBtn" class="absolute top-4 right-4 text-gray-600 hover:text-gray-900 focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <form action="{{ route('loket.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="kode_loket" class="block text-gray-700 text-sm font-bold mb-2">Kode Loket:</label>
                    <input type="text" name="kode_loket" id="add_kode_loket" 
                           class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('kode_loket') border-red-500 @enderror" 
                           value="{{ old('kode_loket') }}" required>
                    @error('kode_loket')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="nama_loket" class="block text-gray-700 text-sm font-bold mb-2">Nama Loket:</label>
                    <input type="text" name="nama_loket" id="add_nama_loket" 
                           class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nama_loket') border-red-500 @enderror" 
                           value="{{ old('nama_loket') }}" required>
                    @error('nama_loket')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
                    <select name="status" id="add_status" 
                            class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('status') border-red-500 @enderror" 
                            required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancelAddLoketModalBtn" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400">
                        Batal
                    </button>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                        Simpan Loket
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Loket -->
    <div id="editLoketModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50 hidden animate-fade-in">
        <div class="bg-white rounded-xl shadow-xl p-8 max-w-lg w-full mx-auto relative transform transition-all duration-300 scale-95 modal-open:scale-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Edit Loket</h3>
            <button id="closeEditLoketModalBtn" class="absolute top-4 right-4 text-gray-600 hover:text-gray-900 focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <form id="editLoketForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="edit_kode_loket" class="block text-gray-700 text-sm font-bold mb-2">Kode Loket:</label>
                    <input type="text" name="kode_loket" id="edit_kode_loket" 
                           class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('kode_loket') border-red-500 @enderror" 
                           required>
                    @error('kode_loket')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="edit_nama_loket" class="block text-gray-700 text-sm font-bold mb-2">Nama Loket:</label>
                    <input type="text" name="nama_loket" id="edit_nama_loket" 
                           class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nama_loket') border-red-500 @enderror" 
                           required>
                    @error('nama_loket')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="edit_status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
                    <select name="status" id="edit_status" 
                            class="shadow-sm border rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('status') border-red-500 @enderror" 
                            required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancelEditLoketModalBtn" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                        Update Loket
                    </button>
                </div>
            </form>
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

@push('scripts')
<script>
    // Add Loket Modal Logic
    const addLoketModal = document.getElementById('addLoketModal');
    const openAddLoketModalBtn = document.getElementById('openAddLoketModalBtn');
    const closeAddLoketModalBtn = document.getElementById('closeAddLoketModalBtn');
    const cancelAddLoketModalBtn = document.getElementById('cancelAddLoketModalBtn');

    openAddLoketModalBtn.addEventListener('click', () => {
        addLoketModal.classList.remove('hidden');
        addLoketModal.querySelector('.modal-open').focus();
    });

    closeAddLoketModalBtn.addEventListener('click', () => {
        addLoketModal.classList.add('hidden');
    });

    cancelAddLoketModalBtn.addEventListener('click', () => {
        addLoketModal.classList.add('hidden');
    });

    addLoketModal.addEventListener('click', (event) => {
        if (event.target === addLoketModal) {
            addLoketModal.classList.add('hidden');
        }
    });

    // Otomatis tampilkan modal tambah jika ada error validasi
    @if ($errors->has('kode_loket') || $errors->has('nama_loket') || $errors->has('status'))
        addLoketModal.classList.remove('hidden');
        addLoketModal.querySelector('.modal-open').focus();
    @endif

    // Edit Loket Modal Logic
    const editLoketModal = document.getElementById('editLoketModal');
    const closeEditLoketModalBtn = document.getElementById('closeEditLoketModalBtn');
    const cancelEditLoketModalBtn = document.getElementById('cancelEditLoketModalBtn');
    const editLoketForm = document.getElementById('editLoketForm');
    const openEditLoketModalBtns = document.querySelectorAll('.openEditLoketModalBtn');

    openEditLoketModalBtns.forEach(button => {
        button.addEventListener('click', () => {
            const loketId = button.dataset.loketId;
            const kodeLoket = button.dataset.kodeLoket;
            const namaLoket = button.dataset.namaLoket;
            const statusLoket = button.dataset.status;

            document.getElementById('edit_kode_loket').value = kodeLoket;
            document.getElementById('edit_nama_loket').value = namaLoket;
            document.getElementById('edit_status').value = statusLoket;
            editLoketForm.action = `/admin/loket/${loketId}`;

            editLoketModal.classList.remove('hidden');
            editLoketModal.querySelector('.modal-open').focus();
        });
    });

    closeEditLoketModalBtn.addEventListener('click', () => {
        editLoketModal.classList.add('hidden');
    });

    cancelEditLoketModalBtn.addEventListener('click', () => {
        editLoketModal.classList.add('hidden');
    });

    editLoketModal.addEventListener('click', (event) => {
        if (event.target === editLoketModal) {
            editLoketModal.classList.add('hidden');
        }
    });

    // Close modals on ESC key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            addLoketModal.classList.add('hidden');
            editLoketModal.classList.add('hidden');
        }
    });

    // Otomatis tampilkan modal edit jika ada error validasi
    @if ($errors->any() && session('edited_loket_id'))
        const editedLoketId = "{{ session('edited_loket_id') }}";
        const loketData = @json($loket->keyBy('loket_id'));
        if (loketData[editedLoketId]) {
            document.getElementById('edit_kode_loket').value = loketData[editedLoketId].kode_loket;
            document.getElementById('edit_nama_loket').value = loketData[editedLoketId].nama_loket;
            document.getElementById('edit_status').value = loketData[editedLoketId].status;
            editLoketForm.action = `/admin/loket/${editedLoketId}`;
            editLoketModal.classList.remove('hidden');
            editLoketModal.querySelector('.modal-open').focus();
        }
    @endif
</script>
@endpush
@endsection