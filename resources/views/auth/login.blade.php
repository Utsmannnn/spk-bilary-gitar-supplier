<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — SPK Bilary Gitar</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-bilary.jpg') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'canvas': '#F6F5F2',
            'portal-canvas': '#F8FAFC',
            'surface': '#FFFFFF',
            'on-surface': '#2D1605',
            'on-surface-muted': '#635D5B',
            'surface-subtle': '#F8EFEB',
            'badge-surface': '#F1F5F9',
            'on-badge': '#334155',
            'notice-surface': '#FEF9F2',
            'notice-border': '#D97706',
            'amber-accent': '#B45309',
            'primary': '#4A2E1B',
            'primary-hover': '#3C2D24',
            'on-primary': '#FFFFFF',
            'emerald-action': '#047857',
            'emerald-action-hover': '#065F46',
            'border-subtle': '#E5E2DC',
            'split-border': '#E5E0D8',
            'page-warm': '#F3F1ED',
            'warm-cream': '#FAF7F2',
            'portal-border': '#E2E8F0',
            'slate-ink': '#0F172A',
            'slate-muted': '#64748B',
            'cost-surface': '#FEF2F2',
            'cost-text': '#B91C1C',
            'benefit-surface': '#ECFDF5',
            'benefit-text': '#047857',
            'outline': '#968F8C',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'lg': '8px',
            'xl': '12px',
            '2xl': '16px',
            'full': '9999px',
          },
          spacing: {
            'xs': '4px',
            'sm': '8px',
            'md': '16px',
            'lg': '24px',
            'xl': '32px',
            '2xl': '48px',
          },
          fontFamily: {
            'headline': ['"Mona Sans"', 'sans-serif'],
            'title': ['"Commissioner"', 'sans-serif'],
            'body': ['"Commissioner"', 'sans-serif'],
            'label': ['"Commissioner"', 'sans-serif'],
            'mono': ['"Reddit Mono"', 'monospace'],
          },
          fontSize: {
            'headline-md': ['22px', { lineHeight: '28px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '-0.1px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
            'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '200ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Mona+Sans:wght@500;600;700&family=Reddit+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-page-warm text-on-surface font-body antialiased">

  <main class="relative min-h-screen w-full bg-page-warm flex items-center justify-center px-md py-xl overflow-hidden">

    <!-- Subtle Geometric Acoustic-Line Watermark (Top-Left) -->
    <svg class="pointer-events-none absolute top-0 left-0 w-96 h-96 text-split-border" viewBox="0 0 384 384" fill="none" aria-hidden="true">
      <circle cx="48" cy="48" r="140" stroke="currentColor" stroke-width="1"></circle>
      <circle cx="48" cy="48" r="196" stroke="currentColor" stroke-width="1"></circle>
      <circle cx="48" cy="48" r="252" stroke="currentColor" stroke-width="1"></circle>
      <line x1="0" y1="96" x2="384" y2="96" stroke="currentColor" stroke-width="0.75"></line>
      <line x1="0" y1="112" x2="384" y2="112" stroke="currentColor" stroke-width="0.75"></line>
      <line x1="0" y1="128" x2="384" y2="128" stroke="currentColor" stroke-width="0.75"></line>
    </svg>

    <!-- Centered Split-Card Container (max-width 920px, 50/50) -->
    <article class="relative z-10 w-full max-w-[920px] rounded-2xl border border-split-border bg-surface overflow-hidden grid grid-cols-1 md:grid-cols-2" style="box-shadow: 0 12px 32px -8px rgba(45, 22, 5, 0.08), 0 2px 6px -1px rgba(45, 22, 5, 0.04);">

      <!-- Left Column: Warm Cream (#FAF7F2) -->
      <section class="bg-warm-cream border-b md:border-b-0 md:border-r border-split-border p-xl md:p-2xl flex flex-col justify-between gap-xl">
        <!-- Top Brand Row -->
        <header class="flex flex-wrap items-center gap-sm">
          <div class="w-11 h-11 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0 overflow-hidden border border-split-border" role="img" aria-label="Logo Bilary Gitar">
            <img src="{{ asset('images/logo-bilary.jpg') }}" alt="Logo Bilary Gitar" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="hidden w-full h-full items-center justify-center">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="14" r="6" stroke="currentColor" stroke-width="1.75"></circle>
                <circle cx="12" cy="14" r="2.25" stroke="currentColor" stroke-width="1.5"></circle>
                <path d="M12 3V8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"></path>
                <path d="M9.5 4.5H14.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"></path>
              </svg>
            </div>
          </div>
          <span class="font-headline text-title-lg text-on-surface">Bilary Gitar</span>
          <span class="bg-surface border border-split-border text-on-surface-muted font-label text-label-sm px-sm py-xs rounded-full">Sistem Pengadaan</span>
        </header>

        <!-- Middle Headline & Description -->
        <div class="flex flex-col gap-sm">
          <h1 class="font-headline text-headline-md text-on-surface text-balance">Sistem Pendukung Keputusan Pemilihan Supplier</h1>
          <p class="font-body text-body-md text-on-surface-muted text-pretty">Platform evaluasi dan pemeringkatan supplier bahan baku gitar menggunakan metode SMART.</p>
        </div>

        <!-- Bottom Info Rows -->
        <div class="flex flex-col gap-md pt-md border-t border-split-border">
          <div class="flex items-start gap-sm">
            <span class="material-symbols-outlined text-title-lg text-notice-border shrink-0 mt-xs" aria-hidden="true">edit_note</span>
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Pencatatan Barang Masuk</span>
              <span class="font-body text-body-sm text-on-surface-muted text-pretty">Input setiap kedatangan barang dan jumlah pasokan (pcs).</span>
            </div>
          </div>

          <div class="flex items-start gap-sm">
            <span class="material-symbols-outlined text-title-lg text-notice-border shrink-0 mt-xs" aria-hidden="true">analytics</span>
            <div class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Evaluasi Periodik (SMART)</span>
              <span class="font-body text-body-sm text-on-surface-muted text-pretty">Rekap mingguan atau bulanan untuk menentukan prioritas supplier.</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Right Column: Crisp White (#FFFFFF) -->
      <section class="bg-surface p-xl md:p-2xl flex flex-col justify-between gap-lg">
        <div class="flex flex-col gap-lg">
          <header class="flex flex-col gap-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Selamat Datang</h2>
            <p class="font-body text-body-sm text-on-surface-muted text-pretty">Silakan masuk menggunakan akun karyawan atau admin Anda.</p>
          </header>

          @if($errors->any())
            <div role="alert" class="flex items-center gap-sm rounded-lg border border-cost-text/20 bg-cost-surface px-md py-sm text-cost-text font-body text-body-sm">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form class="flex flex-col gap-md" action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- Email Field -->
            <label class="w-full flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Email</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-lg text-on-surface-muted absolute left-md pointer-events-none" aria-hidden="true">mail</span>
                <input id="email-input" name="email" type="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required autofocus placeholder="nama@bilarygitar.com" class="w-full rounded-lg bg-surface border border-split-border pl-2xl pr-md py-sm min-h-11 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
              </div>
            </label>

            <!-- Password Field -->
            <label class="w-full flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-lg text-on-surface-muted absolute left-md pointer-events-none" aria-hidden="true">lock</span>
                <input id="password-input" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi" class="w-full rounded-lg bg-surface border border-split-border pl-2xl pr-2xl py-sm min-h-11 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" class="cursor-pointer absolute right-sm inline-flex items-center justify-center rounded-sm p-xs text-on-surface-muted transition-colors duration-state-change ease-state-change hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                  <span id="toggle-password-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                </button>
              </div>
            </label>

            <!-- Submit Button -->
            <button type="submit" class="cursor-pointer w-full mt-xs inline-flex items-center justify-center rounded-lg bg-primary px-lg min-h-11 text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
              <span>Masuk ke Sistem</span>
            </button>
          </form>
        </div>

        <!-- Form Footer -->
        <footer class="pt-md border-t border-split-border text-center">
          <p class="font-body text-body-sm text-on-surface-muted">Divisi Pengadaan &amp; Produksi — Bilary Gitar</p>
        </footer>
      </section>

    </article>

  </main>

  <script>
    (function () {
      var passwordInput = document.getElementById('password-input');
      var toggleButton = document.getElementById('toggle-password');
      var toggleIcon = document.getElementById('toggle-password-icon');

      if (!passwordInput || !toggleButton || !toggleIcon) return;

      toggleButton.addEventListener('click', function () {
        var isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
        toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        toggleButton.setAttribute(
          'aria-label',
          isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
      });
    })();
  </script>

</body>
</html>