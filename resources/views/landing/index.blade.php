<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Warkah — ATR/BPN</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap"
    rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: '#0d2340',
            gold: '#c9a84c',
            'gold-light': '#e8c97a',
            cream: '#f8f5ef',
            'text-dark': '#1a2e44',
            'text-muted': '#6b7f94',
            'green-verify': '#5ecf8a',
          },
          fontFamily: {
            playfair: ['"Playfair Display"', 'serif'],
            dm: ['"DM Sans"', 'sans-serif'],
          },
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'DM Sans', sans-serif;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(24px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes pulse-dot {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.4;
      }
    }

    @keyframes shimmer {

      0%,
      100% {
        opacity: 0.5;
      }

      50% {
        opacity: 1;
      }
    }

    .animate-fadeup {
      animation: fadeUp 0.8s ease both;
    }

    .badge-dot {
      animation: pulse-dot 2s infinite;
    }

    .doc-line {
      animation: shimmer 2.5s infinite;
    }

    .doc-line-delay-1 {
      animation-delay: 0.3s;
    }

    .doc-line-delay-2 {
      animation-delay: 0.6s;
    }

    /* SPA pages */
    .page {
      display: none;
    }

    .page.active {
      display: block;
      animation: fadeIn 0.35s ease both;
    }

    /* Nav underline */
    .nav-link {
      position: relative;
      transition: color 0.2s;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 0;
      right: 0;
      height: 1px;
      background: #c9a84c;
      transform: scaleX(0);
      transition: transform 0.25s;
      transform-origin: left;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      transform: scaleX(1);
    }

    .nav-link.active {
      color: white !important;
      opacity: 1 !important;
    }

    /* Feature card top border */
    .feature-card {
      position: relative;
      overflow: hidden;
      transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, #c9a84c, #e8c97a);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s;
    }

    .feature-card:hover::before {
      transform: scaleX(1);
    }

    /* Hero bg */
    .hero-grid::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(201, 168, 76, 0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201, 168, 76, 0.07) 1px, transparent 1px);
      background-size: 60px 60px;
    }

    .hero-grid::after {
      content: '';
      position: absolute;
      top: -100px;
      right: -100px;
      width: 600px;
      height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201, 168, 76, 0.12) 0%, transparent 70%);
    }

    /* Mobile menu */
    #mobile-menu {
      transition: max-height 0.3s ease, opacity 0.3s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
    }

    #mobile-menu.open {
      max-height: 300px;
      opacity: 1;
    }

    /* Steps */
    .step-item {
      position: relative;
    }

    .step-item:not(:last-child)::before {
      content: '';
      position: absolute;
      left: 23px;
      top: 52px;
      bottom: -20px;
      width: 2px;
      background: linear-gradient(to bottom, rgba(201, 168, 76, 0.4), transparent);
    }

    /* FAQ */
    .faq-body {
      max-height: 0;
      overflow: hidden;
      opacity: 0;
      transition: max-height 0.3s ease, opacity 0.3s ease;
    }

    .faq-body.open {
      max-height: 200px;
      opacity: 1;
    }

    .faq-plus {
      transition: transform 0.3s;
      display: inline-block;
    }

    .faq-plus.open {
      transform: rotate(45deg);
    }

    /* Login page */
    .login-bg {
      background: linear-gradient(135deg, #0d2340 0%, #1a3a5c 55%, #0a1e33 100%);
      min-height: 100vh;
      position: relative;
      overflow: hidden;
    }

    .login-bg::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(201, 168, 76, 0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201, 168, 76, 0.07) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
    }

    .login-bg::after {
      content: '';
      position: absolute;
      top: -150px;
      right: -150px;
      width: 700px;
      height: 700px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201, 168, 76, 0.10) 0%, transparent 70%);
      pointer-events: none;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(18px);
      border: 1px solid rgba(201, 168, 76, 0.2);
    }

    .login-input {
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(201, 168, 76, 0.2);
      color: white;
      transition: border-color 0.2s, background 0.2s;
    }

    .login-input::placeholder {
      color: rgba(255, 255, 255, 0.35);
    }

    .login-input:focus {
      outline: none;
      border-color: #c9a84c;
      background: rgba(201, 168, 76, 0.07);
    }

    .login-input:focus+.input-icon svg {
      stroke: #c9a84c;
    }

    .input-wrapper {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      pointer-events: none;
    }

    @keyframes loginFadeUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-animate {
      animation: loginFadeUp 0.7s ease both;
    }

    .login-animate-delay {
      animation: loginFadeUp 0.7s 0.15s ease both;
    }
  </style>
</head>

<body class="bg-cream text-text-dark min-h-screen overflow-x-hidden">

  <!-- ══════════════════════════ NAV ══════════════════════════ -->
  <nav class="fixed top-0 left-0 right-0 z-50 border-b border-gold/25"
    style="background:rgba(13,35,64,0.96);backdrop-filter:blur(12px);">
    <div class="flex items-center justify-between h-[72px]" style="padding:0 clamp(24px,4vw,60px);">

      <a href="#" onclick="showPage('beranda');return false;"
        class="flex items-center gap-3 no-underline flex-shrink-0">
        <div class="rounded-lg flex items-center justify-center font-playfair font-bold text-navy flex-shrink-0"
          style="background:linear-gradient(135deg,#c9a84c,#e8c97a);width:36px;height:36px;font-size:14px;">EW</div>
        <span class="font-playfair text-lg font-semibold text-white tracking-wide">E-<span
            class="text-gold">Warkah</span></span>
      </a>

      <ul class="hidden lg:flex items-center gap-9 list-none">
        <li><a href="#" onclick="showPage('beranda');return false;"
            class="nav-link active text-white/75 hover:text-white text-sm tracking-wide" data-page="beranda">Beranda</a>
        </li>
        <li><a href="#" onclick="showPage('history');return false;"
            class="nav-link text-white/75 hover:text-white text-sm tracking-wide" data-page="history">History
            Peminjaman</a></li>
        <li><a href="#" onclick="showPage('panduan');return false;"
            class="nav-link text-white/75 hover:text-white text-sm tracking-wide" data-page="panduan">Panduan</a></li>
        <li><a href="#" onclick="showPage('tentang');return false;"
            class="nav-link text-white/75 hover:text-white text-sm tracking-wide" data-page="tentang">Tentang</a></li>
      </ul>

      <div class="flex items-center gap-3">
        <!-- Tombol Masuk → ke halaman login -->
        <a href="{{ route('login') }}" onclick="showPage('login');return false;"
          class="inline-flex items-center gap-2 px-4 md:px-5 py-2 border border-gold rounded-md text-gold text-sm font-medium tracking-wider transition-all duration-200 hover:bg-gold hover:text-navy no-underline">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            <polyline points="10 17 15 12 10 7" />
            <line x1="15" y1="12" x2="3" y2="12" />
          </svg>
          <span class="hidden sm:inline">Masuk</span>
        </a>
        <button id="hamburger"
          class="lg:hidden flex flex-col justify-center items-center w-9 h-9 gap-1.5 rounded-md border border-white/20 hover:border-white/40 transition-colors"
          aria-label="Menu">
          <span class="block w-5 h-0.5 bg-white/80 transition-all duration-300" id="bar1"></span>
          <span class="block w-5 h-0.5 bg-white/80 transition-all duration-300" id="bar2"></span>
          <span class="block w-5 h-0.5 bg-white/80 transition-all duration-300" id="bar3"></span>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="lg:hidden border-t border-gold/15" style="background:rgba(13,35,64,0.98);">
      <ul class="flex flex-col list-none px-6 py-3 gap-0">
        <li><a href="#" onclick="showPage('beranda');closeMobile();return false;"
            class="block py-3 text-white text-sm border-b border-white/5">Beranda</a></li>
        <li><a href="#" onclick="showPage('history');closeMobile();return false;"
            class="block py-3 text-white/70 hover:text-white text-sm border-b border-white/5 transition-colors">History
            Peminjaman</a></li>
        <li><a href="#" onclick="showPage('panduan');closeMobile();return false;"
            class="block py-3 text-white/70 hover:text-white text-sm border-b border-white/5 transition-colors">Panduan</a>
        </li>
        <li><a href="#" onclick="showPage('tentang');closeMobile();return false;"
            class="block py-3 text-white/70 hover:text-white text-sm border-b border-white/5 transition-colors">Tentang</a>
        </li>
        <li><a href="{{ route('login') }}" onclick="showPage('login');closeMobile();return false;"
            class="block py-3 text-gold hover:text-gold-light text-sm transition-colors">Masuk</a></li>
      </ul>
    </div>
  </nav>


  <!-- ══════════════════════ PAGE: BERANDA ══════════════════════ -->
  <div id="page-beranda" class="page active">

    <section class="relative min-h-screen flex items-center overflow-hidden pt-[72px]"
      style="padding-left:clamp(24px,4vw,60px);padding-right:clamp(24px,4vw,60px);">
      <div class="hero-grid absolute inset-0 z-0"
        style="background:linear-gradient(135deg,#0d2340 0%,#1a3a5c 55%,#0a1e33 100%);"></div>

      <div class="relative z-10 w-full max-w-xl animate-fadeup py-16 lg:py-0">
        <div
          class="inline-flex items-center gap-2 px-3 py-1.5 border border-gold/25 rounded-full text-xs font-medium text-gold-light uppercase tracking-widest mb-7"
          style="background:rgba(201,168,76,0.08);">
          <span class="badge-dot w-1.5 h-1.5 bg-gold rounded-full"></span>
          Kantor Pertanahan Morowali
        </div>
        <h1 class="font-playfair font-bold text-white leading-tight mb-5"
          style="font-size:clamp(36px,5.5vw,62px);letter-spacing:-0.01em;">
          Layanan
          <span class="text-gold block">E-WARKAH</span>
        </h1>
        <p class="text-base leading-relaxed font-light text-white/60 max-w-md mb-10">
          Sistem elektronik peminjaman Buku Tanah/Surat Ukur dan Warkah.
        </p>
        <div class="flex flex-wrap gap-4 items-center">
          <a href="#" onclick="showPage('history');return false;"
            class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-lg text-sm font-medium text-navy no-underline transition-all duration-200 hover:-translate-y-0.5"
            style="background:linear-gradient(135deg,#c9a84c,#e8c97a);box-shadow:0 4px 20px rgba(201,168,76,0.3);">
            History Peminjaman
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg>
          </a>
          <a href="#" onclick="showPage('panduan');return false;"
            class="inline-flex items-center gap-2 px-6 py-3.5 border border-white/20 rounded-lg text-sm text-white/75 hover:border-white/45 hover:text-white transition-all duration-200 no-underline">
            Pelajari Lebih Lanjut
          </a>
        </div>
      </div>

      <!-- Visual Card desktop -->
      <div class="absolute w-80 xl:w-96 z-10 hidden lg:flex items-center"
        style="right:clamp(24px,4vw,60px);top:72px;bottom:0;">
        <div class="relative w-full">
          <div class="absolute -top-3 left-3 -right-3 h-full rounded-2xl border border-gold/10"
            style="background:rgba(255,255,255,0.03);"></div>
          <div class="rounded-2xl p-6 border border-gold/20"
            style="background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);">
            <div class="flex justify-between items-start mb-6">
              <div
                class="w-12 h-12 border-2 border-gold rounded-full flex items-center justify-center text-gold text-xs font-semibold text-center leading-tight p-1">
                BPN<br>RI</div>
              <div
                class="flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-full border border-green-verify/25 text-green-verify"
                style="background:rgba(94,207,138,0.1);">
                <span class="w-1.5 h-1.5 bg-green-verify rounded-full"></span>Terverifikasi
              </div>
            </div>
            <div class="flex flex-col gap-2.5">
              <div class="doc-line h-2 rounded w-full" style="background:rgba(255,255,255,0.08);"></div>
              <div class="doc-line doc-line-delay-1 h-2 rounded w-3/4" style="background:rgba(255,255,255,0.08);"></div>
              <div class="doc-line h-2 rounded w-full" style="background:rgba(255,255,255,0.08);"></div>
              <div class="doc-line doc-line-delay-2 h-2 rounded w-1/2" style="background:rgba(255,255,255,0.08);"></div>
              <div class="doc-line doc-line-delay-1 h-2 rounded w-3/4" style="background:rgba(255,255,255,0.08);"></div>
            </div>
            <div class="flex justify-between mt-5 pt-4 border-t border-white/5">
              <div>
                <div class="text-xs text-white/40">No. Warkah</div>
                <div class="text-xs text-white/70 font-medium mt-0.5">#WRK-2024-0891</div>
              </div>
              <div>
                <div class="text-xs text-white/40">Tanggal</div>
                <div class="text-xs text-white/70 font-medium mt-0.5">08 Mar 2026</div>
              </div>
              <div>
                <div class="text-xs text-white/40">Kantor</div>
                <div class="text-xs text-white/70 font-medium mt-0.5">Pusat</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="bg-navy border-t border-gold/15" style="padding:36px clamp(24px,4vw,60px);">
      <div class="flex flex-col sm:flex-row justify-between items-center gap-5 text-center sm:text-left">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-lg flex items-center justify-center font-playfair font-bold text-navy text-sm"
            style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">EW</div>
          <span class="font-playfair text-base text-white">E-<span class="text-gold">Warkah</span></span>
        </div>
        <p class="text-xs text-white/35 leading-relaxed">© 2026 Kementerian Agraria dan Tata Ruang / Badan Pertanahan
          Nasional RI.<br>Hak Cipta Dilindungi Undang-Undang.</p>
      </div>
    </footer>
  </div>

  <!-- ══════════════════ PAGE: HISTORY PEMINJAMAN ══════════════════ -->
  <div id="page-history" class="page">
    <div class="pt-[72px]">

      {{-- Hero --}}
      <div class="relative overflow-hidden"
        style="background:linear-gradient(135deg,#0d2340,#1a3a5c);padding:64px clamp(24px,4vw,60px) 56px;">
        <div class="absolute inset-0"
          style="background-image:linear-gradient(rgba(201,168,76,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,0.06) 1px,transparent 1px);background-size:60px 60px;">
        </div>
        <div class="relative max-w-2xl animate-fadeup">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3">Rekap Data</p>
          <h1 class="font-playfair font-bold text-white leading-tight mb-4" style="font-size:clamp(30px,4vw,50px);">
            History<br><span class="text-gold">Peminjaman</span>
          </h1>
          <p class="text-white/60 text-sm leading-relaxed max-w-lg">
            Rekap seluruh data peminjaman Buku Tanah, Surat Ukur, dan Warkah di Kantor Pertanahan Morowali.
          </p>
        </div>
      </div>

      {{-- Tabel --}}
      <section style="background:#f4f1eb;padding:40px clamp(24px,4vw,60px) 64px;">
        <div class="bg-white rounded-xl border border-black/5 overflow-hidden">

          {{-- Header tabel --}}
          <div class="flex items-center justify-between px-6 py-4 border-b border-black/5">
            <h2 class="font-playfair font-semibold text-navy text-base">Data Peminjaman</h2>
            <div class="flex items-center gap-2 flex-wrap justify-end">

              {{-- Filter Jenis --}}
              <div class="flex items-center gap-1 p-1 rounded-lg"
                style="background:rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.08);">
                <button onclick="filterJenis('semua')" id="btn_jenis_semua"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all jenis-filter-btn"
                  style="background:linear-gradient(135deg,#c9a84c,#e8c97a);color:#0d2340;font-weight:600;">
                  Semua
                </button>
                <button onclick="filterJenis('warkah')" id="btn_jenis_warkah"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all jenis-filter-btn"
                  style="color:#c9a84c;">
                  Warkah
                </button>
                <button onclick="filterJenis('bukutanah')" id="btn_jenis_bukutanah"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all jenis-filter-btn"
                  style="color:#6366f1;">
                  Buku Tanah
                </button>
              </div>

              {{-- Filter Status --}}
              <div class="flex items-center gap-1 p-1 rounded-lg"
                style="background:rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.08);">
                <button onclick="filterStatus('semua')" id="btn_semua"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all status-filter-btn"
                  style="background:linear-gradient(135deg,#c9a84c,#e8c97a);color:#0d2340;font-weight:600;">
                  Semua
                </button>
                <button onclick="filterStatus('dipinjam')" id="btn_dipinjam"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all status-filter-btn"
                  style="color:rgba(0,0,0,0.5);">
                  Dipinjam
                </button>
                <button onclick="filterStatus('kembali')" id="btn_kembali"
                  class="px-3 py-1.5 rounded-md text-xs font-medium transition-all status-filter-btn"
                  style="color:rgba(0,0,0,0.5);">
                  Kembali
                </button>
              </div>

              {{-- Search --}}
              <div class="relative hidden sm:block">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                  <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </span>
                <input type="text" id="searchInput" placeholder="Cari data..." class="pl-8 pr-3 py-2 text-xs rounded-lg border border-gray-200
                       focus:outline-none focus:border-yellow-400 transition-colors w-44">
              </div>

            </div>
          </div>
          {{-- Tutup div header --}}

          {{-- Tabel --}}
          <div class="overflow-x-auto">
            <table class="w-full text-sm" id="dashTable">
              <thead>
                <tr class="border-b border-black/5" style="background:rgba(201,168,76,0.05);">
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-12">No
                  </th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis
                  </th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit
                    Peminjam</th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama
                    Peminjam</th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kecamatan
                  </th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Desa</th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl
                    Pinjam</th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl
                    Kembali</th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-black/4">
                @forelse($peminjaman as $item)
                  <tr class="hover:bg-gray-50 transition-colors table-row" data-status="{{ $item->status }}"
                    data-jenis="{{ strtolower(str_replace(' ', '', $item->jenis)) }}">
                    <td class="px-6 py-3.5 text-xs text-gray-400">{{ $loop->iteration }}</td>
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
                    <td class="px-6 py-3.5 text-sm font-medium text-gray-800">{{ $item->borrower_unit }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-700">{{ $item->borrower_name }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600">{{ $item->district }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600">{{ $item->village }}</td>
                    <td class="px-6 py-3.5 text-sm text-gray-600">
                      {{ $item->borrow_date ? \Carbon\Carbon::parse($item->borrow_date)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="px-6 py-3.5 text-sm text-gray-600">
                      {{ $item->return_date ? \Carbon\Carbon::parse($item->return_date)->format('d/m/Y') : '-' }}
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
                    <td colspan="9" class="px-6 py-16 text-center">
                      <div class="flex flex-col items-center gap-3">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                          style="background:rgba(201,168,76,0.08);">
                          <svg class="w-7 h-7" style="color:#c9a84c;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                          </svg>
                        </div>
                        <p class="font-medium text-gray-500 text-sm">Belum ada data peminjaman</p>
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{-- Tutup div overflow-x-auto --}}

          {{-- Footer tabel --}}
          <div class="flex items-center justify-between px-6 py-3 border-t border-black/5">
            <p class="text-xs text-gray-400" id="countLabel"></p>
            <div class="flex items-center gap-1" id="paginationControls"></div>
          </div>

        </div>
        {{-- Tutup div bg-white --}}
      </section>

      {{-- Footer --}}
      <footer class="bg-navy border-t border-gold/15" style="padding:36px clamp(24px,4vw,60px);">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-5 text-center sm:text-left">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center font-playfair font-bold text-navy text-sm"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">EW</div>
            <span class="font-playfair text-base text-white">E-<span class="text-gold">Warkah</span></span>
          </div>
          <p class="text-xs text-white/35">© 2026 Kementerian ATR/BPN RI. Hak Cipta Dilindungi.</p>
        </div>
      </footer>

    </div>
  </div>
  {{-- Tutup page-history --}}

  <!-- ═══════════════════════ PAGE: PANDUAN ═══════════════════════ -->
  <div id="page-panduan" class="page">
    <div class="pt-[72px]">

      <div class="relative overflow-hidden"
        style="background:linear-gradient(135deg,#0d2340,#1a3a5c);padding:64px clamp(24px,4vw,60px) 56px;">
        <div class="absolute inset-0"
          style="background-image:linear-gradient(rgba(201,168,76,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,0.06) 1px,transparent 1px);background-size:60px 60px;">
        </div>
        <div class="relative max-w-2xl animate-fadeup">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3">Panduan Penggunaan</p>
          <h1 class="font-playfair font-bold text-white leading-tight mb-4" style="font-size:clamp(30px,4vw,50px);">
            Cara Menggunakan<br><span class="text-gold">E-Warkah</span>
          </h1>
          <p class="text-white/60 text-sm leading-relaxed max-w-lg">
            Ikuti langkah-langkah berikut untuk mengajukan dan mengelola warkah tanah Anda secara digital dengan mudah
            dan aman.
          </p>
        </div>
      </div>

      <!-- Steps -->
      <section class="bg-cream" style="padding:64px clamp(24px,4vw,60px);">
        <p class="text-xs font-medium text-gold uppercase tracking-widest mb-10 text-center">Langkah demi Langkah</p>
        <div class="max-w-2xl mx-auto flex flex-col gap-10">

          <div class="step-item flex gap-5">
            <div
              class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-playfair font-bold text-navy text-lg"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">1</div>
            <div class="pt-2">
              <h3 class="font-playfair text-lg font-semibold text-navy mb-2">Buat Akun & Masuk</h3>
              <p class="text-sm text-text-muted leading-relaxed">Daftarkan akun Anda menggunakan NIK dan nomor HP aktif.
                Verifikasi melalui OTP yang dikirim ke nomor Anda, lalu masuk ke sistem E-Warkah.</p>
            </div>
          </div>

          <div class="step-item flex gap-5">
            <div
              class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-playfair font-bold text-navy text-lg"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">2</div>
            <div class="pt-2">
              <h3 class="font-playfair text-lg font-semibold text-navy mb-2">Isi Formulir Peminjaman</h3>
              <p class="text-sm text-text-muted leading-relaxed">Lengkapi data peminjaman meliputi nomor sertifikat,
                keperluan peminjaman, dan identitas pemohon. Unggah dokumen pendukung yang diperlukan.</p>
            </div>
          </div>

          <div class="step-item flex gap-5">
            <div
              class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-playfair font-bold text-navy text-lg"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">3</div>
            <div class="pt-2">
              <h3 class="font-playfair text-lg font-semibold text-navy mb-2">Tunggu Verifikasi</h3>
              <p class="text-sm text-text-muted leading-relaxed">Petugas BPN akan memverifikasi permohonan Anda dalam
                1–3 hari kerja. Status permohonan dapat dipantau secara real-time melalui dashboard.</p>
            </div>
          </div>

          <div class="step-item flex gap-5">
            <div
              class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-playfair font-bold text-navy text-lg"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">4</div>
            <div class="pt-2">
              <h3 class="font-playfair text-lg font-semibold text-navy mb-2">Unduh atau Ambil Warkah</h3>
              <p class="text-sm text-text-muted leading-relaxed">Setelah disetujui, unduh salinan digital warkah atau
                ambil langsung di kantor BPN terdekat sesuai jadwal yang ditentukan.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section class="bg-white" style="padding:64px clamp(24px,4vw,60px);">
        <div class="max-w-2xl mx-auto">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3 text-center">FAQ</p>
          <h2 class="font-playfair font-semibold text-navy text-center mb-10" style="font-size:clamp(22px,3vw,34px);">
            Pertanyaan yang Sering Diajukan</h2>

          <div class="flex flex-col gap-3">

            <div class="border border-black/7 rounded-xl overflow-hidden">
              <button onclick="toggleFaq(this)"
                class="w-full flex justify-between items-center p-5 text-left bg-white hover:bg-cream/60 transition-colors">
                <span class="font-medium text-navy text-sm pr-4">Siapa yang bisa mengajukan peminjaman warkah?</span>
                <span class="faq-plus text-gold text-2xl leading-none flex-shrink-0">+</span>
              </button>
              <div class="faq-body px-5 pb-5 text-sm text-text-muted leading-relaxed">
                Peminjaman warkah dapat diajukan oleh pemilik tanah, ahli waris yang sah, notaris/PPAT yang ditunjuk,
                atau pihak yang memiliki kuasa tertulis dari pemilik tanah. Semua pemohon wajib memiliki akun
                terverifikasi di E-Warkah.
              </div>
            </div>

            <div class="border border-black/7 rounded-xl overflow-hidden">
              <button onclick="toggleFaq(this)"
                class="w-full flex justify-between items-center p-5 text-left bg-white hover:bg-cream/60 transition-colors">
                <span class="font-medium text-navy text-sm pr-4">Berapa lama proses persetujuan peminjaman?</span>
                <span class="faq-plus text-gold text-2xl leading-none flex-shrink-0">+</span>
              </button>
              <div class="faq-body px-5 pb-5 text-sm text-text-muted leading-relaxed">
                Proses verifikasi dan persetujuan berlangsung 1–3 hari kerja tergantung kelengkapan dokumen dan antrian
                permohonan di kantor wilayah yang dituju.
              </div>
            </div>

            <div class="border border-black/7 rounded-xl overflow-hidden">
              <button onclick="toggleFaq(this)"
                class="w-full flex justify-between items-center p-5 text-left bg-white hover:bg-cream/60 transition-colors">
                <span class="font-medium text-navy text-sm pr-4">Apakah ada biaya untuk menggunakan layanan ini?</span>
                <span class="faq-plus text-gold text-2xl leading-none flex-shrink-0">+</span>
              </button>
              <div class="faq-body px-5 pb-5 text-sm text-text-muted leading-relaxed">
                Layanan E-Warkah tidak dikenakan biaya pendaftaran. Namun, biaya resmi sesuai PNBP dapat berlaku untuk
                jenis layanan tertentu sesuai peraturan yang berlaku.
              </div>
            </div>

            <div class="border border-black/7 rounded-xl overflow-hidden">
              <button onclick="toggleFaq(this)"
                class="w-full flex justify-between items-center p-5 text-left bg-white hover:bg-cream/60 transition-colors">
                <span class="font-medium text-navy text-sm pr-4">Dokumen apa saja yang perlu disiapkan?</span>
                <span class="faq-plus text-gold text-2xl leading-none flex-shrink-0">+</span>
              </button>
              <div class="faq-body px-5 pb-5 text-sm text-text-muted leading-relaxed">
                Dokumen yang umumnya diperlukan: fotokopi KTP pemohon, fotokopi sertifikat tanah, surat kuasa (jika
                dikuasakan), dan surat keterangan keperluan peminjaman. Unggah dalam format PDF/JPG maks. 2MB per file.
              </div>
            </div>

          </div>
        </div>
      </section>

      <footer class="bg-navy border-t border-gold/15" style="padding:36px clamp(24px,4vw,60px);">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-5 text-center sm:text-left">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center font-playfair font-bold text-navy text-sm"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">EW</div>
            <span class="font-playfair text-base text-white">E-<span class="text-gold">Warkah</span></span>
          </div>
          <p class="text-xs text-white/35">© 2026 Kementerian ATR/BPN RI. Hak Cipta Dilindungi.</p>
        </div>
      </footer>
    </div>
  </div>


  <!-- ═══════════════════════ PAGE: TENTANG ═══════════════════════ -->
  <div id="page-tentang" class="page">
    <div class="pt-[72px]">

      <div class="relative overflow-hidden"
        style="background:linear-gradient(135deg,#0d2340,#1a3a5c);padding:64px clamp(24px,4vw,60px) 56px;">
        <div class="absolute inset-0"
          style="background-image:linear-gradient(rgba(201,168,76,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,0.06) 1px,transparent 1px);background-size:60px 60px;">
        </div>
        <div class="relative max-w-2xl animate-fadeup">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3">Tentang Kami</p>
          <h1 class="font-playfair font-bold text-white leading-tight mb-4" style="font-size:clamp(30px,4vw,50px);">
            Mengenal<br><span class="text-gold">E-Warkah</span>
          </h1>
          <p class="text-white/60 text-sm leading-relaxed max-w-lg">
            Platform Kantor Pertanahan Kabupaten Morowali untuk digitalisasi layanan peminjaman Buku Tanah/ Surat Ukur
            dan Warkah.
          </p>
        </div>
      </div>

      <section class="bg-cream" style="padding:64px clamp(24px,4vw,60px);">
        <div class="max-w-3xl mx-auto text-center mb-14">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3">Latar Belakang</p>
          <h2 class="font-playfair font-semibold text-navy mb-5" style="font-size:clamp(22px,3vw,34px);">Mengapa
            E-Warkah Hadir?</h2>
          <p class="text-sm text-text-muted leading-relaxed">
            E-Warkah lahir dari kebutuhan nyata masyarakat yang selama ini harus datang langsung ke kantor BPN untuk
            mengurus warkah tanah — proses yang memakan waktu, tenaga, dan biaya. Dengan teknologi digital, kami
            menghadirkan solusi yang memungkinkan masyarakat mengakses layanan pertanahan kapan saja dan di mana saja,
            tanpa mengorbankan keabsahan dan keamanan dokumen.
          </p>
        </div>
      </section>

      <section class="bg-white" style="padding:64px clamp(24px,4vw,60px);">
        <div class="max-w-2xl mx-auto text-center mb-10">
          <p class="text-xs font-medium text-gold uppercase tracking-widest mb-3">Hubungi Kami</p>
          <h2 class="font-playfair font-semibold text-navy" style="font-size:clamp(22px,3vw,34px);">Ada Pertanyaan?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-3xl mx-auto">
          <div class="rounded-xl p-6 text-center border border-gold/20" style="background:rgba(201,168,76,0.04);">
            <div class="text-2xl mb-3">📞</div>
            <h4 class="font-medium text-navy text-sm mb-1.5">Telepon</h4>
            <p class="text-xs text-text-muted">0800-1-234567<br>(Bebas pulsa)</p>
          </div>
          <div class="rounded-xl p-6 text-center border border-gold/20" style="background:rgba(201,168,76,0.04);">
            <div class="text-2xl mb-3">✉️</div>
            <h4 class="font-medium text-navy text-sm mb-1.5">Email</h4>
            <p class="text-xs text-text-muted">layanan@atrbpn.go.id</p>
          </div>
          <div class="rounded-xl p-6 text-center border border-gold/20" style="background:rgba(201,168,76,0.04);">
            <div class="text-2xl mb-3">🕐</div>
            <h4 class="font-medium text-navy text-sm mb-1.5">Jam Layanan</h4>
            <p class="text-xs text-text-muted">Senin–Jumat<br>08.00–16.00 WIB</p>
          </div>
        </div>
      </section>

      <footer class="bg-navy border-t border-gold/15" style="padding:36px clamp(24px,4vw,60px);">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-5 text-center sm:text-left">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center font-playfair font-bold text-navy text-sm"
              style="background:linear-gradient(135deg,#c9a84c,#e8c97a);">EW</div>
            <span class="font-playfair text-base text-white">E-<span class="text-gold">Warkah</span></span>
          </div>
          <p class="text-xs text-white/35">© 2026 Kementerian ATR/BPN RI. Hak Cipta Dilindungi.</p>
        </div>
      </footer>
    </div>
  </div>

  <!-- ═══════════════════════ SCRIPTS ═══════════════════════ -->
  <script>
    // ── SPA Navigation ────────────────────────────────────────
    function showPage(id) {
      document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
      document.getElementById('page-' + id).classList.add('active');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      document.querySelectorAll('.nav-link').forEach(a => {
        a.classList.remove('active');
        if (a.dataset.page === id) a.classList.add('active');
      });
    }

    // ── Hamburger ─────────────────────────────────────────────
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    const bar1 = document.getElementById('bar1');
    const bar2 = document.getElementById('bar2');
    const bar3 = document.getElementById('bar3');

    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
      if (mobileMenu.classList.contains('open')) {
        bar1.style.transform = 'translateY(8px) rotate(45deg)';
        bar2.style.opacity = '0';
        bar3.style.transform = 'translateY(-8px) rotate(-45deg)';
      } else {
        bar1.style.transform = bar2.style.opacity = bar3.style.transform = '';
      }
    });

    function closeMobile() {
      mobileMenu.classList.remove('open');
      bar1.style.transform = bar2.style.opacity = bar3.style.transform = '';
    }

    // ── FAQ ───────────────────────────────────────────────────
    function toggleFaq(btn) {
      const body = btn.nextElementSibling;
      const icon = btn.querySelector('.faq-plus');
      const isOpen = body.classList.contains('open');

      document.querySelectorAll('.faq-body').forEach(b => b.classList.remove('open'));
      document.querySelectorAll('.faq-plus').forEach(i => i.classList.remove('open'));

      if (!isOpen) {
        body.classList.add('open');
        icon.classList.add('open');
      }
    }

    // ── Filter & Pagination ───────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {

      let activeStatus = 'semua';
      let activeJenis = 'semua';
      let currentPage = 1;
      const ROWS_PER_PAGE = 10;

      window.filterStatus = function (status) {
        activeStatus = status;
        currentPage = 1;
        document.querySelectorAll('.status-filter-btn').forEach(btn => {
          btn.style.background = '';
          btn.style.color = 'rgba(0,0,0,0.5)';
          btn.style.fontWeight = '';
        });
        const active = document.getElementById('btn_' + status);
        active.style.background = 'linear-gradient(135deg,#c9a84c,#e8c97a)';
        active.style.color = '#0d2340';
        active.style.fontWeight = '600';
        renderPagination();
      }

      window.filterJenis = function (jenis) {
        activeJenis = jenis;
        currentPage = 1;
        document.querySelectorAll('.jenis-filter-btn').forEach(btn => {
          btn.style.background = '';
          btn.style.color = 'rgba(0,0,0,0.5)';
          btn.style.fontWeight = '';
        });
        const active = document.getElementById('btn_jenis_' + jenis);
        active.style.background = 'linear-gradient(135deg,#c9a84c,#e8c97a)';
        active.style.color = '#0d2340';
        active.style.fontWeight = '600';
        renderPagination();
      }

      function renderPagination() {
        const allRows = Array.from(document.querySelectorAll('#dashTable tbody tr.table-row'));
        const keyword = document.getElementById('searchInput')?.value.toLowerCase() ?? '';

        const filtered = allRows.filter(row => {
          const matchStatus = activeStatus === 'semua' || row.dataset.status === activeStatus;
          const matchJenis = activeJenis === 'semua' || row.dataset.jenis === activeJenis;
          const matchKeyword = row.textContent.toLowerCase().includes(keyword);
          return matchStatus && matchJenis && matchKeyword;
        });

        const totalPages = Math.max(1, Math.ceil(filtered.length / ROWS_PER_PAGE));
        if (currentPage > totalPages) currentPage = 1;

        const start = (currentPage - 1) * ROWS_PER_PAGE;
        const end = start + ROWS_PER_PAGE;

        allRows.forEach(row => row.style.display = 'none');
        filtered.forEach((row, i) => {
          row.style.display = (i >= start && i < end) ? '' : 'none';
        });

        const from = filtered.length === 0 ? 0 : start + 1;
        const to = Math.min(end, filtered.length);
        const countLabel = document.getElementById('countLabel');
        if (countLabel) countLabel.textContent = `Menampilkan ${from}–${to} dari ${filtered.length} data`;

        const controls = document.getElementById('paginationControls');
        if (!controls) return;
        controls.innerHTML = '';
        if (totalPages <= 1) return;

        const btnPrev = document.createElement('button');
        btnPrev.innerHTML = '&#8249;';
        btnPrev.className = 'w-7 h-7 rounded-lg text-sm flex items-center justify-center';
        btnPrev.style.cssText = currentPage === 1
          ? 'color:rgba(0,0,0,0.2);cursor:not-allowed;'
          : 'color:#c9a84c;border:1px solid rgba(201,168,76,0.3);cursor:pointer;';
        btnPrev.disabled = currentPage === 1;
        btnPrev.onclick = () => { currentPage--; renderPagination(); };
        controls.appendChild(btnPrev);

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.textContent = i;
          btn.className = 'w-7 h-7 rounded-lg text-xs font-medium flex items-center justify-center';
          btn.style.cssText = i === currentPage
            ? 'background:linear-gradient(135deg,#c9a84c,#e8c97a);color:#0d2340;font-weight:600;'
            : 'color:rgba(0,0,0,0.5);border:1px solid rgba(201,168,76,0.3);cursor:pointer;';
          btn.onclick = () => { currentPage = i; renderPagination(); };
          controls.appendChild(btn);
        }

        const btnNext = document.createElement('button');
        btnNext.innerHTML = '&#8250;';
        btnNext.className = 'w-7 h-7 rounded-lg text-sm flex items-center justify-center';
        btnNext.style.cssText = currentPage === totalPages
          ? 'color:rgba(0,0,0,0.2);cursor:not-allowed;'
          : 'color:#c9a84c;border:1px solid rgba(201,168,76,0.3);cursor:pointer;';
        btnNext.disabled = currentPage === totalPages;
        btnNext.onclick = () => { currentPage++; renderPagination(); };
        controls.appendChild(btnNext);
      }

      document.getElementById('searchInput')?.addEventListener('input', function () {
        currentPage = 1;
        renderPagination();
      });

      renderPagination();
    });
  </script>

</body>

</html>