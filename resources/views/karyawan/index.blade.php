@php
  $kriterias = $kriterias ?? \App\Models\Kriteria::orderBy('id')->get();
  $alternatifs = $alternatifs ?? \App\Models\Alternatif::with('penilaians')->orderBy('id')->get();
  $matriks = $matriks ?? [];
  if (empty($matriks)) {
      foreach ($alternatifs as $alt) {
          foreach ($alt->penilaians as $p) {
              $matriks[$alt->id][$p->kriteria_id] = $p->nilai;
          }
      }
  }
  $nextKode = 'A' . ($alternatifs->count() + 1);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Karyawan — Bilary Gitar</title>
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
<body class="bg-portal-canvas text-on-surface font-body antialiased">

  <div class="min-h-screen w-full bg-portal-canvas flex flex-col">

    <!-- Sticky Top Navigation Bar -->
    <header class="sticky top-0 z-20 w-full bg-surface border-b border-portal-border">
      <div class="max-w-[1120px] mx-auto px-lg min-h-16 py-sm flex flex-wrap items-center justify-between gap-md">
        <!-- Left: Logo + Brand + Portal Badge -->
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
          <span class="font-headline text-title-lg text-on-surface">Bilary Gitar</span>
          <span class="bg-badge-surface text-on-badge font-label text-label-sm px-sm py-xs rounded-sm">Portal Karyawan</span>
        </div>

        <!-- Right: Staff Info + Logout Button -->
        <div class="flex items-center gap-md">
          <span class="font-body text-body-sm text-on-surface-muted">
            {{ auth()->user()->name }} &bull; {{ auth()->user()->jabatan ?? 'Staff Pengadaan' }}
          </span>
          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg border border-portal-border bg-surface px-md min-h-9 font-label text-label-md text-on-surface transition-colors duration-state-change ease-state-change hover:bg-badge-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-[1120px] mx-auto px-lg py-xl flex flex-col gap-lg">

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

      <!-- 1. Simple Light Info Notice -->
      <aside role="note" aria-label="Panduan Penilaian Skala" class="w-full bg-notice-surface border border-portal-border border-l-4 border-l-notice-border rounded-lg px-lg py-md">
        <p class="font-body text-body-sm text-on-surface text-pretty">
          <strong class="font-label text-label-md text-amber-accent">Panduan Penilaian Skala 1–5 (untuk C2, C4, C5):</strong>
          1 = Sangat Kurang, 2 = Kurang, 3 = Cukup, 4 = Baik, 5 = Sangat Baik.
        </p>
      </aside>

      <!-- 2. Card 1: Tambah Data Supplier Baru -->
      <section class="w-full bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-lg">
        <header>
          <h1 class="font-headline text-title-lg text-on-surface">Tambah Data Supplier Baru</h1>
        </header>

        <form id="add-supplier-form" class="flex flex-col gap-lg" action="{{ route('karyawan.supplier.store') }}" method="POST">
          @csrf
          <!-- Top Row: 3 Columns -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Kode Supplier</span>
              <input id="new-kode" name="kode" type="text" value="{{ old('kode', $nextKode) }}" required placeholder="A6" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-mono text-mono-sm text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Nama Supplier</span>
              <input id="new-nama" name="nama_supplier" type="text" value="{{ old('nama_supplier') }}" required placeholder="Nama toko atau pengrajin" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface">Keterangan / Lokasi</span>
              <input id="new-lokasi" name="keterangan" type="text" value="{{ old('keterangan') }}" placeholder="Opsional" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </label>
          </div>

          <!-- Criteria Row: 5 Columns -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-md">
            @foreach($kriterias as $k)
              <label class="flex flex-col gap-xs">
                <div class="flex flex-col">
                  <span class="font-label text-label-md text-on-surface">{{ $k->kode }}. {{ $k->nama }}</span>
                  <span class="font-body text-label-sm text-on-surface-muted">
                    @if($k->kode === 'C1')
                      Satuan: Hari
                    @elseif($k->kode === 'C3')
                      Satuan: Rupiah
                    @else
                      Skala 1 – 5
                    @endif
                  </span>
                </div>

                @if($k->kode === 'C1')
                  <input name="nilai[{{ $k->id }}]" type="number" step="any" min="1" value="{{ old('nilai.' . $k->id) }}" required placeholder="0" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-body text-body-md text-on-surface tabular-nums placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                @elseif($k->kode === 'C3')
                  <input name="nilai[{{ $k->id }}]" type="number" min="0" step="1000" value="{{ old('nilai.' . $k->id) }}" required placeholder="0" class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-body text-body-md text-on-surface tabular-nums placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                @else
                  <select name="nilai[{{ $k->id }}]" required class="w-full rounded-lg bg-surface border border-portal-border px-md py-sm min-h-11 font-body text-body-md text-on-surface transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Pilih skala</option>
                    <option value="1" @selected(old('nilai.' . $k->id) == '1')>1 — Sangat Kurang</option>
                    <option value="2" @selected(old('nilai.' . $k->id) == '2')>2 — Kurang</option>
                    <option value="3" @selected(old('nilai.' . $k->id) == '3')>3 — Cukup</option>
                    <option value="4" @selected(old('nilai.' . $k->id) == '4')>4 — Baik</option>
                    <option value="5" @selected(old('nilai.' . $k->id) == '5')>5 — Sangat Baik</option>
                  </select>
                @endif
              </label>
            @endforeach
          </div>

          <footer class="flex flex-wrap items-center justify-end gap-md pt-xs">
            <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg bg-emerald-action px-lg min-h-11 text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-emerald-action-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-action focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
              <span>Simpan Supplier Baru</span>
            </button>
          </footer>
        </form>
      </section>

      <!-- 3. Card 2: Perbarui Data Supplier Terdaftar -->
      <section class="w-full bg-surface border border-portal-border rounded-xl p-lg flex flex-col gap-lg">
        <header>
          <h2 class="font-headline text-title-lg text-on-surface">Perbarui Data Supplier Terdaftar</h2>
        </header>

        <form id="update-suppliers-form" class="flex flex-col gap-lg" action="{{ route('karyawan.penilaian.update') }}" method="POST">
          @csrf
          <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse text-left">
              <thead>
                <tr class="border-b border-portal-border">
                  <th scope="col" class="py-sm pr-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Kode</th>
                  <th scope="col" class="py-sm px-md font-label text-label-md text-on-surface-muted whitespace-nowrap">Nama Supplier</th>
                  @foreach($kriterias as $k)
                    <th scope="col" class="py-sm px-md font-label text-label-md text-on-surface-muted text-right whitespace-nowrap">
                      {{ $k->kode }} ({{ $k->kode === 'C1' ? 'Hari' : ($k->kode === 'C3' ? 'Harga Rp' : \Illuminate\Support\Str::words($k->nama, 1, '')) }})
                    </th>
                  @endforeach
                </tr>
              </thead>
              <tbody id="supplier-table-body" class="divide-y divide-portal-border">
                @foreach($alternatifs as $alt)
                  <tr class="h-12 transition-colors duration-state-change hover:bg-portal-canvas">
                    <td class="py-xs pr-md font-mono text-mono-sm text-on-surface whitespace-nowrap">{{ $alt->kode }}</td>
                    <td class="py-xs px-md font-body text-body-md text-on-surface whitespace-nowrap">{{ ($alt->nama_supplier ?? $alt->nama) }}</td>
                    @foreach($kriterias as $k)
                      @php
                        $rawVal = $matriks[$alt->id][$k->id] ?? 0;
                        $displayVal = is_numeric($rawVal) && floor($rawVal) == $rawVal ? (int) $rawVal : $rawVal;
                      @endphp
                      <td class="py-xs px-md text-right">
                        @if($k->kode === 'C3')
                          <input type="number" min="0" step="1000" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} untuk {{ ($alt->nama_supplier ?? $alt->nama) }}" class="w-28 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-9 text-right font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                        @elseif($k->kode === 'C1')
                          <input type="number" step="any" min="1" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} untuk {{ ($alt->nama_supplier ?? $alt->nama) }}" class="w-20 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-9 text-right font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                        @else
                          <input type="number" min="1" max="5" name="nilai[{{ $alt->id }}][{{ $k->id }}]" value="{{ $displayVal }}" aria-label="{{ $k->kode }} untuk {{ ($alt->nama_supplier ?? $alt->nama) }}" class="w-20 rounded-lg bg-surface border border-portal-border px-sm py-xs min-h-9 text-right font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                        @endif
                      </td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <footer class="flex flex-wrap items-center justify-end gap-md pt-xs">
            <button type="submit" class="cursor-pointer inline-flex items-center justify-center rounded-lg bg-primary px-lg min-h-11 text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
              <span>Simpan Perubahan Data</span>
            </button>
          </footer>
        </form>
      </section>

    </main>

  </div>

</body>
</html>