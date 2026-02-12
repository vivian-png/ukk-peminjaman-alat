@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6" style="color: #374151;">Data Peminjaman</h1>

<a href="{{ route('loans.create') }}" class="inline-block mb-4 px-4 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
    + Pinjam Alat
</a>

<div class="overflow-x-auto rounded shadow" style="background-color: #FFF7E6;">
<table class="w-full border">
    <thead style="background-color: #DCEBFA;">
        <tr>
            <th class="px-4 py-2" style="color: #374151;">Nama</th>
            <th class="px-4 py-2" style="color: #374151;">Alat</th>
            <th class="px-4 py-2" style="color: #374151;">Jumlah</th>
            <th class="px-4 py-2" style="color: #374151;">Tanggal</th>
            <th class="px-4 py-2" style="color: #374151;">Status</th>
            <th class="px-4 py-2" style="color: #374151;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($loans as $loan)
        <tr class="border-b text-center">
            <td class="px-4 py-2">{{ $loan->nama_peminjam }}</td>
            <td class="px-4 py-2">{{ $loan->tool->nama_alat }}</td>
            <td class="px-4 py-2">{{ $loan->jumlah }}</td>
            <td class="px-4 py-2">{{ $loan->tanggal_pinjam }}</td>
            <td class="px-4 py-2">
                @if($loan->tanggal_kembali)
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded font-semibold">Sudah dikembalikan</span>
                @else
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded font-semibold">Dipinjam</span>
                @endif
            </td>
            <td class="px-4 py-2">
                <div class="flex flex-col items-center gap-2">
                    @if(!$loan->tanggal_kembali)
                    <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->nama_peminjam }}')" class="w-36 text-center px-3 py-1 h-9 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
                        Kembalikan
                    </button>
                    @endif

                    <button onclick="openDeleteModal({{ $loan->id }}, '{{ $loan->nama_peminjam }}')" class="w-36 text-center px-3 py-1 h-9 rounded font-semibold" style="background-color: #e74c3c; color: white;">
                        Hapus
                    </button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<!-- Modal Delete -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="rounded-lg shadow-2xl p-6 max-w-sm mx-4" style="background-color: #DCEBFA; border: 4px solid #CDEDEA;">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold" style="color: #374151;">Konfirmasi Hapus</h2>
            <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
        </div>
        <p class="mb-6" style="color: #374151;">Yakin ingin menghapus peminjaman oleh <strong id="loanDeleteName"></strong>?</p>
        <div class="flex gap-3">
            <form id="deleteForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full py-2 rounded font-semibold transition" style="background-color: #e74c3c; color: white;">
                    Hapus
                </button>
            </form>
            <button onclick="closeDeleteModal()" class="flex-1 py-2 rounded font-semibold transition" style="background-color: #CDEDEA; color: #374151;">
                Batal
            </button>
        </div>
    </div>
</div>

<!-- Modal Return -->
<div id="returnModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 50;">
    <div style="border-radius: 0.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); padding: 1.5rem; max-width: 28rem; margin-left: 1rem; margin-right: 1rem; background-color: #DCEBFA; border: 4px solid #CDEDEA;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="font-size: 1.25rem; font-weight: bold; color: #374151;">Konfirmasi Pengembalian</h2>
            <button onclick="closeReturnModal()" style="color: #9CA3AF; cursor: pointer; font-size: 1.5rem;">×</button>
        </div>
        <p style="margin-bottom: 1.5rem; color: #374151;">Kembalikan alat yang dipinjam oleh <strong id="loanName"></strong>?</p>
        <div style="display: flex; gap: 0.75rem;">
            <form id="returnForm" method="POST" style="flex: 1;">
                @csrf
                <button type="submit" style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #CDEDEA; color: #374151; cursor: pointer;">
                    Kembalikan
                </button>
            </form>
            <button onclick="closeReturnModal()" style="flex: 1; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #CDEDEA; color: #374151; cursor: pointer;">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    function openReturnModal(id, name) {
        document.getElementById('loanName').textContent = name;
        document.getElementById('returnForm').action = `/loans/${id}/return`;
        document.getElementById('returnModal').style.display = 'flex';
    }

    function closeReturnModal() {
        document.getElementById('returnModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('returnModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReturnModal();
        }
    });

    function openDeleteModal(id, name) {
        document.getElementById('loanDeleteName').textContent = name;
        document.getElementById('deleteForm').action = `/loans/${id}`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close delete modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>

@endsection
