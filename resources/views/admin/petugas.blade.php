@extends('dashboard.index')
@section('content')
  <div class="p-6">
    <h2 class="text-xl font-bold mb-4">Dashboard Petugas</h2>
    <table class="w-full table-auto border">
      <thead>
        <tr class="bg-gray-100 text-center">
          <th class="px-4 py-2">No</th>
          <th class="px-4 py-2">Nomor</th>
          <th class="px-4 py-2">Pemohon</th>
          <th class="px-4 py-2">Layanan</th>
          <th class="px-4 py-2">Loket</th>
          <th class="px-4 py-2">Status</th>
          <th class="px-4 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($antrian as $a)
        <tr class="text-center border-b">
          <td class="py-2">{{ $loop->iteration }}</td>
          <td class="font-bold text-lg">{{ $a->nomor_antrian }}</td>
          <td>{{ $a->nama_pemohon }}</td>
          <td>{{ $a->layanan->nama_layanan ?? '-' }}</td>
          <td>{{ $a->loket->nama_loket ?? '-' }}</td>
          <td>{{ $a->status }}</td>
          <td class="space-x-2">
            @if($a->status === 'menunggu')
            <form action="{{ route('antrian.panggil', $a->antrian_id) }}" method="POST" class="inline">@csrf
              <button class="bg-green-600 text-white px-3 py-1 rounded">Panggil</button>
            </form>
            @elseif($a->status === 'dipanggil')
            <form action="{{ route('antrian.selesai', $a->antrian_id) }}" method="POST" class="inline">@csrf
              <button class="bg-blue-600 text-white px-3 py-1 rounded">Selesai</button>
            </form>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection