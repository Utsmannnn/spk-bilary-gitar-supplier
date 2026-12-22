<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPK Bilary Gitar — Evaluasi Supplier Periodik (Metode SMART)</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-bilary.jpg') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'canvas': '#F8FAFC',
            'surface': '#FFFFFF',
            'surface-subtle': '#F1F5F9',
            'on-surface': '#0F172A',
            'on-surface-muted': '#475569',
            'border': '#E2E8F0',
            'walnut-brown': '#4A2E1B',
            'on-walnut-brown': '#FFFFFF',
            'walnut-tint': '#F5EFEA',
            'on-walnut-tint': '#4A2E1B',
            'emerald-green': '#047857',
            'on-emerald-green': '#FFFFFF',
            'emerald-container': '#ECFDF5',
            'on-emerald-container': '#065F46',
            'amber-notice': '#D97706',
            'notice-surface': '#FEF9F2',
            'on-notice-surface': '#6E3900',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
            'error-container': '#FFEDEA',
            'on-error-container': '#93000A',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '6px',
            'md': '8px',
            'lg': '12px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '12px',
            'gutter-lg': '16px',
            'gutter-xl': '24px',
            'section': '32px',
            'page-margin': '24px',
          },
          fontFamily: {
            'headline': ['"Libre Franklin"', 'sans-serif'],
            'title': ['"Libre Franklin"', 'sans-serif'],
            'body': ['"Source Sans 3"', 'sans-serif'],
            'label': ['"Source Sans 3"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          },
          fontSize: {
            'headline-lg': ['22px', { lineHeight: '28px', letterSpacing: '-0.2px', fontWeight: '700' }],
            'headline-md': ['18px', { lineHeight: '24px', letterSpacing: '-0.1px', fontWeight: '600' }],
            'title-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
            'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '100ms',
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
  <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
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
<body class="bg-canvas text-on-surface font-body min-h-screen flex flex-col">

  <!-- Top Navigation Bar -->
  <header class="sticky top-0 z-30 bg-surface border-b border-border">
    <div class="max-w-[1100px] mx-auto px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-lg">
      <a href="{{ route('spk.index', ['step' => 2]) }}" class="flex items-center gap-gutter-md">
        <div class="w-9 h-9 rounded bg-walnut-brown text-on-walnut-brown flex items-center justify-center shrink-0 overflow-hidden border border-border">
          <img src="{{ asset('images/logo-bilary.jpg') }}" alt="Logo Bilary Gitar" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
          <span class="hidden font-headline text-title-md">BG</span>
        </div>
        <div class="flex flex-wrap items-baseline gap-gutter-sm">
          <span class="font-headline text-headline-md text-on-surface">Bilary Gitar</span>
          <span class="font-body text-body-sm text-on-surface-muted">Evaluasi Supplier (SMART)</span>
        </div>
      </a>

      <div class="flex flex-wrap items-center gap-gutter-sm">
        <span class="hidden sm:inline font-body text-body-sm text-on-surface-muted mr-gutter-xs">{{ auth()->user()->name }}</span>
        @php
          $laporanParams = $evaluatedPeriod ? [
            'periode_tipe' => $evaluatedPeriod['tipe'],
            'start_date' => $evaluatedPeriod['start'],
            'end_date' => $evaluatedPeriod['end'],
          ] : [];
        @endphp
        <a href="{{ route('spk.laporan', $laporanParams) }}" target="_blank" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-surface border border-border text-on-surface hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-walnut-brown transition-colors duration-state-change shrink-0">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted" aria-hidden="true">print</span>
          <span class="font-label text-label-lg">Cetak Laporan</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-surface border border-border text-on-surface-muted hover:text-on-surface hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-walnut-brown transition-colors duration-state-change cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
            <span class="font-label text-label-lg">Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Main Linear Stepper Navigation -->
  <nav aria-label="Tahapan Evaluasi Supplier" class="bg-surface border-b border-border">
    <div class="max-w-[1100px] mx-auto px-page-margin">
      <ol class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm">
        @php
          $steps = [
            1 => 'Data Supplier',
            2 => 'Catat Barang Masuk',
            3 => 'Rekap & Hitung',
            4 => 'Hasil Peringkat',
          ];
        @endphp
        @foreach($steps as $num => $label)
          @php $isActive = ($step === $num); @endphp
          <li>
            <a href="{{ route('spk.index', ['step' => $num]) }}"
               @if($isActive) aria-current="step" @endif
               class="flex items-center gap-gutter-sm py-gutter-md border-b-2 transition-colors duration-state-change {{ $isActive ? 'border-walnut-brown text-walnut-brown' : 'border-transparent text-on-surface-muted hover:text-on-surface' }}">
              <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 font-label text-label-md {{ $isActive ? 'bg-walnut-brown text-on-walnut-brown' : 'bg-surface-subtle border border-border text-on-surface-muted' }}">{{ $num }}</span>
              <span class="font-label text-label-lg whitespace-nowrap">{{ $num }}. {{ $label }}</span>
            </a>
          </li>
        @endforeach
      </ol>
    </div>
  </nav>

  <!-- Active Content Area -->
  <main class="flex-1 w-full max-w-[1100px] mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-xl">

    <!-- Flash Notifications -->
    @if(session('success'))
      <div role="status" class="bg-emerald-container border border-emerald-green/30 rounded-md px-gutter-lg py-gutter-md flex items-center gap-gutter-md text-on-emerald-container">
        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
        <p class="font-body text-body-md">{{ session('success') }}</p>
      </div>
    @endif

    @if($errors->any())
      <div role="alert" class="bg-error-container border border-error/30 rounded-md px-gutter-lg py-gutter-md flex items-center gap-gutter-md text-on-error-container">
        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
        <p class="font-body text-body-md">{{ $errors->first() }}</p>
      </div>
    @endif

    {{-- ================================================================== --}}
    {{-- LANGKAH 1: MASTER DATA SUPPLIER                                     --}}
    {{-- ================================================================== --}}
    @if($step === 1)
      <div role="note" class="bg-notice-surface border border-border border-l-4 border-l-amber-notice rounded-md px-gutter-lg py-gutter-md flex items-center gap-gutter-md">
        <span class="material-symbols-outlined text-[20px] text-amber-notice shrink-0" aria-hidden="true">info</span>
        <p class="font-body text-body-md text-on-notice-surface">
          Daftarkan daftar luthier atau toko supplier yang bekerja sama dengan Bilary Gitar. Data ini cukup diisi sekali atau saat ada supplier baru.
        </p>
      </div>

      <article class="bg-surface border border-border rounded-lg p-gutter-xl">
        <header class="mb-gutter-lg pb-gutter-md border-b border-border">
          <h1 class="font-headline text-headline-md text-on-surface">Tambah Supplier Baru</h1>
        </header>

        <form action="{{ route('spk.supplier.store') }}" method="POST" class="flex flex-col gap-gutter-lg">
          @csrf
          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Kode</span>
              <input name="kode" type="text" value="{{ old('kode', $nextKode) }}" required maxlength="20" placeholder="A1" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-mono text-mono-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
            </label>

            <label class="md:col-span-5 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Nama Supplier / Luthier</span>
              <input name="nama_supplier" type="text" value="{{ old('nama_supplier') }}" required placeholder="Contoh: Gitar Cak Bi" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
            </label>

            <label class="md:col-span-5 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Lokasi / Keterangan (Opsional)</span>
              <input name="keterangan" type="text" value="{{ old('keterangan') }}" placeholder="Contoh: Bantul, Yogyakarta" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
            </label>
          </div>

          <div class="flex items-center justify-end">
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm rounded bg-emerald-green text-on-emerald-green hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-green cursor-pointer transition-opacity">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span class="font-label text-label-lg">Tambah Supplier</span>
            </button>
          </div>
        </form>
      </article>

      <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-wrap items-center justify-between gap-gutter-md">
          <h2 class="font-headline text-headline-md text-on-surface">Daftar Supplier Terdaftar</h2>
          <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-surface-subtle border border-border text-on-surface-muted font-label text-label-md tabular-nums">
            {{ $alternatifs->count() }} supplier
          </span>
        </header>

        <div class="border border-border rounded-md overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-subtle border-b border-border">
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted">Kode</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted">Nama Supplier</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted">Lokasi / Keterangan</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Total Kiriman</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border bg-surface">
              @forelse($alternatifs as $alt)
                <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                  <td class="px-gutter-lg py-gutter-md font-mono text-mono-md text-on-surface whitespace-nowrap">{{ $alt->kode }}</td>
                  <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface font-medium">{{ $alt->display_name }}</td>
                  <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-muted">{{ ($hasKeterangan && $alt->keterangan) ? $alt->keterangan : '-' }}</td>
                  <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">{{ $alt->jumlah_transaksi }}x</td>
                  <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                    <button type="button"
                            class="btn-edit-supplier inline-flex items-center justify-center p-gutter-sm rounded text-on-surface-muted hover:text-walnut-brown hover:bg-walnut-tint cursor-pointer transition-colors"
                            aria-label="Edit supplier {{ $alt->kode }}"
                            data-action="{{ route('spk.supplier.update', $alt->id) }}"
                            data-kode="{{ $alt->kode }}"
                            data-nama="{{ $alt->display_name }}"
                            data-keterangan="{{ $hasKeterangan ? ($alt->keterangan ?? '') : '' }}">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                    </button>
                    <button type="button"
                            class="btn-delete-supplier inline-flex items-center justify-center p-gutter-sm rounded text-on-surface-muted hover:text-error hover:bg-error-container cursor-pointer transition-colors"
                            aria-label="Hapus supplier {{ $alt->kode }}"
                            data-action="{{ route('spk.supplier.destroy', $alt->id) }}"
                            data-label="{{ $alt->kode }} — {{ $alt->display_name }}">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="px-gutter-lg py-section text-center font-body text-body-md text-on-surface-muted">
                    Belum ada supplier terdaftar. Silakan tambahkan supplier pertama melalui formulir di atas.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <footer class="flex items-center justify-end pt-gutter-xs">
          <a href="{{ route('spk.index', ['step' => 2]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-walnut-brown hover:underline rounded px-gutter-sm py-gutter-xs">
            <span>Lanjut ke Langkah 2: Catat Barang Masuk →</span>
          </a>
        </footer>
      </article>
    @endif

    {{-- ================================================================== --}}
    {{-- LANGKAH 2: CATAT BARANG MASUK (HARIAN)                              --}}
    {{-- ================================================================== --}}
    @if($step === 2)
      <div role="note" class="bg-notice-surface border border-border border-l-4 border-l-amber-notice rounded-md px-gutter-lg py-gutter-md flex items-center gap-gutter-md">
        <span class="material-symbols-outlined text-[20px] text-amber-notice shrink-0" aria-hidden="true">info</span>
        <p class="font-body text-body-md text-on-notice-surface text-pretty">
          Catat setiap pengiriman barang dari supplier di sini. Hasil peringkat tidak langsung berubah — evaluasi akan dihitung secara akumulasi mingguan atau bulanan pada Langkah 3.
        </p>
      </div>

      <article class="bg-surface border border-border rounded-lg p-gutter-xl">
        <header class="mb-gutter-lg pb-gutter-md border-b border-border flex flex-wrap items-center justify-between gap-gutter-sm">
          <h1 class="font-headline text-headline-md text-on-surface">Form Pencatatan Pengiriman</h1>
          @if($alternatifs->isEmpty())
            <a href="{{ route('spk.index', ['step' => 1]) }}" class="font-label text-label-md text-amber-notice hover:underline">
              + Tambahkan supplier di Langkah 1 dahulu
            </a>
          @endif
        </header>

        <form action="{{ route('spk.pengiriman.store') }}" method="POST" class="flex flex-col gap-gutter-xl">
          @csrf
          <input type="hidden" name="current_filter" value="{{ $filter }}">

          <!-- Top Row (3 columns) -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Tanggal Datang</span>
              <input name="tanggal_kirim" type="date" value="{{ old('tanggal_kirim', $today) }}" required class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none tabular-nums">
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Pilih Supplier</span>
              <select name="alternatif_id" required {{ $alternatifs->isEmpty() ? 'disabled' : '' }} class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none disabled:bg-surface-subtle">
                <option value="">-- Pilih supplier --</option>
                @foreach($alternatifs as $alt)
                  <option value="{{ $alt->id }}" @selected(old('alternatif_id') == $alt->id)>{{ $alt->kode }} — {{ $alt->display_name }}</option>
                @endforeach
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Catatan Singkat</span>
              <input name="catatan" type="text" value="{{ old('catatan') }}" placeholder="Opsional, mis. Kayu mahoni grade A" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
            </label>
          </div>

          <!-- Bottom Row (5 columns) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-lg">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Lama Pengiriman</span>
              <input name="lama_kirim" type="number" step="any" min="0.5" max="365" value="{{ old('lama_kirim') }}" required placeholder="Mis. 2" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none tabular-nums">
              <span class="font-label text-label-sm text-on-surface-muted">Hari (Cost)</span>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Kualitas Material</span>
              <select name="kualitas" required class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
                <option value="5" @selected(old('kualitas') == '5')>5 — Sangat Baik</option>
                <option value="4" @selected(old('kualitas', '4') == '4')>4 — Baik</option>
                <option value="3" @selected(old('kualitas') == '3')>3 — Cukup</option>
                <option value="2" @selected(old('kualitas') == '2')>2 — Kurang</option>
                <option value="1" @selected(old('kualitas') == '1')>1 — Buruk</option>
              </select>
              <span class="font-label text-label-sm text-on-surface-muted">Skala 1–5 (Benefit)</span>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Harga Komponen</span>
              <input name="harga" type="number" min="1" step="1" value="{{ old('harga') }}" required placeholder="Mis. 145000" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none tabular-nums">
              <span class="font-label text-label-sm text-on-surface-muted">Rupiah / unit (Cost)</span>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Garansi &amp; Retur</span>
              <select name="garansi" required class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
                <option value="5" @selected(old('garansi') == '5')>5 — Sangat Baik</option>
                <option value="4" @selected(old('garansi', '4') == '4')>4 — Baik</option>
                <option value="3" @selected(old('garansi') == '3')>3 — Cukup</option>
                <option value="2" @selected(old('garansi') == '2')>2 — Kurang</option>
                <option value="1" @selected(old('garansi') == '1')>1 — Buruk</option>
              </select>
              <span class="font-label text-label-sm text-on-surface-muted">Skala 1–5 (Benefit)</span>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface">Kapasitas Pasokan</span>
              <input name="kapasitas_pcs" type="number" min="1" step="1" value="{{ old('kapasitas_pcs') }}" required placeholder="Mis. 50" class="w-full rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none tabular-nums">
              <span class="font-label text-label-sm text-on-surface-muted">Jumlah dalam pcs (Benefit)</span>
            </label>
          </div>

          <div class="pt-gutter-sm flex items-center justify-end">
            <button type="submit" {{ $alternatifs->isEmpty() ? 'disabled' : '' }} class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm rounded bg-emerald-green text-on-emerald-green hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-green transition-opacity cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>
              <span class="font-label text-label-lg">Simpan Transaksi</span>
            </button>
          </div>
        </form>
      </article>

      <!-- Card 2: Riwayat Pengiriman Tercatat -->
      <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Riwayat Pengiriman Tercatat</h2>
            <span class="font-body text-body-sm text-on-surface-muted">Menampilkan: {{ $filterLabel }}</span>
          </div>

          <div class="flex flex-wrap items-center gap-gutter-md">
            <div role="group" aria-label="Filter periode" class="inline-flex items-center rounded bg-surface-subtle p-gutter-xs border border-border gap-gutter-xs">
              <a href="{{ route('spk.index', ['step' => 2, 'filter' => 'minggu']) }}" class="px-gutter-md py-gutter-xs rounded-sm font-label text-label-md transition-colors {{ $filter === 'minggu' ? 'bg-surface text-on-surface border border-border' : 'text-on-surface-muted hover:text-on-surface border border-transparent' }}">
                Minggu Ini ({{ $countMinggu }})
              </a>
              <a href="{{ route('spk.index', ['step' => 2, 'filter' => 'bulan']) }}" class="px-gutter-md py-gutter-xs rounded-sm font-label text-label-md transition-colors {{ $filter === 'bulan' ? 'bg-surface text-on-surface border border-border' : 'text-on-surface-muted hover:text-on-surface border border-transparent' }}">
                Bulan Ini ({{ $countBulan }})
              </a>
              <a href="{{ route('spk.index', ['step' => 2, 'filter' => 'semua']) }}" class="px-gutter-md py-gutter-xs rounded-sm font-label text-label-md transition-colors {{ $filter === 'semua' ? 'bg-surface text-on-surface border border-border' : 'text-on-surface-muted hover:text-on-surface border border-transparent' }}">
                Semua ({{ $countSemua }})
              </a>
            </div>

            <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-surface-subtle border border-border text-on-surface-muted font-label text-label-md tabular-nums">
              {{ $riwayats->count() }} transaksi
            </span>
          </div>
        </header>

        <div class="border border-border rounded-md overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-subtle border-b border-border">
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Tanggal</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Supplier</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Kirim (Hari)</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-center whitespace-nowrap">Kualitas</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Harga (Rp)</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-center whitespace-nowrap">Garansi</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Jumlah (pcs)</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Status</th>
                <th scope="col" class="px-gutter-md py-gutter-md text-right"><span class="sr-only">Hapus</span></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border bg-surface">
              @forelse($riwayats as $r)
                @php
                  $altName = $r->alternatif ? ($r->alternatif->kode . ' — ' . ($r->alternatif->{$nameCol} ?? $r->alternatif->nama ?? '')) : '-';
                @endphp
                <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                  <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface tabular-nums whitespace-nowrap">
                    {{ \App\Services\SmartService::formatTanggalIndo($r->tanggal_kirim) }}
                  </td>
                  <td class="px-gutter-lg py-gutter-md">
                    <div class="font-body text-body-md text-on-surface font-medium whitespace-nowrap">{{ $altName }}</div>
                    @if($r->catatan)
                      <div class="font-body text-body-sm text-on-surface-muted">{{ $r->catatan }}</div>
                    @endif
                  </td>
                  <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums">{{ \App\Services\SmartService::formatAngka($r->lama_kirim) }}</td>
                  <td class="px-gutter-md py-gutter-md text-center font-mono text-mono-md text-on-surface tabular-nums">{{ $r->kualitas }}</td>
                  <td class="px-gutter-lg py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">{{ number_format($r->harga, 0, ',', '.') }}</td>
                  <td class="px-gutter-md py-gutter-md text-center font-mono text-mono-md text-on-surface tabular-nums">{{ $r->garansi }}</td>
                  <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">{{ number_format($r->kapasitas_pcs, 0, ',', '.') }} pcs</td>
                  <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                    @if($r->status_rekap === 'direkap')
                      <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-emerald-container text-on-emerald-container border border-emerald-green/30 font-label text-label-sm">Direkap</span>
                    @else
                      <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-notice-surface text-on-notice-surface border border-amber-notice font-label text-label-sm">Menunggu Rekap</span>
                    @endif
                  </td>
                  <td class="px-gutter-md py-gutter-md text-right">
                    <button type="button"
                            class="btn-delete-pengiriman inline-flex items-center justify-center p-gutter-sm rounded text-on-surface-muted hover:text-error hover:bg-error-container cursor-pointer transition-colors"
                            aria-label="Hapus transaksi {{ $altName }}"
                            data-action="{{ route('spk.pengiriman.destroy', $r->id) }}"
                            data-label="{{ $altName }} ({{ \App\Services\SmartService::formatTanggalIndo($r->tanggal_kirim) }})">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="px-gutter-lg py-section text-center font-body text-body-md text-on-surface-muted">
                    Belum ada transaksi pengiriman pada filter ini.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <footer class="flex items-center justify-end pt-gutter-xs">
          <a href="{{ route('spk.index', ['step' => 3]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-walnut-brown hover:underline rounded px-gutter-sm py-gutter-xs">
            <span>Lanjut ke Langkah 3: Rekap &amp; Hitung →</span>
          </a>
        </footer>
      </article>
    @endif

    {{-- ================================================================== --}}
    {{-- LANGKAH 3: REKAP PERIODE & PENGATURAN BOBOT                         --}}
    {{-- ================================================================== --}}
    @if($step === 3)
      <!-- Card 1: Pilih Periode Evaluasi -->
      <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-wrap items-center justify-between gap-gutter-md border-b border-border pb-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-md text-on-surface">1. Pilih Periode Akumulasi</h1>
            <p class="font-body text-body-sm text-on-surface-muted">Tentukan rentang mingguan atau bulanan yang akan direkap untuk pemeringkatan supplier.</p>
          </div>
          <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-walnut-tint text-on-walnut-tint font-label text-label-md">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_month</span>
            <span>{{ $periode['label'] }}</span>
          </span>
        </header>

        <form action="{{ route('spk.index') }}" method="GET" class="flex flex-col gap-gutter-lg">
          <input type="hidden" name="step" value="3">
          <input type="hidden" id="periode-tipe-input" name="periode_tipe" value="{{ $periode['tipe'] }}">

          <div class="flex flex-wrap items-center gap-gutter-sm">
            @foreach(['minggu' => 'Mingguan', 'bulan' => 'Bulanan', 'rentang' => 'Rentang Tanggal'] as $modeKey => $modeLabel)
              <button type="button" data-mode="{{ $modeKey }}" class="btn-periode-mode px-gutter-md py-gutter-xs rounded border font-label text-label-md cursor-pointer transition-colors {{ $periode['tipe'] === $modeKey ? 'bg-walnut-brown text-on-walnut-brown border-walnut-brown' : 'bg-surface text-on-surface-muted border-border hover:bg-surface-subtle' }}">
                {{ $modeLabel }}
              </button>
            @endforeach
          </div>

          <div class="flex flex-wrap items-end gap-gutter-lg">
            <!-- Mingguan -->
            <div id="mode-minggu" class="flex flex-wrap items-end gap-gutter-md {{ $periode['tipe'] !== 'minggu' ? 'hidden' : '' }}">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Pilih Tanggal dalam Minggu (otomatis Senin–Minggu)</span>
                <input type="date" name="anchor_date" value="{{ $periode['anchor_date'] }}" class="rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
              </label>
              <div class="flex items-center gap-gutter-sm pb-gutter-xs">
                <a href="{{ route('spk.index', ['step' => 3, 'periode_tipe' => 'minggu', 'anchor_date' => $today]) }}" class="font-label text-label-md text-walnut-brown hover:underline">Minggu Ini</a>
                <span class="text-border">|</span>
                <a href="{{ route('spk.index', ['step' => 3, 'periode_tipe' => 'minggu', 'anchor_date' => $lastWeekAnchor]) }}" class="font-label text-label-md text-walnut-brown hover:underline">Minggu Lalu</a>
              </div>
            </div>

            <!-- Bulanan -->
            <div id="mode-bulan" class="flex flex-wrap items-end gap-gutter-md {{ $periode['tipe'] !== 'bulan' ? 'hidden' : '' }}">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Bulan</span>
                <select name="bulan" class="rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
                  @foreach($daftarBulan as $numBln => $namaBln)
                    <option value="{{ $numBln }}" @selected($periode['bulan'] == $numBln)>{{ $namaBln }}</option>
                  @endforeach
                </select>
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Tahun</span>
                <select name="tahun" class="rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
                  @for($th = 2024; $th <= 2028; $th++)
                    <option value="{{ $th }}" @selected($periode['tahun'] == $th)>{{ $th }}</option>
                  @endfor
                </select>
              </label>
            </div>

            <!-- Rentang Khusus -->
            <div id="mode-rentang" class="flex flex-wrap items-end gap-gutter-md {{ $periode['tipe'] !== 'rentang' ? 'hidden' : '' }}">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Dari Tanggal</span>
                <input type="date" name="start_date" value="{{ $periode['start'] }}" class="rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Sampai Tanggal</span>
                <input type="date" name="end_date" value="{{ $periode['end'] }}" class="rounded border border-border bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
              </label>
            </div>

            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded border border-border bg-surface-subtle text-on-surface hover:bg-border/60 font-label text-label-lg cursor-pointer transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
              <span>Tampilkan Rekap</span>
            </button>
          </div>
        </form>
      </article>

      <!-- Card 2: Tabel Akumulasi Pengiriman -->
      <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">2. Pratinjau Akumulasi Data Supplier</h2>
            <p class="font-body text-body-sm text-on-surface-muted">
              Ditemukan <strong>{{ $hasilRekap['totalTransaksi'] }} pengiriman</strong> dari <strong>{{ count($hasilRekap['rekap']) }} supplier</strong> pada periode {{ $periode['label'] }}.
            </p>
          </div>
        </header>

        <div class="border border-border rounded-md overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-subtle border-b border-border">
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Supplier</th>
                <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-center whitespace-nowrap">Frekuensi</th>
                @foreach($hasilRekap['kriterias'] as $k)
                  @php $cfg = $hasilRekap['meta'][$k->kode] ?? ['agg_label' => 'Avg', 'satuan' => '']; @endphp
                  <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">
                    <div>{{ $k->kode }} ({{ $cfg['satuan'] }})</div>
                    <div class="font-normal text-[11px] text-on-surface-muted/80">{{ $cfg['agg_label'] }}</div>
                  </th>
                @endforeach
              </tr>
            </thead>
            <tbody class="divide-y divide-border bg-surface">
              @forelse($hasilRekap['rekap'] as $row)
                <tr class="hover:bg-surface-subtle">
                  <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface font-medium whitespace-nowrap">{{ $row['kode'] }} — {{ $row['nama'] }}</td>
                  <td class="px-gutter-md py-gutter-md text-center font-mono text-mono-md text-on-surface-muted tabular-nums whitespace-nowrap">{{ $row['jumlah_kirim'] }}x kirim</td>
                  @foreach($hasilRekap['kriterias'] as $k)
                    @php $val = $row['nilai'][$k->id] ?? 0; @endphp
                    <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">
                      @if($k->kode === 'C3')
                        {{ number_format($val, 0, ',', '.') }}
                      @elseif($k->kode === 'C5')
                        {{ number_format($val, 0, ',', '.') }} pcs
                      @else
                        {{ \App\Services\SmartService::formatAngka($val, 2) }}
                      @endif
                    </td>
                  @endforeach
                </tr>
              @empty
                <tr>
                  <td colspan="{{ 2 + $hasilRekap['kriterias']->count() }}" class="px-gutter-lg py-section text-center font-body text-body-md text-on-surface-muted">
                    Belum ada transaksi pengiriman pada periode {{ $periode['label'] }}. Silakan ubah filter periode atau catat barang masuk di Langkah 2.
                  </td>
                </tr>
              @endforelse
            </tbody>
            @if(!empty($hasilRekap['rekap']))
              <tfoot>
                <tr class="bg-surface-subtle border-t border-border">
                  <td colspan="2" class="px-gutter-lg py-gutter-sm font-label text-label-md text-on-surface-muted">Nilai Maksimum (Cmax)</td>
                  @foreach($hasilRekap['kriterias'] as $k)
                    @php $mx = $hasilRekap['cmax'][$k->id] ?? 0; @endphp
                    <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">
                      @if($k->kode === 'C3')
                        {{ number_format($mx, 0, ',', '.') }}
                      @elseif($k->kode === 'C5')
                        {{ number_format($mx, 0, ',', '.') }} pcs
                      @else
                        {{ \App\Services\SmartService::formatAngka($mx, 2) }}
                      @endif
                    </td>
                  @endforeach
                </tr>
                <tr class="bg-surface-subtle border-t border-border">
                  <td colspan="2" class="px-gutter-lg py-gutter-sm font-label text-label-md text-on-surface-muted">Nilai Minimum (Cmin)</td>
                  @foreach($hasilRekap['kriterias'] as $k)
                    @php $mn = $hasilRekap['cmin'][$k->id] ?? 0; @endphp
                    <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">
                      @if($k->kode === 'C3')
                        {{ number_format($mn, 0, ',', '.') }}
                      @elseif($k->kode === 'C5')
                        {{ number_format($mn, 0, ',', '.') }} pcs
                      @else
                        {{ \App\Services\SmartService::formatAngka($mn, 2) }}
                      @endif
                    </td>
                  @endforeach
                </tr>
              </tfoot>
            @endif
          </table>
        </div>

        <p class="font-body text-body-sm text-on-surface-muted">
          Catatan: Kriteria <strong>C1–C4</strong> dihitung dari nilai <strong>rata-rata (AVG)</strong> per kedatangan barang, sedangkan <strong>C5 (Kapasitas Pasokan)</strong> dihitung dari <strong>total (SUM dalam pcs)</strong> selama periode terpilih.
        </p>
      </article>

      <!-- Card 3: Bobot Prioritas & Eksekusi Perhitungan -->
      <article class="bg-surface border border-border rounded-lg p-gutter-xl">
        <header class="mb-gutter-lg pb-gutter-md border-b border-border flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-on-surface">3. Pengaturan Bobot Prioritas &amp; Proses Peringkat</h2>
          <p class="font-body text-body-sm text-on-surface-muted">Atur tingkat kepentingan setiap kriteria (misal skala 1–100). Sistem otomatis menormalisasi bobot agar berjumlah 1.000.</p>
        </header>

        <form action="{{ route('spk.proses') }}" method="POST" class="flex flex-col gap-gutter-lg">
          @csrf
          <input type="hidden" name="periode_tipe" value="{{ $periode['tipe'] }}">
          <input type="hidden" name="anchor_date" value="{{ $periode['anchor_date'] }}">
          <input type="hidden" name="bulan" value="{{ $periode['bulan'] }}">
          <input type="hidden" name="tahun" value="{{ $periode['tahun'] }}">
          <input type="hidden" name="start_date" value="{{ $periode['start'] }}">
          <input type="hidden" name="end_date" value="{{ $periode['end'] }}">

          <div class="border border-border rounded-md overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-surface-subtle border-b border-border">
                  <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted">Kode</th>
                  <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted">Kriteria</th>
                  <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted">Sifat</th>
                  <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right">Bobot Awal</th>
                  <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface-muted text-right">Normalisasi (w<sub>j</sub>)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border bg-surface">
                @foreach($hasilRekap['kriterias'] as $k)
                  @php
                    $wCol = $hasilRekap['weightCol'];
                    $wVal = (float) ($k->{$wCol} ?? 0);
                    $wShow = (floor($wVal) == $wVal) ? (int) $wVal : $wVal;
                  @endphp
                  <tr>
                    <td class="px-gutter-lg py-gutter-md font-mono text-mono-md text-on-surface">{{ $k->kode }}</td>
                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface">{{ $k->nama }}</td>
                    <td class="px-gutter-md py-gutter-md">
                      @if(strtolower($k->tipe) === 'cost')
                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-sm bg-error-container text-on-error-container font-label text-label-sm">Cost</span>
                      @else
                        <span class="inline-flex px-gutter-sm py-gutter-xs rounded-sm bg-emerald-container text-on-emerald-container font-label text-label-sm">Benefit</span>
                      @endif
                    </td>
                    <td class="px-gutter-md py-gutter-md text-right">
                      <input type="number" step="any" min="0" name="bobot[{{ $k->id }}]" value="{{ $wShow }}" class="bobot-input w-24 rounded border border-border bg-surface px-gutter-sm py-gutter-xs text-right font-mono text-mono-md text-on-surface tabular-nums focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown focus:outline-none">
                    </td>
                    <td class="norm-output px-gutter-lg py-gutter-md text-right font-mono text-mono-md text-on-surface-muted tabular-nums">
                      {{ number_format($hasilRekap['normBobot'][$k->id] ?? 0, 3) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr class="bg-surface-subtle border-t border-border">
                  <td colspan="3" class="px-gutter-lg py-gutter-sm font-label text-label-md text-on-surface">Total</td>
                  <td id="total-bobot-display" class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md text-on-surface tabular-nums">{{ \App\Services\SmartService::formatAngka($hasilRekap['totalBobot'], 2) }}</td>
                  <td id="total-norm-display" class="px-gutter-lg py-gutter-sm text-right font-mono text-mono-md text-on-surface tabular-nums">{{ $hasilRekap['totalBobot'] > 0 ? '1.000' : '0.000' }}</td>
                </tr>
              </tfoot>
            </table>
          </div>

          <footer class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-xs">
            <a href="{{ route('spk.index', ['step' => 2]) }}" class="font-label text-label-lg text-on-surface-muted hover:text-on-surface">
              ← Kembali ke Barang Masuk
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <button type="submit" formaction="{{ route('spk.bobot') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded border border-border bg-surface text-on-surface hover:bg-surface-subtle font-label text-label-lg cursor-pointer transition-colors">
                Simpan Bobot Saja
              </button>
              <button type="submit" {{ empty($hasilRekap['rekap']) ? 'disabled' : '' }} class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm rounded bg-walnut-brown text-on-walnut-brown hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed font-label text-label-lg cursor-pointer transition-opacity">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calculate</span>
                <span>Proses &amp; Lihat Peringkat →</span>
              </button>
            </div>
          </footer>
        </form>
      </article>
    @endif

    {{-- ================================================================== --}}
    {{-- LANGKAH 4: HASIL PERINGKAT & RINCIAN SMART                          --}}
    {{-- ================================================================== --}}
    @if($step === 4)
      @if(!$hasilEvaluated || !$evaluatedPeriod)
        <article class="bg-surface border border-border rounded-lg p-section flex flex-col items-center justify-center text-center gap-gutter-lg">
          <div class="w-12 h-12 rounded-full bg-notice-surface border border-amber-notice/40 flex items-center justify-center text-amber-notice">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">pending_actions</span>
          </div>
          <div class="max-w-md flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-md text-on-surface">Belum Ada Periode yang Dihitung</h1>
            <p class="font-body text-body-md text-on-surface-muted">
              Hasil peringkat tidak keluar otomatis saat barang masuk. Silakan pilih periode mingguan atau bulanan lalu tekan tombol proses di Langkah 3.
            </p>
          </div>
          <a href="{{ route('spk.index', ['step' => 3]) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm rounded bg-walnut-brown text-on-walnut-brown hover:opacity-90 font-label text-label-lg transition-opacity">
            <span>Pergi ke Langkah 3: Rekap &amp; Hitung →</span>
          </a>
        </article>
      @else
        @if($countMenunggu > 0)
          <div role="note" class="bg-notice-surface border border-border border-l-4 border-l-amber-notice rounded-md px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
            <p class="font-body text-body-md text-on-notice-surface">
              Terdapat <strong>{{ $countMenunggu }} transaksi pengiriman baru</strong> berstatus <em>Menunggu Rekap</em> yang belum masuk ke evaluasi ini.
            </p>
            <a href="{{ route('spk.index', ['step' => 3]) }}" class="font-label text-label-md text-walnut-brown hover:underline whitespace-nowrap">
              Rekap Ulang →
            </a>
          </div>
        @endif

        @php $top = $hasilEvaluated['topSupplier']; @endphp

        <!-- 3 KPI Cards -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="bg-surface border border-border border-l-4 border-l-emerald-green rounded-lg p-gutter-xl flex flex-col justify-between gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface-muted">Prioritas Supplier Utama</span>
            <p class="font-headline text-headline-lg text-on-surface">{{ $top['nama'] }} ({{ $top['kode'] }})</p>
            <span class="font-body text-body-sm text-on-emerald-container">Peringkat #1 • {{ $top['jumlah_kirim'] }}x kirim ({{ number_format($top['total_pcs'], 0, ',', '.') }} pcs)</span>
          </article>

          <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col justify-between gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface-muted">Skor Akhir SMART</span>
            <p class="font-mono text-headline-lg text-emerald-green tabular-nums">{{ number_format($top['skor'], 4) }}</p>
            <span class="font-body text-body-sm text-on-surface-muted">Skala Utility 0.0000 – 1.0000</span>
          </article>

          <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col justify-between gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface-muted">Periode Evaluasi</span>
            <p class="font-headline text-headline-md text-on-surface">{{ $evaluatedPeriod['label'] }}</p>
            <span class="font-body text-body-sm text-on-surface-muted">{{ count($hasilEvaluated['rekap']) }} supplier • {{ $hasilEvaluated['totalTransaksi'] }} pengiriman</span>
          </article>
        </section>

        <!-- Chart & Leaderboard -->
        <section class="grid grid-cols-1 lg:grid-cols-[45fr_55fr] gap-gutter-xl items-stretch">
          <!-- Bar Chart -->
          <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
            <h2 class="font-headline text-headline-md text-on-surface">Perbandingan Skor Akhir</h2>
            <div class="flex flex-col gap-gutter-lg flex-1 justify-center">
              @foreach($hasilEvaluated['peringkat'] as $idx => $item)
                @php
                  $isFirst = ($idx === 0);
                  $pct = min(100, max(3, round($item['skor'] * 100, 1)));
                @endphp
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-body text-body-md text-on-surface font-medium">{{ $idx + 1 }}. {{ $item['nama'] }} ({{ $item['kode'] }})</span>
                    <span class="font-mono text-mono-md tabular-nums {{ $isFirst ? 'text-emerald-green' : 'text-on-surface-muted' }}">{{ number_format($item['skor'], 4) }}</span>
                  </div>
                  <div class="w-full h-3 bg-surface-subtle rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $isFirst ? 'bg-emerald-green' : 'bg-amber-notice' }}" style="width: {{ $pct }}%;"></div>
                  </div>
                </div>
              @endforeach
            </div>
          </article>

          <!-- Ranking Table -->
          <article class="bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
            <h2 class="font-headline text-headline-md text-on-surface">Tabel Peringkat Akhir</h2>
            <div class="border border-border rounded-md overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-surface-subtle border-b border-border">
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted">Rank</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted">Supplier</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Total (pcs)</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">Skor</th>
                    <th scope="col" class="px-gutter-md py-gutter-md font-label text-label-md text-on-surface-muted text-right">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                  @foreach($hasilEvaluated['peringkat'] as $idx => $item)
                    @php $isFirst = ($idx === 0); @endphp
                    <tr class="{{ $isFirst ? 'bg-emerald-container/40' : '' }}">
                      <td class="px-gutter-md py-gutter-md font-mono text-mono-md text-on-surface tabular-nums">#{{ $idx + 1 }}</td>
                      <td class="px-gutter-md py-gutter-md">
                        <div class="font-body text-body-md text-on-surface font-medium">{{ $item['nama'] }}</div>
                        <div class="font-body text-body-sm text-on-surface-muted">{{ $item['kode'] }} • {{ $item['jumlah_kirim'] }}x pengiriman</div>
                      </td>
                      <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md text-on-surface tabular-nums whitespace-nowrap">{{ number_format($item['total_pcs'], 0, ',', '.') }}</td>
                      <td class="px-gutter-md py-gutter-md text-right font-mono text-mono-md tabular-nums {{ $isFirst ? 'text-emerald-green font-semibold' : 'text-on-surface' }}">{{ number_format($item['skor'], 4) }}</td>
                      <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                        @if($isFirst)
                          <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-emerald-container text-on-emerald-container border border-emerald-green/30 font-label text-label-sm">Utama</span>
                        @else
                          <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full bg-surface-subtle text-on-surface-muted border border-border font-label text-label-sm">Cadangan</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </article>
        </section>

        <!-- Collapsible Technical Accordion (Untuk Verifikasi Dosen) -->
        <details class="bg-surface border border-border rounded-lg p-gutter-xl group">
          <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-headline text-title-md text-on-surface">
            <span class="inline-flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[20px] text-walnut-brown" aria-hidden="true">functions</span>
              <span>Lihat Rincian Perhitungan SMART (Matriks Rekap, Utility &amp; Bobot)</span>
            </span>
            <span class="material-symbols-outlined text-[20px] text-on-surface-muted transition-transform group-open:rotate-180" aria-hidden="true">expand_more</span>
          </summary>

          <div class="mt-gutter-xl pt-gutter-lg border-t border-border flex flex-col gap-gutter-xl">
            <!-- 1. Normalisasi Bobot -->
            <div class="flex flex-col gap-gutter-sm">
              <h3 class="font-headline text-title-md text-on-surface">A. Normalisasi Bobot Kriteria (w<sub>j</sub> = W<sub>j</sub> / ΣW)</h3>
              <div class="border border-border rounded-md overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-surface-subtle border-b border-border">
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Kode</th>
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Kriteria</th>
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Sifat</th>
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Agregasi</th>
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted text-right">Bobot Awal</th>
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted text-right">w<sub>j</sub></th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-border">
                    @foreach($hasilEvaluated['kriterias'] as $k)
                      @php
                        $wCol = $hasilEvaluated['weightCol'];
                        $cfg = $hasilEvaluated['meta'][$k->kode] ?? ['agg_label' => 'Avg', 'satuan' => ''];
                      @endphp
                      <tr>
                        <td class="px-gutter-md py-gutter-sm font-mono text-mono-md">{{ $k->kode }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-md">{{ $k->nama }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-sm">{{ ucfirst($k->tipe) }}</td>
                        <td class="px-gutter-md py-gutter-sm font-body text-body-sm text-on-surface-muted">{{ $cfg['agg_label'] }} ({{ $cfg['satuan'] }})</td>
                        <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md tabular-nums">{{ \App\Services\SmartService::formatAngka((float) ($k->{$wCol} ?? 0), 2) }}</td>
                        <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md tabular-nums">{{ number_format($hasilEvaluated['normBobot'][$k->id] ?? 0, 4) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <!-- 2. Matriks Keputusan Akumulasi -->
            <div class="flex flex-col gap-gutter-sm">
              <h3 class="font-headline text-title-md text-on-surface">B. Matriks Keputusan Akumulasi (C<sub>ij</sub>)</h3>
              <div class="border border-border rounded-md overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-surface-subtle border-b border-border">
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Kode</th>
                      @foreach($hasilEvaluated['kriterias'] as $k)
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted text-right">{{ $k->kode }}</th>
                      @endforeach
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-border">
                    @foreach($hasilEvaluated['rekap'] as $row)
                      <tr>
                        <td class="px-gutter-md py-gutter-sm font-mono text-mono-md">{{ $row['kode'] }}</td>
                        @foreach($hasilEvaluated['kriterias'] as $k)
                          @php $val = $row['nilai'][$k->id] ?? 0; @endphp
                          <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md tabular-nums">
                            @if($k->kode === 'C3')
                              {{ number_format($val, 0, ',', '.') }}
                            @elseif($k->kode === 'C5')
                              {{ number_format($val, 0, ',', '.') }} pcs
                            @else
                              {{ \App\Services\SmartService::formatAngka($val, 2) }}
                            @endif
                          </td>
                        @endforeach
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <!-- 3. Matriks Utility -->
            <div class="flex flex-col gap-gutter-sm">
              <h3 class="font-headline text-title-md text-on-surface">C. Matriks Nilai Utility u<sub>j</sub>(a<sub>i</sub>)</h3>
              <p class="font-body text-body-sm text-on-surface-muted">
                Benefit: (C<sub>ij</sub> − C<sub>min</sub>) / (C<sub>max</sub> − C<sub>min</sub>) &nbsp;•&nbsp;
                Cost: (C<sub>max</sub> − C<sub>ij</sub>) / (C<sub>max</sub> − C<sub>min</sub>) &nbsp;•&nbsp;
                Skor Akhir: Σ (w<sub>j</sub> × u<sub>j</sub>(a<sub>i</sub>))
              </p>
              <div class="border border-border rounded-md overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-surface-subtle border-b border-border">
                      <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted">Kode</th>
                      @foreach($hasilEvaluated['kriterias'] as $k)
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-muted text-right">{{ $k->kode }}</th>
                      @endforeach
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-border">
                    @foreach($hasilEvaluated['rekap'] as $altId => $row)
                      <tr>
                        <td class="px-gutter-md py-gutter-sm font-mono text-mono-md">{{ $row['kode'] }}</td>
                        @foreach($hasilEvaluated['kriterias'] as $k)
                          <td class="px-gutter-md py-gutter-sm text-right font-mono text-mono-md tabular-nums">{{ number_format($hasilEvaluated['utility'][$altId][$k->id] ?? 0, 4) }}</td>
                        @endforeach
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </details>

        <!-- Footer Actions -->
        <footer class="flex flex-wrap items-center justify-between gap-gutter-md">
          <a href="{{ route('spk.index', ['step' => 3]) }}" class="font-label text-label-lg text-on-surface-muted hover:text-on-surface">
            ← Ubah Periode / Bobot
          </a>
          <a href="{{ route('spk.laporan', $laporanParams) }}" target="_blank" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm rounded bg-walnut-brown text-on-walnut-brown hover:opacity-90 font-label text-label-lg transition-opacity">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
            <span>Cetak Laporan A4</span>
          </a>
        </footer>
      @endif
    @endif

  </main>

  <!-- Hidden Forms for Safe Deletion -->
  <form id="delete-supplier-form" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
  </form>

  <form id="delete-pengiriman-form" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
    <input type="hidden" name="current_filter" value="{{ $filter }}">
  </form>

  <!-- Modal Edit Supplier -->
  <div id="edit-supplier-modal" class="hidden fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-gutter-lg">
    <div class="w-full max-w-md bg-surface border border-border rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
      <header class="flex items-center justify-between border-b border-border pb-gutter-md">
        <h3 class="font-headline text-headline-md text-on-surface">Edit Data Supplier</h3>
        <button type="button" id="close-edit-modal" class="p-gutter-xs rounded text-on-surface-muted hover:bg-surface-subtle cursor-pointer" aria-label="Tutup">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </header>
      <form id="edit-supplier-form" method="POST" action="" class="flex flex-col gap-gutter-md">
        @csrf
        @method('PUT')
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface">Kode</span>
          <input id="edit-kode" name="kode" type="text" required class="w-full rounded border border-border px-gutter-md py-gutter-sm font-mono text-mono-md focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface">Nama Supplier</span>
          <input id="edit-nama" name="nama_supplier" type="text" required class="w-full rounded border border-border px-gutter-md py-gutter-sm font-body text-body-md focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface">Lokasi / Keterangan</span>
          <input id="edit-keterangan" name="keterangan" type="text" class="w-full rounded border border-border px-gutter-md py-gutter-sm font-body text-body-md focus:border-walnut-brown focus:ring-1 focus:ring-walnut-brown">
        </label>
        <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
          <button type="button" id="cancel-edit-modal" class="px-gutter-lg py-gutter-sm rounded border border-border text-on-surface-muted hover:bg-surface-subtle font-label text-label-lg cursor-pointer">Batal</button>
          <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-walnut-brown text-on-walnut-brown hover:opacity-90 font-label text-label-lg cursor-pointer">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function () {
      // Hapus Supplier
      document.querySelectorAll('.btn-delete-supplier').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const label = btn.getAttribute('data-label') || 'supplier ini';
          if (confirm('Hapus "' + label + '" beserta seluruh riwayat pengirimannya?')) {
            const f = document.getElementById('delete-supplier-form');
            f.action = btn.getAttribute('data-action');
            f.submit();
          }
        });
      });

      // Hapus Pengiriman
      document.querySelectorAll('.btn-delete-pengiriman').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const label = btn.getAttribute('data-label') || 'transaksi ini';
          if (confirm('Hapus transaksi "' + label + '"?')) {
            const f = document.getElementById('delete-pengiriman-form');
            f.action = btn.getAttribute('data-action');
            f.submit();
          }
        });
      });

      // Edit Supplier Modal
      const modal = document.getElementById('edit-supplier-modal');
      const editForm = document.getElementById('edit-supplier-form');
      const closeModal = function () { modal.classList.add('hidden'); };

      document.querySelectorAll('.btn-edit-supplier').forEach(function (btn) {
        btn.addEventListener('click', function () {
          editForm.action = btn.getAttribute('data-action');
          document.getElementById('edit-kode').value = btn.getAttribute('data-kode') || '';
          document.getElementById('edit-nama').value = btn.getAttribute('data-nama') || '';
          document.getElementById('edit-keterangan').value = btn.getAttribute('data-keterangan') || '';
          modal.classList.remove('hidden');
        });
      });

      const closeBtn = document.getElementById('close-edit-modal');
      const cancelBtn = document.getElementById('cancel-edit-modal');
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

      // Toggle Mode Periode di Langkah 3
      const tipeInput = document.getElementById('periode-tipe-input');
      document.querySelectorAll('.btn-periode-mode').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const mode = btn.getAttribute('data-mode');
          if (tipeInput) tipeInput.value = mode;
          document.querySelectorAll('.btn-periode-mode').forEach(function (b) {
            const active = b.getAttribute('data-mode') === mode;
            b.classList.toggle('bg-walnut-brown', active);
            b.classList.toggle('text-on-walnut-brown', active);
            b.classList.toggle('border-walnut-brown', active);
            b.classList.toggle('bg-surface', !active);
            b.classList.toggle('text-on-surface-muted', !active);
            b.classList.toggle('border-border', !active);
          });
          ['minggu', 'bulan', 'rentang'].forEach(function (k) {
            const el = document.getElementById('mode-' + k);
            if (el) el.classList.toggle('hidden', k !== mode);
          });
        });
      });

      // Live Normalisasi Bobot di Langkah 3
      const bobotInputs = Array.from(document.querySelectorAll('.bobot-input'));
      if (bobotInputs.length > 0) {
        const norms = Array.from(document.querySelectorAll('.norm-output'));
        const totalEl = document.getElementById('total-bobot-display');
        const totalNormEl = document.getElementById('total-norm-display');
        const recalc = function () {
          const total = bobotInputs.reduce((sum, el) => sum + (parseFloat(el.value) || 0), 0);
          if (totalEl) totalEl.textContent = Number(total.toFixed(2)).toString();
          if (totalNormEl) totalNormEl.textContent = total > 0 ? '1.000' : '0.000';
          bobotInputs.forEach((el, idx) => {
            const val = parseFloat(el.value) || 0;
            if (norms[idx]) norms[idx].textContent = (total > 0 ? (val / total) : 0).toFixed(3);
          });
        };
        bobotInputs.forEach((el) => el.addEventListener('input', recalc));
      }
    })();
  </script>
</body>
</html>
