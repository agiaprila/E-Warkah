@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="flex items-center gap-2 text-sm">
    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-gray-500 dark:text-white/40">Dashboard</span>
</li>
@endsection

@section('content')

<div class="mb-6">
    <h1 class="font-playfair font-bold text-navy dark:text-white text-2xl">Data Dashboard</h1>
    <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Ringkasan data peminjaman Buku Tanah & Warkah</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white dark:bg-navy/60 rounded-xl p-5 border border-black/5 dark:border-gold/10 hover:shadow-md transition-shadow">
        <p class="text-xs font-medium text-gray-500 dark:text-white/40 uppercase tracking-wider mb-1">Total Dokumen</p>
        <p class="text-3xl font-playfair font-bold text-navy dark:text-white">{{ $totalDokumen }}</p>
        <p class="text-xs text-gray-400 dark:text-white/25 mt-1">Buku tanah terdaftar</p>
        <div class="mt-3 w-8 h-0.5 rounded" style="background:linear-gradient(90deg,#c9a84c,#e8c97a);"></div>
    </div>

    <div class="bg-white dark:bg-navy/60 rounded-xl p-5 border border-black/5 dark:border-gold/10 hover:shadow-md transition-shadow">
        <p class="text-xs font-medium text-gray-500 dark:text-white/40 uppercase tracking-wider mb-1">Sedang Dipinjam</p>
        <p class="text-3xl font-playfair font-bold text-navy dark:text-white">{{ $sedangDipinjam }}</p>
        <p class="text-xs text-gray-400 dark:text-white/25 mt-1">Belum dikembalikan</p>
        <div class="mt-3 w-8 h-0.5 rounded bg-yellow-400"></div>
    </div>

    <div class="bg-white dark:bg-navy/60 rounded-xl p-5 border border-black/5 dark:border-gold/10 hover:shadow-md transition-shadow">
        <p class="text-xs font-medium text-gray-500 dark:text-white/40 uppercase tracking-wider mb-1">Sudah Kembali</p>
        <p class="text-3xl font-playfair font-bold text-navy dark:text-white">{{ $sudahKembali }}</p>
        <p class="text-xs text-gray-400 dark:text-white/25 mt-1">Peminjaman selesai</p>
        <div class="mt-3 w-8 h-0.5 rounded bg-green-400"></div>
    </div>

    <div class="bg-white dark:bg-navy/60 rounded-xl p-5 border border-black/5 dark:border-gold/10 hover:shadow-md transition-shadow">
        <p class="text-xs font-medium text-gray-500 dark:text-white/40 uppercase tracking-wider mb-1">Total Peminjaman</p>
        <p class="text-3xl font-playfair font-bold text-navy dark:text-white">{{ $totalPeminjaman }}</p>
        <p class="text-xs text-gray-400 dark:text-white/25 mt-1">Semua transaksi</p>
        <div class="mt-3 w-8 h-0.5 rounded bg-purple-400"></div>
    </div>

</div>

{{-- Tabel Gabungan --}}
<div class="bg-white dark:bg-navy/60 rounded-xl border border-black/5 dark:border-gold/10 overflow-hidden">

    <div class="flex items-center justify-between px-6 py-4 border-b border-black/5 dark:border-gold/10">
        <h2 class="font-playfair font-semibold text-navy dark:text-white text-base">Data Peminjaman</h2>
        <div class="relative hidden sm:block">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" id="searchInput" placeholder="Cari data..."
                   class="pl-8 pr-3 py-2 text-xs rounded-lg border border-gray-200
                          dark:border-gold/15 dark:bg-white/5 dark:text-white dark:placeholder-white/30
                          focus:outline-none focus:border-gold/40 transition-colors w-44">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="dashTable">
            <thead>
                <tr class="border-b border-black/5 dark:border-gold/10"
                    style="background:rgba(201,168,76,0.05);">
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider w-12">No</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Jenis</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Unit Pinjaman</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Nama Peminjam</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Kecamatan</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Desa</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Tgl Pinjam</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/4 dark:divide-white/5">
                @forelse($peminjaman as $index => $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/3 transition-colors table-row">
                    <td class="px-6 py-3.5 text-xs text-gray-400 dark:text-white/30">{{ $index + 1 }}</td>
                    <td class="px-6 py-3.5">
                        @if($item->jenis === 'Warkah')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                  style="background:rgba(201,168,76,0.1);color:#c9a84c;border:1px solid rgba(201,168,76,0.2);">
                                Warkah
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                  style="background:rgba(99,102,241,0.1);color:#6366f1;border:1px solid rgba(99,102,241,0.2);">
                                Buku Tanah
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-sm font-medium text-gray-800 dark:text-white/80">{{ $item->unit_pinjaman }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-700 dark:text-white/70">{{ $item->nama_peminjam }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->kecamatan }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->desa }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">
                        {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-3.5">
                        @if($item->status === 'dipinjam')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium"
                                  style="background:rgba(234,179,8,0.1);color:#ca8a04;border:1px solid rgba(234,179,8,0.2);">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>Dipinjam
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium"
                                  style="background:rgba(34,197,94,0.1);color:#16a34a;border:1px solid rgba(34,197,94,0.2);">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Kembali
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                                 style="background:rgba(201,168,76,0.08);">
                                <svg class="w-7 h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="font-medium text-gray-500 dark:text-white/40 text-sm">Belum ada data peminjaman</p>
                            <p class="text-xs text-gray-400 dark:text-white/25">Data akan muncul setelah input di menu Warkah atau Buku Tanah</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between px-6 py-3 border-t border-black/5 dark:border-gold/10">
        <p class="text-xs text-gray-400 dark:text-white/30">Menampilkan {{ $peminjaman->count() }} data</p>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchInput')?.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#dashTable tbody tr.table-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush