<!DOCTYPE html>
<html lang="id" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') — E-Warkah ATR/BPN</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            navy:        '#0d2340',
            'navy-dark': '#091929',
            gold:        '#c9a84c',
            'gold-light':'#e8c97a',
          },
          fontFamily: {
            playfair: ['"Playfair Display"', 'serif'],
            dm:       ['"DM Sans"', 'sans-serif'],
          },
        }
      }
    }
  </script>
  <style>
    body { font-family: 'DM Sans', sans-serif; }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar       { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(201,168,76,0.3); border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(201,168,76,0.55); }

    /* ── Sidebar transition & size ── */
    #sidebar {
      transition: width 0.3s ease, min-width 0.3s ease;
      width: 256px;
      min-width: 256px;
    }

    /* ── Sidebar grid texture ── */
    #sidebar::before {
      content: ''; position: absolute; inset: 0;
      pointer-events: none; z-index: 0;
      background-image:
        linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
      background-size: 40px 40px;
    }
    #sidebar > * { position: relative; z-index: 1; }

    /* ── Nav items ── */
    .nav-item {
      display: flex; align-items: center; gap: 10px;
      padding: 9px 14px; border-radius: 10px;
      font-size: 0.875rem; font-weight: 500;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      transition: background 0.2s, color 0.2s;
      border: 1px solid transparent;
      white-space: nowrap;
    }
    .nav-item:hover {
      background: rgba(201,168,76,0.09);
      color: rgba(255,255,255,0.88);
    }
    .nav-item.active {
      background: rgba(201,168,76,0.14);
      color: #e8c97a;
      border-color: rgba(201,168,76,0.2);
    }
    .nav-section {
      font-size: 0.63rem; font-weight: 600;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: rgba(201,168,76,0.42);
      padding: 0 14px; margin: 18px 0 5px;
      white-space: nowrap;
    }
    .nav-divider { border-color: rgba(201,168,76,0.08); margin: 8px 0; }

    /* ── Avatar ── */
    .avatar {
      background: linear-gradient(135deg,#c9a84c,#e8c97a);
      color: #0d2340; font-weight: 700;
      font-family: 'Playfair Display', serif;
      display: flex; align-items: center; justify-content: center;
      border-radius: 9999px; flex-shrink: 0;
    }

    /* ── Topbar shadow ── */
    #topbar { box-shadow: 0 1px 0 rgba(0,0,0,0.06), 0 2px 12px rgba(0,0,0,0.05); }
    .dark #topbar { box-shadow: 0 1px 0 rgba(201,168,76,0.08), 0 2px 12px rgba(0,0,0,0.3); }

    /* ── Dropdown animation ── */
    @keyframes dropDown {
      from { opacity:0; transform:translateY(6px); }
      to   { opacity:1; transform:translateY(0); }
    }
    .animate-dropdown { animation: dropDown 0.2s ease both; }

    /* ── Theme toggle button ── */
    .theme-toggle {
      position: relative; width: 44px; height: 24px;
      background: rgba(201,168,76,0.2);
      border: 1px solid rgba(201,168,76,0.25);
      border-radius: 9999px; cursor: pointer;
      transition: background 0.3s;
      flex-shrink: 0;
    }
    .theme-toggle.dark-on { background: rgba(201,168,76,0.25); }
    .theme-toggle-knob {
      position: absolute; top: 2px; left: 2px;
      width: 18px; height: 18px; border-radius: 9999px;
      background: linear-gradient(135deg,#c9a84c,#e8c97a);
      transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
      display: flex; align-items: center; justify-content: center;
    }
    .dark .theme-toggle-knob { transform: translateX(20px); }

    /* ── Content bg ── */
    #main-content { background: #f4f1eb; }
    .dark #main-content { background: #0f1f35; }

    /* ── Topbar ── */
    #topbar { background: white; }
    .dark #topbar { background: #112b47; }

    /* ── Footer ── */
    #main-footer { background: white; border-color: #f0ede8; }
    .dark #main-footer { background: #112b47; border-color: rgba(201,168,76,0.1); }
    #footer-text { color: #9ca3af; }
    .dark #footer-text { color: rgba(255,255,255,0.25); }

    /* ── Breadcrumb ── */
    #breadcrumb-home { color: #9ca3af; }
    .dark #breadcrumb-home { color: rgba(255,255,255,0.3); }
    #breadcrumb-home:hover { color: #374151; }
    .dark #breadcrumb-home:hover { color: rgba(255,255,255,0.7); }

    /* ── Topbar icon buttons ── */
    .topbar-icon-btn {
      width:36px; height:36px; border-radius:10px;
      display:flex; align-items:center; justify-content:center;
      color: #9ca3af; border: 1px solid transparent;
      transition: all 0.2s; cursor: pointer; background: transparent;
    }
    .topbar-icon-btn:hover {
      background: #f9fafb; border-color: #e5e7eb; color: #374151;
    }
    .dark .topbar-icon-btn { color: rgba(255,255,255,0.35); }
    .dark .topbar-icon-btn:hover {
      background: rgba(255,255,255,0.06);
      border-color: rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.75);
    }

    /* ── User menu button ── */
    #userMenuButton {
      display:flex; align-items:center; gap:10px;
      padding: 5px 10px 5px 4px; border-radius:12px;
      border: 1px solid transparent;
      transition: all 0.2s; cursor:pointer; background:transparent;
    }
    #userMenuButton:hover { background:#f9fafb; border-color:#e5e7eb; }
    .dark #userMenuButton:hover {
      background: rgba(255,255,255,0.05);
      border-color: rgba(255,255,255,0.08);
    }

    /* ── User name/role ── */
    .topbar-user-name { font-size:0.875rem; font-weight:500; color:#1f2937; line-height:1.2; }
    .topbar-user-role { font-size:0.75rem; color:#9ca3af; line-height:1.2; }
    .dark .topbar-user-name { color: rgba(255,255,255,0.85); }
    .dark .topbar-user-role { color: rgba(255,255,255,0.38); }

    /* ── Dropdown menu ── */
    #userMenu {
      background: white;
      border: 1px solid rgba(0,0,0,0.07);
      box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }
    .dark #userMenu {
      background: #112b47;
      border-color: rgba(201,168,76,0.15);
      box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    }
    .dropdown-header { border-bottom: 1px solid #f3f4f6; }
    .dark .dropdown-header { border-color: rgba(255,255,255,0.07); }
    .dropdown-item {
      display:flex; align-items:center; gap:10px;
      padding: 8px 16px; font-size:0.875rem;
      color: #4b5563; text-decoration:none;
      transition: background 0.15s, color 0.15s;
    }
    .dropdown-item:hover { background: #f9fafb; color: #111827; }
    .dark .dropdown-item { color: rgba(255,255,255,0.55); }
    .dark .dropdown-item:hover { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.85); }
    .dropdown-divider { border-color: #f3f4f6; margin: 4px 0; }
    .dark .dropdown-divider { border-color: rgba(255,255,255,0.07); }
    .dropdown-logout {
      display:flex; align-items:center; gap:10px; width:100%;
      padding: 8px 16px; font-size:0.875rem;
      color: #ef4444; transition: background 0.15s;
      background: transparent; border: none; cursor: pointer;
    }
    .dropdown-logout:hover { background: #fef2f2; }
    .dark .dropdown-logout:hover { background: rgba(239,68,68,0.08); }
  </style>
</head>

<body class="bg-gray-50 dark:bg-navy-dark">

<!-- Init theme sebelum render -->
<script>
  (function() {
    const saved = localStorage.getItem('ewarkah-theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.replace('light', 'dark');
    }
  })();
</script>

<div class="flex h-screen overflow-hidden">

  <!-- ══════════════════════ SIDEBAR ══════════════════════ -->
  <aside id="sidebar"
         class="relative flex-shrink-0 flex flex-col overflow-hidden z-50"
         style="background:linear-gradient(180deg,#0d2340 0%,#091929 100%);">

    <!-- Logo -->
    <div class="flex items-center h-[68px] px-5 flex-shrink-0"
         style="border-bottom:1px solid rgba(201,168,76,0.1);">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 no-underline">
        <div class="rounded-lg flex items-center justify-center font-playfair font-bold flex-shrink-0"
             style="background:linear-gradient(135deg,#c9a84c,#e8c97a);
                    width:34px;height:34px;font-size:13px;color:#0d2340;">EW</div>
        <div>
          <p class="font-playfair font-semibold text-white text-sm tracking-wide leading-tight">
            E-<span style="color:#c9a84c;">Warkah</span>
          </p>
          <p class="text-xs" style="color:rgba(201,168,76,0.42);">Kantah Kab. Morowali</p>
        </div>
      </a>
    </div>

    <!-- Nav -->
    <nav class="flex-1 overflow-y-auto px-3 py-3">

      <a href="{{ route('admin.dashboard') }}"
         class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Home
      </a>

      <hr class="nav-divider">
      <p class="nav-section">Input Data</p>

      <a href="{{ route('admin.warkah.index') }}" class="nav-item {{ request()->routeIs('admin.warkah*') ? 'active' : '' }}">
        <svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
            Warkah
      </a>

      <a href="{{ route('admin.buku.index') }}" class="nav-item {{ request()->routeIs('admin.buku*') ? 'active' : '' }}"">
        <svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        Buku Tanah
      </a>

    </nav>

    <!-- User Bottom -->
    <div class="flex-shrink-0 px-4 py-3.5"
         style="border-top:1px solid rgba(201,168,76,0.1);background:rgba(0,0,0,0.2);">
      <div class="flex items-center gap-3">
        <div class="avatar w-9 h-9 text-xs">
          {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-white truncate leading-tight">
            {{ auth()->user()->name ?? 'Admin' }}
          </p>
          <p class="text-xs truncate leading-tight" style="color:rgba(201,168,76,0.5);">
            {{ ucfirst(auth()->user()->role ?? 'admin') }}
          </p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" title="Keluar"
                  class="p-1 text-white/25 hover:text-red-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
          </button>
        </form>
      </div>
    </div>

  </aside>

  <!-- ══════════════════════ MAIN ══════════════════════ -->
  <div class="flex-1 flex flex-col overflow-hidden min-w-0">

    <!-- Topbar -->
    <header id="topbar" class="flex-shrink-0 z-10 h-[68px]">
      <div class="flex items-center justify-between h-full px-5 sm:px-7">

        <!-- Kiri: toggle sidebar + breadcrumb -->
        <div class="flex items-center gap-4">

          <!-- Toggle Sidebar -->
          <button id="sidebarToggle" class="topbar-icon-btn" title="Toggle Sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>

          <nav class="flex items-center gap-2 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               id="breadcrumb-home" class="transition-colors no-underline">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
            </a>
            @yield('breadcrumb')
          </nav>
        </div>

        <!-- Kanan: theme toggle + notif + user -->
        <div class="flex items-center gap-2">

          <!-- Theme Toggle -->
          <button id="themeToggle" class="theme-toggle" title="Toggle Dark/Light Mode">
            <div class="theme-toggle-knob">
              <svg id="icon-sun" class="w-3 h-3" style="color:#0d2340;"
                   fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1"  x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22"  x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1"  y1="12" x2="3"  y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
              </svg>
              <svg id="icon-moon" class="w-3 h-3 hidden" style="color:#0d2340;"
                   fill="currentColor" viewBox="0 0 24 24">
                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
              </svg>
            </div>
          </button>

          <!-- Notifikasi -->
          <button class="topbar-icon-btn relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
          </button>

          <div class="w-px h-5 mx-1 hidden sm:block" style="background:rgba(0,0,0,0.08);"
               id="divider-topbar"></div>

          <!-- User Dropdown -->
          <div class="relative">
            <button id="userMenuButton">
              <div class="avatar w-8 h-8 text-xs">
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
              </div>
              <div class="hidden sm:block text-left">
                <p class="topbar-user-name">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="topbar-user-role">{{ ucfirst(auth()->user()->role ?? 'admin') }}</p>
              </div>
              <svg class="w-3.5 h-3.5 hidden sm:block" style="color:#9ca3af;"
                   fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <div id="userMenu"
                 class="hidden animate-dropdown absolute right-0 mt-2 w-52 rounded-xl py-1.5 z-50">
              <div class="px-4 py-2.5 mb-1 dropdown-header">
                <p class="text-sm font-medium topbar-user-name">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-xs topbar-user-role">{{ ucfirst(auth()->user()->role ?? 'admin') }}</p>
              </div>
              <a href="#" class="dropdown-item">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil Saya
              </a>
              <a href="#" class="dropdown-item">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengaturan
              </a>
              <hr class="dropdown-divider">
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-logout">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                  </svg>
                  Keluar
                </button>
              </form>
            </div>
          </div>

        </div>
      </div>
    </header>

    <!-- Content -->
    <main id="main-content" class="flex-1 overflow-y-auto">
      <div style="padding:clamp(20px,3vw,36px);">
        @yield('content')
      </div>
    </main>

    <!-- Footer -->
    <footer id="main-footer" class="flex-shrink-0 py-3 px-6"
            style="border-top-width:1px;border-top-style:solid;">
      <p id="footer-text" class="text-center text-xs">
        © 2026 Kementerian ATR/BPN RI — Sistem Peminjaman Buku Tanah
      </p>
    </footer>

  </div>
</div>

<script>
  // ── Init theme sebelum render ──
  const html     = document.documentElement;
  const toggle   = document.getElementById('themeToggle');
  const iconSun  = document.getElementById('icon-sun');
  const iconMoon = document.getElementById('icon-moon');
  const divider  = document.getElementById('divider-topbar');

  function applyTheme(dark) {
    if (dark) {
      html.classList.replace('light', 'dark');
      iconSun.classList.add('hidden');
      iconMoon.classList.remove('hidden');
      toggle.classList.add('dark-on');
      if (divider) divider.style.background = 'rgba(255,255,255,0.08)';
    } else {
      html.classList.replace('dark', 'light');
      iconSun.classList.remove('hidden');
      iconMoon.classList.add('hidden');
      toggle.classList.remove('dark-on');
      if (divider) divider.style.background = 'rgba(0,0,0,0.08)';
    }
  }

  applyTheme(html.classList.contains('dark'));

  toggle?.addEventListener('click', () => {
    const isDark = html.classList.contains('dark');
    applyTheme(!isDark);
    localStorage.setItem('ewarkah-theme', !isDark ? 'dark' : 'light');
  });

  // ── Sidebar toggle ──
  const sidebar       = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');

  function isSidebarHidden() {
    return sidebar.style.width === '0px' || sidebar.style.width === '0';
  }

  function showSidebar() {
    sidebar.style.width    = '256px';
    sidebar.style.minWidth = '256px';
    sidebar.style.overflow = '';
    localStorage.setItem('ewarkah-sidebar', 'visible');
  }

  function hideSidebar() {
    sidebar.style.width    = '0';
    sidebar.style.minWidth = '0';
    sidebar.style.overflow = 'hidden';
    localStorage.setItem('ewarkah-sidebar', 'hidden');
  }

  // Restore state dari localStorage saat load
  if (localStorage.getItem('ewarkah-sidebar') === 'hidden') {
    sidebar.style.transition = 'none';
    hideSidebar();
    requestAnimationFrame(() => sidebar.style.transition = '');
  }

  sidebarToggle?.addEventListener('click', () => {
    isSidebarHidden() ? showSidebar() : hideSidebar();
  });

  // ── User dropdown ──
  const userMenuBtn = document.getElementById('userMenuButton');
  const userMenu    = document.getElementById('userMenu');

  userMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    userMenu.classList.toggle('hidden');
  });
  document.addEventListener('click', () => userMenu?.classList.add('hidden'));
</script>

@stack('scripts')
</body>
</html>