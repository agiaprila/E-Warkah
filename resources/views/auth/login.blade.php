<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Petugas — E-Warkah ATR/BPN</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          navy: '#0d2340',
          gold: '#c9a84c',
          'gold-light': '#e8c97a',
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
  body { font-family: 'DM Sans', sans-serif; }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes pulse-dot {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.35; }
  }
  @keyframes shimmer {
    0%, 100% { opacity: 0.5; }
    50%       { opacity: 1; }
  }
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50%       { transform: translateY(-8px); }
  }

  .animate-fadeup        { animation: fadeUp 0.75s ease both; }
  .animate-fadeup-delay  { animation: fadeUp 0.75s 0.15s ease both; }
  .badge-dot             { animation: pulse-dot 2s infinite; }
  .doc-line              { animation: shimmer 2.5s infinite; }
  .doc-line-delay-1      { animation-delay: 0.3s; }
  .doc-line-delay-2      { animation-delay: 0.6s; }
  .float-card            { animation: float 6s ease-in-out infinite; }

  .login-bg {
    background: linear-gradient(135deg, #0d2340 0%, #1a3a5c 55%, #0a1e33 100%);
    position: relative;
    overflow: hidden;
  }
  .login-bg::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
      linear-gradient(rgba(201,168,76,0.07) 1px, transparent 1px),
      linear-gradient(90deg, rgba(201,168,76,0.07) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none;
  }
  .login-bg::after {
    content: '';
    position: absolute;
    top: -120px; right: -120px;
    width: 650px; height: 650px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,0.11) 0%, transparent 70%);
    pointer-events: none;
  }

  .login-input {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(201,168,76,0.18);
    color: white;
    width: 100%;
    border-radius: 0.75rem;
    padding: 0.75rem 1rem 0.75rem 2.75rem;
    font-size: 0.875rem;
    transition: border-color 0.2s, background 0.2s;
  }
  .login-input::placeholder { color: rgba(255,255,255,0.28); }
  .login-input:focus {
    outline: none;
    border-color: #c9a84c;
    background: rgba(201,168,76,0.06);
  }

  .login-card {
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(201,168,76,0.18);
    box-shadow: 0 24px 80px rgba(0,0,0,0.35), 0 0 0 1px rgba(201,168,76,0.06);
  }
</style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center"
      style="padding: clamp(24px,4vw,60px);">

  <div class="relative z-10 w-full max-w-5xl flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

    <!-- ── Kiri: Branding (desktop only) ── -->
    <div class="flex-1 animate-fadeup hidden lg:block">

      <!-- Logo -->
      <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 no-underline mb-8">
        <div class="rounded-lg flex items-center justify-center font-playfair font-bold text-navy"
             style="background:linear-gradient(135deg,#c9a84c,#e8c97a);width:38px;height:38px;font-size:14px;">EW</div>
        <span class="font-playfair text-xl font-semibold text-white tracking-wide">
          E-<span style="color:#c9a84c;">Warkah</span>
        </span>
      </a>

      <div class="inline-flex items-center gap-2 px-3 py-1.5 border border-gold/25 rounded-full text-xs font-medium uppercase tracking-widest mb-6"
           style="background:rgba(201,168,76,0.08);color:#e8c97a;">
        <span class="badge-dot w-1.5 h-1.5 rounded-full" style="background:#c9a84c;"></span>
        Kantor Pertanahan Morowali
      </div>

      <h1 class="font-playfair font-bold text-white leading-tight mb-4"
          style="font-size:clamp(32px,4vw,52px);letter-spacing:-0.01em;">
        Portal Petugas<br>
        <span style="color:#c9a84c;">E-Warkah</span>
      </h1>

      <p class="text-white/50 text-sm leading-relaxed mb-10 max-w-xs">
        Masuk untuk mengelola peminjaman Buku Tanah, Surat Ukur, dan Warkah secara digital.
      </p>  
    
    </div>

    <!-- ── Kanan: Form ── -->
    <div class="w-full max-w-md animate-fadeup-delay">

      <!-- Logo mobile -->
      <div class="flex flex-col items-center mb-7 lg:hidden">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 no-underline mb-1">
          <div class="rounded-lg flex items-center justify-center font-playfair font-bold text-navy"
               style="background:linear-gradient(135deg,#c9a84c,#e8c97a);width:36px;height:36px;font-size:14px;">EW</div>
          <span class="font-playfair text-lg font-semibold text-white tracking-wide">
            E-<span style="color:#c9a84c;">Warkah</span>
          </span>
        </a>
      </div>

      <div class="login-card rounded-2xl p-8">

        <!-- Card header -->
        <div class="flex items-center gap-3.5 mb-7 pb-6"
             style="border-bottom:1px solid rgba(201,168,76,0.12);">
          <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
               style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);">
            <svg class="w-5 h-5" style="color:#c9a84c;" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>
            </svg>
          </div>
          <div>
            <h2 class="font-playfair font-semibold text-white text-lg leading-tight">Login Petugas</h2>
            <p class="text-xs mt-0.5" style="color:rgba(255,255,255,0.38);">
              Sistem Peminjaman Buku Tanah ATR/BPN
            </p>
          </div>
        </div>

        <!-- Form -->
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
          @csrf

          {{-- Username --}}
          <div>
            <label for="user_name"
                   class="block text-xs font-medium uppercase tracking-widest mb-2"
                   style="color:rgba(255,255,255,0.45);">Username</label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4" style="color:rgba(255,255,255,0.28);"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </span>
              <input id="user_name" name="user_name" type="text"
                     value="{{ old('user_name') }}"
                     placeholder="Masukkan username"
                     required autofocus
                     class="login-input {{ $errors->has('user_name') ? 'border-red-400/50' : '' }}">
            </div>
            @error('user_name')
              <p class="mt-1.5 text-xs flex items-center gap-1.5" style="color:#f87171;">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
              </p>
            @enderror
          </div>

          {{-- Password --}}
          <div>
            <label for="password"
                   class="block text-xs font-medium uppercase tracking-widest mb-2"
                   style="color:rgba(255,255,255,0.45);">Password</label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4" style="color:rgba(255,255,255,0.28);"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </span>
              <input id="password" name="password" type="password"
                     placeholder="Masukkan password"
                     required
                     class="login-input">
            </div>
          </div>

          {{-- Error session --}}
          @if(session('error'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm"
                 style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#fca5a5;">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
              </svg>
              {{ session('error') }}
            </div>
          @endif

          {{-- Submit --}}
          <button type="submit"
                  class="w-full flex justify-center items-center gap-2.5 py-3.5 rounded-xl text-sm font-medium text-navy transition-all duration-200 hover:-translate-y-0.5"
                  style="background:linear-gradient(135deg,#c9a84c,#e8c97a);box-shadow:0 4px 20px rgba(201,168,76,0.28);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Masuk ke Sistem
          </button>
        </form>

        <!-- Back -->
        <div class="text-center mt-6 pt-5"
             style="border-top:1px solid rgba(255,255,255,0.06);">
          <a href="{{ route('landing') }}"
             class="inline-flex items-center gap-1.5 text-xs no-underline transition-colors"
             style="color:rgba(255,255,255,0.32);"
             onmouseover="this.style.color='#c9a84c'"
             onmouseout="this.style.color='rgba(255,255,255,0.32)'">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke halaman utama
          </a>
        </div>

      </div>

      <p class="text-center text-xs mt-5" style="color:rgba(255,255,255,0.18);">
        © 2026 Kementerian ATR/BPN RI. Hak Cipta Dilindungi.
      </p>
    </div>

  </div>

</body>
</html>