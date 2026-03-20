@extends('layouts.admin')

@section('title', 'Warkah')

@section('breadcrumb')
    <li class="flex items-center gap-2 text-sm">
        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-white/40">Warkah</span>
    </li>
@endsection

@section('content')

    <div class="mb-6">
        <h1 class="font-playfair font-bold text-navy dark:text-white text-2xl">Warkah</h1>
        <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Kelola data peminjaman warkah</p>
    </div>

    @if(session('success'))
        <div id="successAlert" class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-sm"
            style="background:rgba(94,207,138,0.1);border:1px solid rgba(94,207,138,0.25);color:#16a34a;">

            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>

                {{ session('success') }}
            </div>

            <!-- tombol close -->
            <button onclick="document.getElementById('successAlert').remove()"
                class="text-green-600 hover:text-green-800 text-lg font-bold">
                &times;
            </button>

        </div>
    @endif

    <div class="bg-white dark:bg-navy/60 rounded-xl border border-black/5 dark:border-gold/10 overflow-hidden">

        {{-- Table Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-black/5 dark:border-gold/10">
            <h2 class="font-playfair font-semibold text-navy dark:text-white text-base">Data Warkah</h2>
            <div class="flex items-center gap-2">
                <div class="relative hidden sm:block">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" id="searchInput" placeholder="Cari data..." class="pl-8 pr-3 py-2 text-xs rounded-lg border border-gray-200
                                       dark:border-gold/15 dark:bg-white/5 dark:text-white dark:placeholder-white/30
                                       focus:outline-none focus:border-gold/40 transition-colors w-44">
                </div>

                {{-- Export --}}
                <a href="{{ route('admin.warkah.export') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-medium
                                   text-white transition-all hover:-translate-y-0.5"
                    style="background:linear-gradient(135deg,#16a34a,#22c55e);box-shadow:0 2px 10px rgba(34,197,94,0.25);">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                    Export Excel
                </a>

                {{-- Tambah --}}
                <button onclick="openModal('tambah')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-medium text-navy
                                   transition-all hover:-translate-y-0.5"
                    style="background:linear-gradient(135deg,#c9a84c,#e8c97a);box-shadow:0 2px 10px rgba(201,168,76,0.25);">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="warkahTable">
                <thead>
                    <tr class="border-b border-black/5 dark:border-gold/10" style="background:rgba(201,168,76,0.05);">
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider w-12">
                            No</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Unit Peminjam</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Nama Peminjam</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Nama Pemohon</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Pemegang Hak</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Nomor Hak</th>
                        <!-- <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Jenis Dokumen</th> -->
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Desa</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Kecamatan</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Tgl Peminjaman</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Tgl Kembali</th>
                        <th
                            class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Status</th>
                        <th
                            class="px-6 py-3 w-24 text-center text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/4 dark:divide-white/5">
                    @forelse($warkah as $index => $item)
                        <tr class="hover:bg-gray-200 dark:hover:bg-gold/10 transition-colors table-row">
                            <td class="px-6 py-3.5 text-xs text-gray-400 dark:text-white/30">{{ $index + 1 }}</td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->unit->name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-sm text-gray-700 dark:text-white/70">{{ $item->borrower_name }}</td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->applicant_name }}</td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->right_holder_name }}</td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->right_number }}</td>
                            <!-- <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->document_type }}</td> -->
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">{{ $item->village->name ?? '-' }}
                            </td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">
                                {{ $item->village->district->name ?? '-' }}
                            </td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">
                                {{ $item->borrow_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-3.5 text-sm text-gray-600 dark:text-white/60">
                                {{ $item->return_date ? $item->return_date->format('d/m/Y') : '-' }}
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
                            <td class="px-6 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Edit --}}
                                    <button data-id="{{ $item->id }}" data-unit-id="{{ $item->unit_id }}"
                                        data-borrower-name="{{ $item->borrower_name }}"
                                        data-applicant-name="{{ $item->applicant_name }}"
                                        data-right-holder-name="{{ $item->right_holder_name }}"
                                        data-right-number="{{ $item->right_number }}"
                                        data-document-type="{{ $item->document_type }}"
                                        data-village-id="{{ $item->village_id }}"
                                        data-district-id="{{ $item->village->district_id ?? '' }}"
                                        data-borrow-date="{{ $item->borrow_date->format('Y-m-d') }}"
                                        data-return-date="{{ $item->return_date ? $item->return_date->format('Y-m-d') : '' }}"
                                        data-status="{{ $item->status }}" onclick="openEdit(this)" class="w-7 h-7 flex items-center justify-center rounded-lg
                                                               text-blue-400 hover:text-blue-600 hover:bg-blue-50
                                                               dark:hover:bg-blue-400/10 transition-colors" title="Edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.warkah.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-7 h-7 flex items-center justify-center rounded-lg
                                                                   text-red-400 hover:text-red-600 hover:bg-red-50
                                                                   dark:hover:bg-red-400/10 transition-colors" title="Hapus">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                                        style="background:rgba(201,168,76,0.08);">
                                        <svg class="w-7 h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="font-medium text-gray-500 dark:text-white/40 text-sm">Belum ada data warkah</p>
                                    <p class="text-xs text-gray-400 dark:text-white/25">Klik tombol Tambah untuk memasukkan data
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between px-6 py-3 border-t border-black/5 dark:border-gold/10">
            <p class="text-xs text-gray-400 dark:text-white/30">
                Menampilkan {{ $warkah->firstItem() }}–{{ $warkah->lastItem() }} dari {{ $warkah->total() }} data
            </p>

            @if($warkah->lastPage() > 1)
                <div class="flex items-center gap-1">
                    {{-- Prev --}}
                    @if($warkah->onFirstPage())
                        <span class="w-7 h-7 rounded-lg text-sm flex items-center justify-center"
                            style="color:rgba(255,255,255,0.2);">&#8249;</span>
                    @else
                        <a href="{{ $warkah->previousPageUrl() }}"
                            class="w-7 h-7 rounded-lg text-sm flex items-center justify-center transition-all"
                            style="color:rgba(255,255,255,0.6);border:1px solid rgba(201,168,76,0.2);">&#8249;</a>
                    @endif

                    {{-- Nomor halaman --}}
                    @for($i = 1; $i <= $warkah->lastPage(); $i++)
                        <a href="{{ $warkah->url($i) }}"
                            class="w-7 h-7 rounded-lg text-xs font-medium flex items-center justify-center transition-all" style="{{ $i === $warkah->currentPage()
                        ? 'background:linear-gradient(135deg,#c9a84c,#e8c97a);color:#0d2340;font-weight:600;'
                        : 'color:rgba(255,255,255,0.5);border:1px solid rgba(201,168,76,0.2);' }}">
                            {{ $i }}
                        </a>
                    @endfor

                    {{-- Next --}}
                    @if($warkah->hasMorePages())
                        <a href="{{ $warkah->nextPageUrl() }}"
                            class="w-7 h-7 rounded-lg text-sm flex items-center justify-center transition-all"
                            style="color:rgba(255,255,255,0.6);border:1px solid rgba(201,168,76,0.2);">&#8250;</a>
                    @else
                        <span class="w-7 h-7 rounded-lg text-sm flex items-center justify-center"
                            style="color:rgba(255,255,255,0.2);">&#8250;</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- ══════════ MODAL TAMBAH ══════════ --}}
    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center px-4" style="display:none;">
        <div onclick="closeModal('tambah')" class="absolute inset-0"
            style="background:rgba(7,18,32,0.7);backdrop-filter:blur(6px);"></div>
        <div class="relative z-10 w-full max-w-2xl rounded-2xl p-8 overflow-y-auto max-h-[90vh]"
            style="background:rgba(13,35,64,0.97);border:1px solid rgba(201,168,76,0.18);box-shadow:0 24px 80px rgba(0,0,0,0.5);">
            <button onclick="closeModal('tambah')" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center
                               rounded-lg text-white/30 hover:text-white hover:bg-white/10 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
            <div class="mb-6 pb-5" style="border-bottom:1px solid rgba(201,168,76,0.12);">
                <h3 class="font-playfair font-bold text-white text-xl">Tambah Data Warkah</h3>
                <p class="text-xs mt-1" style="color:rgba(255,255,255,0.35);">Isi formulir berikut dengan lengkap</p>
            </div>
            <form action="{{ route('admin.warkah.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Unit Peminjam</label>
                        <select name="unit_id" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Unit --</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" style="background:#0d2340;">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Peminjam</label>
                        <input type="text" name="borrower_name" required placeholder="Nama lengkap peminjam"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Pemohon</label>
                        <input type="text" name="applicant_name" required placeholder="Nama lengkap pemohon"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Pemegang Hak</label>
                        <input type="text" name="right_holder_name" required placeholder="Nama pemegang hak"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nomor Hak</label>
                        <input type="text" name="right_number" required placeholder="Contoh: 001/Desa/2024"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>

                    <input type="hidden" name="document_type" value="warkah">

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Kecamatan</label>
                        <select id="selectDistrict"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Kecamatan --</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" style="background:#0d2340;">{{ $district->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Desa / Kelurahan</label>
                        <select name="village_id" id="selectVillage" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Desa --</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}" data-district="{{ $village->district_id }}"
                                    style="background:#0d2340;">{{ $village->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Tanggal Peminjaman</label>
                        <input type="date" name="borrow_date" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Tanggal Pengembalian
                            <span style="color:rgba(255,255,255,0.25);">(opsional)</span>
                        </label>
                        <input type="date" name="return_date"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Status</label>
                        <select name="status" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="dipinjam" style="background:#0d2340;">Dipinjam</option>
                            <!-- <option value="kembali" style="background:#0d2340;">Kembali</option> -->
                        </select>
                    </div>

                </div>
                <div class="flex items-center justify-end gap-3 mt-7 pt-5"
                    style="border-top:1px solid rgba(201,168,76,0.1);">
                    <button type="button" onclick="closeModal('tambah')" class="px-5 py-2.5 rounded-xl text-sm font-medium"
                        style="color:rgba(255,255,255,0.5);border:1px solid rgba(255,255,255,0.1);">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-medium text-navy transition-all hover:-translate-y-0.5"
                        style="background:linear-gradient(135deg,#c9a84c,#e8c97a);box-shadow:0 4px 16px rgba(201,168,76,0.3);">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════ MODAL EDIT ══════════ --}}
    <div id="modalEdit" class="fixed inset-0 z-[100] flex items-center justify-center px-4" style="display:none;">
        <div onclick="closeModal('edit')" class="absolute inset-0"
            style="background:rgba(7,18,32,0.7);backdrop-filter:blur(6px);"></div>
        <div class="relative z-10 w-full max-w-2xl rounded-2xl p-8 overflow-y-auto max-h-[90vh]"
            style="background:rgba(13,35,64,0.97);border:1px solid rgba(201,168,76,0.18);box-shadow:0 24px 80px rgba(0,0,0,0.5);">
            <button onclick="closeModal('edit')" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center
                               rounded-lg text-white/30 hover:text-white hover:bg-white/10 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
            <div class="mb-6 pb-5" style="border-bottom:1px solid rgba(201,168,76,0.12);">
                <h3 class="font-playfair font-bold text-white text-xl">Edit Data Warkah</h3>
                <p class="text-xs mt-1" style="color:rgba(255,255,255,0.35);">Ubah data yang diperlukan</p>
            </div>
            <form id="formEdit" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Unit Peminjam --}}
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Unit Peminjam</label>
                        <select name="unit_id" id="edit_unit_id" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Unit --</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" style="background:#0d2340;">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- document_type hidden, tidak perlu tampil --}}
                    <input type="hidden" name="document_type" id="edit_document_type" value="warkah">

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Peminjam</label>
                        <input type="text" name="borrower_name" id="edit_borrower_name" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Pemohon</label>
                        <input type="text" name="applicant_name" id="edit_applicant_name" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nama Pemegang Hak</label>
                        <input type="text" name="right_holder_name" id="edit_right_holder_name" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Nomor Hak</label>
                        <input type="text" name="right_number" id="edit_right_number" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Kecamatan</label>
                        <select id="edit_selectDistrict"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Kecamatan --</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" style="background:#0d2340;">{{ $district->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Desa / Kelurahan</label>
                        <select name="village_id" id="edit_selectVillage" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="" style="background:#0d2340;">-- Pilih Desa --</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}" data-district="{{ $village->district_id }}"
                                    style="background:#0d2340;">{{ $village->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Tanggal Peminjaman</label>
                        <input type="date" name="borrow_date" id="edit_borrow_date" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Tanggal Pengembalian
                            <span style="color:rgba(255,255,255,0.25);">(opsional)</span>
                        </label>
                        <input type="date" name="return_date" id="edit_return_date"
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
                            style="color:rgba(255,255,255,0.45);">Status</label>
                        <select name="status" id="edit_status" required
                            class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                            style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                            onfocus="this.style.borderColor='#c9a84c'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
                            <option value="dipinjam" style="background:#0d2340;">Dipinjam</option>
                            <option value="kembali" style="background:#0d2340;">Kembali</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-7 pt-5"
                    style="border-top:1px solid rgba(201,168,76,0.1);">
                    <button type="button" onclick="closeModal('edit')" class="px-5 py-2.5 rounded-xl text-sm font-medium"
                        style="color:rgba(255,255,255,0.5);border:1px solid rgba(255,255,255,0.1);">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-medium text-navy transition-all hover:-translate-y-0.5"
                        style="background:linear-gradient(135deg,#c9a84c,#e8c97a);box-shadow:0 4px 16px rgba(201,168,76,0.3);">
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // ── Modal open/close ──────────────────────────────────────
        function openModal(name) {
            document.getElementById('modal' + name.charAt(0).toUpperCase() + name.slice(1)).style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeModal(name) {
            document.getElementById('modal' + name.charAt(0).toUpperCase() + name.slice(1)).style.display = 'none';
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') { closeModal('tambah'); closeModal('edit'); }
        });

        // ── Filter desa modal tambah ──────────────────────────────
        document.getElementById('selectDistrict').addEventListener('change', function () {
            const districtId = this.value;
            const opts = document.querySelectorAll('#selectVillage option[data-district]');
            opts.forEach(opt => {
                opt.style.display = (!districtId || opt.dataset.district === districtId) ? '' : 'none';
            });
            document.getElementById('selectVillage').value = '';
        });

        // ── Filter desa modal edit ────────────────────────────────
        function filterEditVillages(districtId) {
            const opts = document.querySelectorAll('#edit_selectVillage option[data-district]');
            opts.forEach(opt => {
                opt.style.display = (!districtId || opt.dataset.district == districtId) ? '' : 'none';
            });
        }
        document.getElementById('edit_selectDistrict').addEventListener('change', function () {
            filterEditVillages(this.value);
            document.getElementById('edit_selectVillage').value = '';
        });

        // ── Buka modal edit & isi data ────────────────────────────
        function openEdit(btn) {
            const d = btn.dataset;

            document.getElementById('formEdit').action = `/admin/warkah/${d.id}`;

            document.getElementById('edit_unit_id').value = d.unitId;
            document.getElementById('edit_borrower_name').value = d.borrowerName;
            document.getElementById('edit_applicant_name').value = d.applicantName;
            document.getElementById('edit_right_holder_name').value = d.rightHolderName;
            document.getElementById('edit_right_number').value = d.rightNumber;
            document.getElementById('edit_document_type').value = d.documentType;
            document.getElementById('edit_borrow_date').value = d.borrowDate;
            document.getElementById('edit_return_date').value = d.returnDate;
            document.getElementById('edit_status').value = d.status;

            document.getElementById('edit_selectDistrict').value = d.districtId;
            filterEditVillages(d.districtId);
            document.getElementById('edit_selectVillage').value = d.villageId;

            openModal('edit');
        }

        // ── Search ────────────────────────────────────────────────
        document.getElementById('searchInput')?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('#warkahTable tbody tr.table-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush