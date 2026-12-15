@php
  $kriterias = $kriterias ?? \App\Models\Kriteria::orderBy('id')->get();
  $alternatifs = $alternatifs ?? \App\Models\Alternatif::with('penilaians')->orderBy('id')->get();
  $karyawans = $karyawans ?? \App\Models\User::where('role', 'karyawan')->latest()->get();
  $totalBobot = $totalBobot ?? $kriterias->sum('bobot');

  $matriks = $matriks ?? [];
  if (empty($matriks)) {
      foreach ($alternatifs as $alt) {
          foreach ($alt->penilaians as $p) {
              $matriks[$alt->id][$p->kriteria_id] = $p->nilai;
          }
      }
  }

  $cmax = $cmax ?? [];
  $cmin = $cmin ?? [];
  foreach ($kriterias as $k) {
      $vals = collect($alternatifs)->map(fn($a) => (float) ($matriks[$a->id][$k->id] ?? 0));
      $cmax[$k->id] = $cmax[$k->id] ?? ($vals->max() ?? 0);
      $cmin[$k->id] = $cmin[$k->id] ?? ($vals->min() ?? 0);
  }

  $utility = $utility ?? [];
  foreach ($alternatifs as $alt) {
      foreach ($kriterias as $k) {
          if (!isset($utility[$alt->id][$k->id])) {
              $val = (float) ($matriks[$alt->id][$k->id] ?? 0);
              $max = (float) ($cmax[$k->id] ?? 0);
              $min = (float) ($cmin[$k->id] ?? 0);
              $range = $max - $min;
              if ($range <= 0) {
                  $utility[$alt->id][$k->id] = 1;
              } elseif (strtolower($k->tipe) === 'cost') {
                  $utility[$alt->id][$k->id] = ($max - $val) / $range;
              } else {
                  $utility[$alt->id][$k->id] = ($val - $min) / $range;
              }
          }
      }
  }

  $rawList = $peringkat ?? $hasil ?? $ranking ?? null;
  $daftarPeringkat = collect();
  if ($rawList) {
      foreach ($rawList as $row) {
          $altObj = is_array($row) ? ($row['alternatif'] ?? null) : ($row->alternatif ?? $row);
          $daftarPeringkat->push([
              'id' => is_array($row) ? ($row['id'] ?? $altObj?->id) : ($row->id ?? $altObj?->id),
              'kode' => is_array($row) ? ($row['kode'] ?? $altObj?->kode) : ($row->kode ?? $altObj?->kode),
              'nama' => is_array($row) ? ($row['nama'] ?? $altObj?->nama) : ($row->nama ?? $altObj?->nama),
              'skor' => (float) (is_array($row) ? ($row['skor'] ?? $row['nilai_akhir'] ?? 0) : ($row->skor ?? $row->nilai_akhir ?? 0)),
          ]);
      }
  } else {
      foreach ($alternatifs as $alt) {
          $skor = 0;
          foreach ($kriterias as $k) {
              $wNorm = $totalBobot > 0 ? ($k->bobot / $totalBobot) : 0;
              $skor += $wNorm * ($utility[$alt->id][$k->id] ?? 0);
          }
          $daftarPeringkat->push([
              'id' => $alt->id,
              'kode' => $alt->kode,
              'nama' => $alt->nama,
              'skor' => $skor,
          ]);
      }
      $daftarPeringkat = $daftarPeringkat->sortByDesc('skor')->values();
  }

  $topSupplier = $daftarPeringkat->first();
  $nextKode = 'A' . ($alternatifs->count() + 1);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard SMART — SPK Bilary Gitar</title>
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
<body class="bg-portal-canvas text-slate-ink font-body antialiased">

  <div class="min-h-screen w-full bg-portal-canvas flex flex-col">

    <!-- Sticky White Header & Navigation Tabs -->
    <header class="sticky top-0 z-20 w-full bg-surface border-b border-portal-border">
      <!-- Top Bar -->
      <div class="max-w-[1180px] mx-auto px-lg min-h-16 py-sm flex flex-wrap items-center justify-between gap-md">
        <!-- Left: Logo + Title + Metode SMART tag -->
        <div class="flex items-center gap-sm">
          <div class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0 overflow-hidden border border-split-border" role="img" aria-label="Logo Bilary Gitar">
            <img src="{{ asset('images/logo-bilary.jpg') }}" alt="Logo Bilary Gitar" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="hidden w-full h-full items-center justify-center">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="14" r="6" stroke="currentColor" stroke-width="1.75"></circle>
                <circle cx="12" cy="14" r="2.25" stroke="currentColor" stroke-width="1.5"></circle>
                <path d="M12 3V8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"></path>
                <path d="M9.5 4.5H14.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"></path>
              </svg>
            </div>
          </div>
          <span class="font-headline text-title-lg text-slate-ink">SPK Bilary Gitar</span>
          <span class="bg-badge-surface text-on-badge font-label text-label-sm px-sm py-xs rounded-sm">Metode SMART</span>
        </div>

        <!-- Right: Admin Name + Cetak Laporan + Keluar -->
        <div class="flex flex-wrap items-center gap-sm">
          <span class="font-body text-body-sm text-slate-muted mr-xs">{{ auth()->user()->name ?? 'Admin Bilary Gitar' }}</span>
          <a href="{{ route('spk.laporan') }}" target="_blank" class="inline-flex items-center justify-center rounded-lg border border-portal-border bg-surface px-md min-h-9 font-label text-label-md text-slate-ink transition-colors duration-state-change ease-state-change hover:bg-badge-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <span>Cetak Laporan</span>
          </a>
          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg border border-portal-border bg-surface px-md min-h-9 font-label text-label-md text-slate-muted transition-colors duration-state-change ease-state-change hover:bg-badge-surface hover:text-slate-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>

      <!-- Horizontal Tab Bar -->
      <nav aria-label="Navigasi Dashboard" class="border-t border-portal-border bg-surface">
        <div class="max-w-[1180px] mx-auto px-lg flex items-center gap-lg">
          <button type="button" id="tab-btn-smart" onclick="switchDashboardTab('smart')" class="cursor-pointer py-sm border-b-2 border-primary font-label text-label-md text-slate-ink whitespace-nowrap">
            <span>Hasil &amp; Perhitungan SMART</span>
          </button>
          <button type="button" id="tab-btn-karyawan" onclick="switchDashboardTab('karyawan')" class="cursor-pointer py-sm border-b-2 border-transparent font-label text-label-md text-slate-muted transition-colors duration-state-change hover:text-slate-ink whitespace-nowrap">
            <span>Akun Karyawan ({{ $karyawans->count() }})</span>
          </button>
        </div>
      </nav>
    </header>

    <!-- Main Dashboard Content -->
    <main class="w-full max-w-[1180px] mx-auto px-lg py-xl flex flex-col gap-lg">

      <!-- Flash Notifications -->
      @if(session('success'))
        <div role="status" class="flex items-center gap-sm rounded-lg border border-benefit-text/20 bg-benefit-surface px-lg py-md text-benefit-text font-body text-body-sm">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div role="alert" class="flex items-center gap-sm rounded-lg border border-cost-text/20 bg-cost-surface px-lg py-md text-cost-text font-body text-body-sm">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <!-- TAB 1: HASIL & PERHITUNGAN SMART -->
      <div id="panel-smart" class="flex flex-col gap-lg">

        <!-- 1. Top Summary Row (3 KPI Cards) -->
        <section aria-label="Ringkasan Evaluasi" class="grid grid-cols-1 md:grid-cols-3 gap-md items-stretch">
          <!-- Card 1: Rekomendasi Supplier Utama -->
          <article class="bg-surface border border-portal-border border-l-4 border-l-emerald-action rounded-xl p-lg flex flex-col justify-between gap-xs">
            <span class="font-label text-label-md text-slate-muted">Rekomendasi Supplier Utama</span>
            <p class="font-headline text-headline-md text-slate-ink">
              {{ $topSupplier ? $topSupplier['nama'] . ' (' . $topSupplier['kode'] . ')' : 'Belum ada data' }}
            </p>
            <span class="font-body text-body-sm text-benefit-text">Peringkat #1 Prioritas Pengadaan</span>
          </article>

          <!-- Card 2: Skor Akhir Tertinggi -->
          <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col justify-between gap-xs">
            <span class="font-label text-label-md text-slate-muted">Skor Akhir Tertinggi</span>
            <p class="font-mono text-headline-md text-slate-ink tabular-nums">
              {{ number_format($topSupplier['skor'] ?? 0, 4) }}
            </p>
            <span class="font-body text-body-sm text-slate-muted">Metode SMART (Skala 0 – 1)</span>
          </article>

          <!-- Card 3: Total Data Evaluasi -->
          <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col justify-between gap-xs">
            <span class="font-label text-label-md text-slate-muted">Total Data Evaluasi</span>
            <p class="font-headline text-headline-md text-slate-ink">
              {{ $alternatifs->count() }} Supplier &bull; {{ $kriterias->count() }} Kriteria
            </p>
            <span class="font-body text-body-sm text-slate-muted tabular-nums">
              Total Bobot Awal: <span id="kpi-total-bobot">{{ is_numeric($totalBobot) && floor($totalBobot) == $totalBobot ? (int) $totalBobot : $totalBobot }}</span>
            </span>
          </article>
        </section>

        <!-- 2. Two-Column Section (55% / 45%) -->
        <section class="grid grid-cols-1 lg:grid-cols-[55fr_45fr] gap-lg items-stretch">
          <!-- Left Card: 1. Pengaturan Bobot Kriteria -->
          <form action="{{ route('spk.bobot') }}" method="POST" class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col justify-between gap-md">
            @csrf
            <div class="flex flex-col gap-md">
              <header class="flex items-center justify-between gap-md">
                <h2 class="font-headline text-title-lg text-slate-ink">1. Pengaturan Bobot Kriteria</h2>
              </header>

              <div class="w-full overflow-x-auto">
                <table class="w-full border-collapse text-left">
                  <thead>
                    <tr class="border-b border-portal-border">
                      <th scope="col" class="py-sm pr-sm font-label text-label-md text-slate-muted whitespace-nowrap">Kode</th>
                      <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted whitespace-nowrap">Kriteria</th>
                      <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted whitespace-nowrap">Tipe</th>
                      <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted text-right whitespace-nowrap">Bobot</th>
                      <th scope="col" class="py-sm pl-sm font-label text-label-md text-slate-muted text-right whitespace-nowrap">Normalisasi</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-portal-border">
                    @foreach($kriterias as $k)
                      @php
                        $bobotInt = is_numeric($k->bobot) && floor($k->bobot) == $k->bobot ? (int) $k->bobot : $k->bobot;
                        $normVal = $totalBobot > 0 ? ($k->bobot / $totalBobot) : 0;
                      @endphp
                      <tr class="h-12">
                        <td class="py-xs pr-sm font-mono text-mono-sm text-slate-ink">{{ $k->kode }}</td>
                        <td class="py-xs px-sm font-body text-body-md text-slate-ink">{{ $k->nama }}</td>
                        <td class="py-xs px-sm">
                          @if(strtolower($k->tipe) === 'cost')
                            <span class="inline-block bg-cost-surface text-cost-text font-label text-label-sm px-sm py-xs rounded-sm">Cost</span>
                          @else
                            <span class="inline-block bg-benefit-surface text-benefit-text font-label text-label-sm px-sm py-xs rounded-sm">Benefit</span>
                          @endif
                        </td>
                        <td class="py-xs px-sm text-right">
                          <input type="number" step="any" min="0" name="bobot[{{ $k->id }}]" value="{{ $bobotInt }}" aria-label="Bobot {{ $k->kode }}" class="bobot-input w-16 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-8 text-right font-mono text-mono-sm text-slate-ink tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                        </td>
                        <td class="norm-output py-xs pl-sm text-right font-mono text-mono-sm text-slate-muted tabular-nums">{{ number_format($normVal, 3) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <footer class="flex items-center justify-end pt-xs">
              <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg bg-primary px-md min-h-10 text-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span>Simpan Bobot</span>
              </button>
            </footer>
          </form>

          <!-- Right Card: Perbandingan Skor Akhir Supplier -->
          <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col justify-between gap-lg">
            <header>
              <h2 class="font-headline text-title-lg text-slate-ink">Perbandingan Skor Akhir Supplier</h2>
            </header>

            <div class="flex flex-col gap-md flex-1 justify-center">
              @foreach($daftarPeringkat as $idx => $item)
                @php
                  $isFirst = ($idx === 0);
                  $barPercent = min(100, max(2, round($item['skor'] * 100, 1)));
                @endphp
                <div class="flex flex-col gap-xs">
                  <div class="flex items-center justify-between gap-sm">
                    <span class="font-label text-label-md text-slate-ink">{{ $idx + 1 }}. {{ $item['nama'] }} ({{ $item['kode'] }})</span>
                    <span class="font-mono text-mono-sm {{ $isFirst ? 'text-emerald-action' : 'text-slate-muted' }} tabular-nums">
                      {{ number_format($item['skor'], 4) }}
                    </span>
                  </div>
                  <div class="w-full h-3 bg-badge-surface rounded-full overflow-hidden">
                    <div class="h-full {{ $isFirst ? 'bg-emerald-action' : 'bg-notice-border' }} rounded-full" style="width: {{ $barPercent }}%;"></div>
                  </div>
                </div>
              @endforeach
            </div>

            <footer class="pt-sm border-t border-portal-border flex items-center justify-between gap-md">
              <span class="font-body text-label-sm text-slate-muted">Skor dihitung dari bobot ternormalisasi &times; nilai utility u(ai)</span>
            </footer>
          </article>
        </section>

        <!-- 3. Full-Width Card: 2. Matriks Nilai Supplier -->
        <section class="w-full bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-md">
          <header class="flex flex-wrap items-center justify-between gap-md">
            <h2 class="font-headline text-title-lg text-slate-ink">2. Matriks Nilai Supplier</h2>
            <button type="button" onclick="toggleAddModal(true)" class="cursor-pointer inline-flex items-center justify-center rounded-lg border border-portal-border bg-surface px-md min-h-9 font-label text-label-md text-slate-ink transition-colors duration-state-change ease-state-change hover:bg-badge-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
              <span>+ Tambah Supplier</span>
            </button>
          </header>

          <form action="{{ route('spk.penilaian.update') }}" method="POST" class="flex flex-col gap-md">
            @csrf
            <div class="w-full overflow-x-auto">
              <table class="w-full border-collapse text-left">
                <thead>
                  <tr class="border-b border-portal-border">
                    <th scope="col" class="py-sm pr-md font-label text-label-md text-slate-muted whitespace-nowrap">Kode</th>
                    <th scope="col" class="py-sm px-md font-label text-label-md text-slate-muted whitespace-nowrap">Nama Supplier</th>
                    @foreach($kriterias as $k)
                      <th scope="col" class="py-sm px-md font-label text-label-md text-slate-muted text-right whitespace-nowrap">
                        {{ $k->kode }} ({{ $k->kode === 'C1' ? 'Hari' : ($k->kode === 'C3' ? 'Harga Rp' : \Illuminate\Support\Str::words($k->nama, 1, '')) }})
                      </th>
                    @endforeach
                    <th scope="col" class="py-sm pl-md font-label text-label-md text-slate-muted text-center whitespace-nowrap">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-portal-border">
                  @foreach($alternatifs as $alt)
                    <tr class="h-12 transition-colors duration-state-change hover:bg-portal-canvas">
                      <td class="py-xs pr-md font-mono text-mono-sm text-slate-ink">{{ $alt->kode }}</td>
                      <td class="py-xs px-md font-body text-body-md text-slate-ink whitespace-nowrap">{{ $alt->nama }}</td>
                      @foreach($kriterias as $k)
                        @php
                          $rawVal = $matriks[$alt->id][$k->id] ?? 0;
                          $displayVal = is_numeric($rawVal) && floor($rawVal) == $rawVal ? (int) $rawVal : $rawVal;
                        @endphp
                        <td class="py-xs px-md text-right">
                          @if($k->kode === 'C3')
                            <input type="number" step="1000" min="0" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} {{ $alt->kode }}" class="w-28 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-8 text-right font-mono text-mono-sm text-slate-ink tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                          @elseif($k->kode === 'C1')
                            <input type="number" step="any" min="1" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} {{ $alt->kode }}" class="w-16 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-8 text-right font-mono text-mono-sm text-slate-ink tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                          @else
                            <input type="number" min="1" max="5" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} {{ $alt->kode }}" class="w-16 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-8 text-right font-mono text-mono-sm text-slate-ink tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                          @endif
                        </td>
                      @endforeach
                      <td class="py-xs pl-md text-center">
                        <button type="button" onclick="confirmDeleteAlternatif('{{ route('spk.alternatif.destroy', $alt->id) }}', '{{ addslashes($alt->nama) }}')" aria-label="Hapus {{ $alt->nama }}" class="cursor-pointer inline-flex items-center justify-center rounded-sm p-xs text-slate-muted hover:text-error transition-colors duration-state-change">
                          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">delete</span>
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr class="border-t border-portal-border bg-portal-canvas h-10">
                    <td class="py-xs pr-md font-mono text-mono-sm text-slate-muted">Cmax</td>
                    <td class="py-xs px-md font-body text-body-sm text-slate-muted">Nilai Maksimum Kriteria</td>
                    @foreach($kriterias as $k)
                      @php
                        $maxV = $cmax[$k->id] ?? 0;
                        $maxDisplay = is_numeric($maxV) && floor($maxV) == $maxV ? (int) $maxV : $maxV;
                      @endphp
                      <td class="py-xs px-md text-right font-mono text-mono-sm text-slate-ink tabular-nums">{{ $maxDisplay }}</td>
                    @endforeach
                    <td class="py-xs pl-md"></td>
                  </tr>
                  <tr class="border-t border-portal-border bg-portal-canvas h-10">
                    <td class="py-xs pr-md font-mono text-mono-sm text-slate-muted">Cmin</td>
                    <td class="py-xs px-md font-body text-body-sm text-slate-muted">Nilai Minimum Kriteria</td>
                    @foreach($kriterias as $k)
                      @php
                        $minV = $cmin[$k->id] ?? 0;
                        $minDisplay = is_numeric($minV) && floor($minV) == $minV ? (int) $minV : $minV;
                      @endphp
                      <td class="py-xs px-md text-right font-mono text-mono-sm text-slate-ink tabular-nums">{{ $minDisplay }}</td>
                    @endforeach
                    <td class="py-xs pl-md"></td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <footer class="flex items-center justify-end pt-xs">
              <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg bg-primary px-lg min-h-10 text-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span>Hitung Ulang Matriks</span>
              </button>
            </footer>
          </form>
        </section>

        <!-- 4. Bottom Two-Column Section (50% / 50%) -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-stretch">
          <!-- Left Card: 3. Matriks Nilai Utility u(ai) -->
          <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-md">
            <header>
              <h2 class="font-headline text-title-lg text-slate-ink">3. Matriks Nilai Utility u(ai)</h2>
            </header>

            <div class="w-full overflow-x-auto">
              <table class="w-full border-collapse text-left">
                <thead>
                  <tr class="border-b border-portal-border">
                    <th scope="col" class="py-sm pr-sm font-label text-label-md text-slate-muted">Kode</th>
                    @foreach($kriterias as $k)
                      <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted text-right">{{ $k->kode }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody class="divide-y divide-portal-border">
                  @foreach($alternatifs as $alt)
                    <tr class="h-11">
                      <td class="py-xs pr-sm font-mono text-mono-sm text-slate-ink">{{ $alt->kode }}</td>
                      @foreach($kriterias as $k)
                        <td class="py-xs px-sm text-right font-mono text-mono-sm text-slate-ink tabular-nums">
                          {{ number_format($utility[$alt->id][$k->id] ?? 0, 3) }}
                        </td>
                      @endforeach
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </article>

          <!-- Right Card: 4. Peringkat Akhir -->
          <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-md">
            <header>
              <h2 class="font-headline text-title-lg text-slate-ink">4. Peringkat Akhir</h2>
            </header>

            <div class="w-full overflow-x-auto">
              <table class="w-full border-collapse text-left">
                <thead>
                  <tr class="border-b border-portal-border">
                    <th scope="col" class="py-sm pr-sm font-label text-label-md text-slate-muted">Rank</th>
                    <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted">Kode</th>
                    <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted">Nama Supplier</th>
                    <th scope="col" class="py-sm px-sm font-label text-label-md text-slate-muted text-right">Skor Akhir</th>
                    <th scope="col" class="py-sm pl-sm font-label text-label-md text-slate-muted text-right">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-portal-border">
                  @foreach($daftarPeringkat as $idx => $item)
                    @php $isTop = ($idx === 0); @endphp
                    <tr class="h-11 {{ $isTop ? 'bg-portal-canvas' : '' }}">
                      <td class="py-xs pr-sm font-mono text-mono-sm {{ $isTop ? 'text-slate-ink' : 'text-slate-muted' }} tabular-nums">#{{ $idx + 1 }}</td>
                      <td class="py-xs px-sm font-mono text-mono-sm text-slate-ink">{{ $item['kode'] }}</td>
                      <td class="py-xs px-sm font-body text-body-md text-slate-ink whitespace-nowrap">{{ $item['nama'] }}</td>
                      <td class="py-xs px-sm text-right font-mono text-mono-sm {{ $isTop ? 'text-emerald-action' : 'text-slate-ink' }} tabular-nums">
                        {{ number_format($item['skor'], 4) }}
                      </td>
                      <td class="py-xs pl-sm text-right">
                        @if($isTop)
                          <span class="inline-block bg-benefit-surface text-benefit-text font-label text-label-sm px-sm py-xs rounded-sm">Utama</span>
                        @else
                          <span class="inline-block bg-badge-surface text-on-badge font-label text-label-sm px-sm py-xs rounded-sm">Cadangan</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </article>
        </section>

      </div>

      <!-- TAB 2: MANAJEMEN AKUN KARYAWAN -->
      <div id="panel-karyawan" class="hidden grid grid-cols-1 lg:grid-cols-[35fr_65fr] gap-lg items-start">
        <!-- Left Card: Tambah Akun Karyawan -->
        <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-lg">
          <header class="flex flex-col gap-xs">
            <h2 class="font-headline text-title-lg text-slate-ink">Tambah Akun Karyawan</h2>
            <p class="font-body text-body-sm text-slate-muted">Buat akun akses bagi staf yang bertugas menginput data supplier di lapangan.</p>
          </header>

          <form action="{{ route('spk.karyawan.store') }}" method="POST" class="flex flex-col gap-md">
            @csrf
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-slate-ink">Nama Lengkap</span>
              <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink placeholder:text-slate-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-slate-ink">Jabatan / Divisi</span>
              <input type="text" name="jabatan" required placeholder="Contoh: Staff Gudang & QC" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink placeholder:text-slate-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-slate-ink">Email Login</span>
              <input type="email" name="email" required placeholder="budi@bilarygitar.com" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink placeholder:text-slate-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-slate-ink">Kata Sandi</span>
              <input type="text" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-mono text-mono-sm text-slate-ink placeholder:text-slate-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <button type="submit" class="cursor-pointer mt-xs w-full inline-flex items-center justify-center rounded-lg bg-emerald-action px-lg min-h-10 text-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:bg-emerald-action-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-action">
              <span>Buat Akun Karyawan</span>
            </button>
          </form>
        </article>

        <!-- Right Card: Daftar Akun Karyawan -->
        <article class="bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-md">
          <header class="flex flex-col gap-xs">
            <h2 class="font-headline text-title-lg text-slate-ink">Daftar Akun Karyawan</h2>
            <p class="font-body text-body-sm text-slate-muted">Akun berikut dapat masuk ke Portal Karyawan untuk menambah dan memperbarui data supplier.</p>
          </header>

          <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse text-left">
              <thead>
                <tr class="border-b border-portal-border">
                  <th scope="col" class="py-sm pr-md font-label text-label-md text-slate-muted whitespace-nowrap">Nama</th>
                  <th scope="col" class="py-sm px-md font-label text-label-md text-slate-muted whitespace-nowrap">Jabatan</th>
                  <th scope="col" class="py-sm px-md font-label text-label-md text-slate-muted whitespace-nowrap">Email</th>
                  <th scope="col" class="py-sm px-md font-label text-label-md text-slate-muted whitespace-nowrap">Terdaftar</th>
                  <th scope="col" class="py-sm pl-md font-label text-label-md text-slate-muted text-center whitespace-nowrap">Hapus</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-portal-border">
                @forelse($karyawans as $karyawan)
                  <tr class="h-12 transition-colors duration-state-change hover:bg-portal-canvas">
                    <td class="py-xs pr-md font-body text-body-md text-slate-ink whitespace-nowrap">{{ $karyawan->name }}</td>
                    <td class="py-xs px-md whitespace-nowrap">
                      <span class="inline-block bg-notice-surface text-amber-accent font-label text-label-sm px-sm py-xs rounded-sm">
                        {{ $karyawan->jabatan ?? 'Staff Pengadaan' }}
                      </span>
                    </td>
                    <td class="py-xs px-md font-mono text-mono-sm text-slate-muted whitespace-nowrap">{{ $karyawan->email }}</td>
                    <td class="py-xs px-md font-body text-body-sm text-slate-muted whitespace-nowrap">
                      {{ $karyawan->created_at ? $karyawan->created_at->format('d M Y') : '-' }}
                    </td>
                    <td class="py-xs pl-md text-center">
                      <form action="{{ route('spk.karyawan.destroy', $karyawan->id) }}" method="POST" onsubmit="return confirm('Hapus akun karyawan {{ addslashes($karyawan->name) }}?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus akun {{ $karyawan->name }}" class="cursor-pointer inline-flex items-center justify-center rounded-sm p-xs text-slate-muted hover:text-error transition-colors duration-state-change">
                          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">delete</span>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="py-lg text-center font-body text-body-sm text-slate-muted">Belum ada akun karyawan terdaftar.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </article>
      </div>

    </main>
  </div>

  <!-- Hidden Form for Deleting Supplier (Avoids nested forms) -->
  <form id="delete-alternatif-form" action="" method="POST" class="hidden">
    @csrf
    @method('DELETE')
  </form>

  <!-- Modal: Tambah Supplier (Admin) -->
  <div id="add-supplier-modal" class="hidden fixed inset-0 z-50 bg-slate-ink/40 backdrop-blur-[1px] flex items-center justify-center p-md">
    <div class="w-full max-w-xl bg-surface border border-portal-border rounded-2xl p-lg shadow-xl flex flex-col gap-lg">
      <header class="flex items-center justify-between gap-md border-b border-portal-border pb-md">
        <h3 class="font-headline text-title-lg text-slate-ink">Tambah Supplier Baru</h3>
        <button type="button" onclick="toggleAddModal(false)" aria-label="Tutup modal" class="cursor-pointer rounded-lg p-xs text-slate-muted hover:bg-badge-surface hover:text-slate-ink">
          <span class="material-symbols-outlined text-title-lg">close</span>
        </button>
      </header>

      <form action="{{ route('spk.alternatif.store') }}" method="POST" class="flex flex-col gap-md">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-slate-ink">Kode</span>
            <input type="text" name="kode" value="{{ $nextKode }}" required class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-mono text-mono-sm text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
          </label>
          <label class="sm:col-span-2 flex flex-col gap-xs">
            <span class="font-label text-label-md text-slate-ink">Nama Supplier</span>
            <input type="text" name="nama" required placeholder="Nama toko atau pengrajin" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
          </label>
        </div>

        <label class="flex flex-col gap-xs">
          <span class="font-label text-label-md text-slate-ink">Keterangan / Lokasi (Opsional)</span>
          <input type="text" name="keterangan" placeholder="Contoh: Pengrajin kayu Yogyakarta" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md pt-xs">
          @foreach($kriterias as $k)
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-slate-ink">
                {{ $k->kode }}. {{ $k->nama }}
                <span class="text-slate-muted font-body text-label-sm">
                  ({{ $k->kode === 'C1' ? 'Hari' : ($k->kode === 'C3' ? 'Rp' : 'Skala 1–5') }})
                </span>
              </span>
              @if($k->kode === 'C3')
                <input type="number" step="1000" min="0" name="nilai[{{ $k->id }}]" required placeholder="150000" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-mono text-mono-sm text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
              @elseif($k->kode === 'C1')
                <input type="number" step="any" min="1" name="nilai[{{ $k->id }}]" required placeholder="3" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-mono text-mono-sm text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
              @else
                <select name="nilai[{{ $k->id }}]" required class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-10 font-body text-body-md text-slate-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                  <option value="5">5 — Sangat Baik</option>
                  <option value="4" selected>4 — Baik</option>
                  <option value="3">3 — Cukup</option>
                  <option value="2">2 — Kurang</option>
                  <option value="1">1 — Sangat Kurang</option>
                </select>
              @endif
            </label>
          @endforeach
        </div>

        <footer class="flex items-center justify-end gap-sm border-t border-portal-border pt-md mt-xs">
          <button type="button" onclick="toggleAddModal(false)" class="cursor-pointer rounded-lg border border-portal-border bg-surface px-md min-h-10 font-label text-label-md text-slate-muted hover:bg-badge-surface">
            Batal
          </button>
          <button type="submit" class="cursor-pointer rounded-lg bg-emerald-action px-lg min-h-10 text-on-primary font-label text-label-md hover:bg-emerald-action-hover">
            Simpan Supplier
          </button>
        </footer>
      </form>
    </div>
  </div>

  <script>
    function switchDashboardTab(tab) {
      var panelSmart = document.getElementById('panel-smart');
      var panelKaryawan = document.getElementById('panel-karyawan');
      var btnSmart = document.getElementById('tab-btn-smart');
      var btnKaryawan = document.getElementById('tab-btn-karyawan');

      if (tab === 'karyawan') {
        panelSmart.classList.add('hidden');
        panelKaryawan.classList.remove('hidden');
        btnSmart.classList.remove('border-primary', 'text-slate-ink');
        btnSmart.classList.add('border-transparent', 'text-slate-muted');
        btnKaryawan.classList.remove('border-transparent', 'text-slate-muted');
        btnKaryawan.classList.add('border-primary', 'text-slate-ink');
        history.replaceState(null, '', '#akun-karyawan');
      } else {
        panelKaryawan.classList.add('hidden');
        panelSmart.classList.remove('hidden');
        btnKaryawan.classList.remove('border-primary', 'text-slate-ink');
        btnKaryawan.classList.add('border-transparent', 'text-slate-muted');
        btnSmart.classList.remove('border-transparent', 'text-slate-muted');
        btnSmart.classList.add('border-primary', 'text-slate-ink');
        history.replaceState(null, '', '#hasil-smart');
      }
    }

    function toggleAddModal(show) {
      var modal = document.getElementById('add-supplier-modal');
      if (!modal) return;
      if (show) {
        modal.classList.remove('hidden');
      } else {
        modal.classList.add('hidden');
      }
    }

    function confirmDeleteAlternatif(actionUrl, nama) {
      if (confirm('Hapus data supplier "' + nama + '" dari matriks penilaian?')) {
        var form = document.getElementById('delete-alternatif-form');
        form.action = actionUrl;
        form.submit();
      }
    }

    // Live recalculation preview for Normalized Weights
    document.querySelectorAll('.bobot-input').forEach(function (input) {
      input.addEventListener('input', function () {
        var inputs = Array.from(document.querySelectorAll('.bobot-input'));
        var norms = Array.from(document.querySelectorAll('.norm-output'));
        var total = inputs.reduce(function (sum, el) {
          return sum + (parseFloat(el.value) || 0);
        }, 0);
        var kpiTotal = document.getElementById('kpi-total-bobot');
        if (kpiTotal) kpiTotal.textContent = total;
        inputs.forEach(function (el, idx) {
          var val = parseFloat(el.value) || 0;
          var norm = total > 0 ? (val / total) : 0;
          if (norms[idx]) norms[idx].textContent = norm.toFixed(3);
        });
      });
    });

    // Open karyawan tab automatically if URL hash matches
    if (window.location.hash === '#akun-karyawan') {
      switchDashboardTab('karyawan');
    }
  </script>

</body>
</html>