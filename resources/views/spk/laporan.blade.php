<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Hasil Keputusan Pemilihan Supplier — Bilary Gitar</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'walnut-brown': '#4A2E1B',
            'walnut-deep': '#2D1605',
            'amber-gold': '#D97706',
            'card-white': '#FFFFFF',
            'border-slate': '#E2E8F0',
            'charcoal-ink': '#0F172A',
            'slate-muted': '#475569',
            'slate-subtle': '#F1F5F9',
            'mahogany-amber': '#B45309',
            'mahogany-deep': '#92400E',
            'emerald-deep': '#047857',
            'emerald-tint': '#ECFDF5',
            'rose-deep': '#BE123C',
            'light-surface-card': '#FAF9F6',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '8px',
            'md': '12px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
          },
          fontFamily: {
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"Fira Code"', 'monospace'],
          },
          fontSize: {
            'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '-0.15px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
            'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
  <style>
    @media print {
      @page {
        size: A4 portrait;
        margin: 14mm;
      }
      body {
        background-color: #FFFFFF !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>
</head>
<body class="bg-card-white text-charcoal-ink font-body antialiased">
  <!-- Floating Action Bar (Otomatis hilang saat dicetak / Save as PDF) -->
  <div class="no-print bg-slate-subtle border-b border-border-slate py-gutter-sm px-gutter-lg flex items-center justify-between max-w-[840px] mx-auto mt-gutter-md rounded-md">
    <span class="font-body text-body-sm text-slate-muted">Pratinjau Dokumen Laporan Resmi (Ukuran Kertas A4)</span>
    <div class="flex items-center gap-gutter-sm">
      <button type="button" onclick="window.print()" class="rounded-sm bg-mahogany-amber px-gutter-md py-gutter-xs font-label text-label-md text-card-white hover:bg-mahogany-deep">
        Cetak / Simpan PDF
      </button>
      <button type="button" onclick="window.close()" class="rounded-sm border border-border-slate bg-card-white px-gutter-md py-gutter-xs font-label text-label-md text-charcoal-ink hover:bg-slate-subtle">
        Tutup
      </button>
    </div>
  </div>

  <main class="min-h-screen max-w-[840px] mx-auto bg-card-white px-gutter-xl py-gutter-xl flex flex-col gap-gutter-lg">
    <!-- Document Header (Kop Laporan) -->
    <header class="flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <!-- Minimalist Guitar Emblem -->
          <div class="w-14 h-14 rounded-md overflow-hidden border-2 border-charcoal-ink shadow-sm shrink-0 bg-walnut-deep">
            <img src="{{ asset('images/logo-bilary.jpg') }}" alt="Logo Bilary Gitar" class="w-full h-full object-cover">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-mahogany-amber tracking-widest uppercase">
              BILARY GITAR MANUFACTURING
            </span>
            <h1 class="font-headline text-title-lg text-charcoal-ink">
              LAPORAN EVALUASI &amp; PEMERINGKATAN SUPPLIER (METODE SMART)
            </h1>
            <p class="font-body text-body-sm text-slate-muted">
              Sistem Informasi Manajemen Pengadaan &amp; Rantai Pasok Bahan Baku Gitar
            </p>
          </div>
        </div>

        <div class="flex flex-col items-end shrink-0 text-right gap-gutter-xs">
          <span class="font-mono text-mono-sm text-charcoal-ink">NO: SPK/BG/{{ now()->format('Y/m') }}-01</span>
          <span class="font-body text-body-sm text-slate-muted">Tanggal: {{ now()->translatedFormat('d F Y') }}</span>
        </div>
      </div>

      <!-- Crisp Double Horizontal Divider Line -->
      <div class="flex flex-col gap-gutter-xs" aria-hidden="true">
        <div class="border-t-2 border-charcoal-ink"></div>
        <div class="border-t border-charcoal-ink"></div>
      </div>
    </header>

    <!-- Executive Summary Box -->
    @if(count($ranking) > 0)
    <section aria-label="Ringkasan Keputusan Eksekutif">
      <div class="rounded-sm bg-light-surface-card border border-border-slate p-gutter-md flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-mahogany-deep uppercase tracking-wider">
          Ringkasan Keputusan Eksekutif
        </span>
        <p class="font-body text-body-md text-charcoal-ink text-pretty">
          Berdasarkan analisis multikriteria metode SMART dengan prioritas utama pada ketepatan waktu pengiriman, supplier yang direkomendasikan sebagai mitra utama adalah <strong>{{ $ranking[0]['nama_supplier'] }} ({{ $ranking[0]['kode'] }})</strong> dengan nilai akhir <strong>{{ number_format($ranking[0]['nilai_akhir'], 4, ',', '.') }}</strong>.
        </p>
      </div>
    </section>
    @endif

    <!-- Tabel 1: Bobot Kriteria Ternormalisasi -->
    <section aria-label="Tabel 1 Bobot Kriteria Ternormalisasi" class="flex flex-col gap-gutter-sm">
      <h2 class="font-title text-title-md text-charcoal-ink">
        Tabel 1. Bobot Kriteria Ternormalisasi
      </h2>
      <table class="w-full text-left border-collapse border border-border-slate">
        <thead>
          <tr class="bg-slate-subtle border-b border-border-slate text-charcoal-ink">
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md">Kode</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md">Nama Kriteria</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md text-center">Tipe</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md text-right">Bobot Awal</th>
            <th class="py-gutter-xs px-gutter-sm font-label text-label-md text-right">Normalisasi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-slate">
          @foreach($kriterias as $k)
          <tr>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate font-mono text-mono-sm">{{ $k->kode }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate font-body text-body-sm">{{ $k->nama }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate text-center font-label text-label-md {{ $k->tipe === 'Cost' ? 'text-rose-deep' : 'text-emerald-deep' }}">
              {{ $k->tipe }}
            </td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate text-right font-mono text-mono-sm tabular-nums">{{ $k->bobot_awal }}</td>
            <td class="py-gutter-xs px-gutter-sm text-right font-mono text-mono-sm tabular-nums">{{ number_format($bobotNormal[$k->id], 3) }}</td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="bg-slate-subtle border-t-2 border-border-slate">
            <td colspan="3" class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md text-charcoal-ink">Total</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate text-right font-mono text-mono-sm text-charcoal-ink tabular-nums">{{ $totalBobot }}</td>
            <td class="py-gutter-xs px-gutter-sm text-right font-mono text-mono-sm text-charcoal-ink tabular-nums">1.000</td>
          </tr>
        </tfoot>
      </table>
    </section>

    <!-- Tabel 2: Data Parameter Riil & Nilai Utility -->
    <section aria-label="Tabel 2 Data Parameter Riil dan Nilai Utility" class="flex flex-col gap-gutter-sm">
      <h2 class="font-title text-title-md text-charcoal-ink">
        Tabel 2. Data Parameter Riil &amp; Nilai Utility u(ai)
      </h2>
      <table class="w-full text-left border-collapse border border-border-slate">
        <thead>
          <tr class="bg-slate-subtle border-b border-border-slate text-charcoal-ink">
            <th class="py-gutter-xs px-gutter-xs border-r border-border-slate font-label text-label-md">Kode</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md">Supplier</th>
            @foreach($kriterias as $k)
              <th class="py-gutter-xs px-gutter-xs border-r border-border-slate font-label text-label-md text-right">{{ $k->kode }}</th>
            @endforeach
            @foreach($kriterias as $k)
              <th class="py-gutter-xs px-gutter-xs {{ !$loop->last ? 'border-r border-border-slate' : '' }} font-label text-label-md text-right">u({{ $k->kode }})</th>
            @endforeach
          </tr>
        </thead>
        <tbody class="divide-y divide-border-slate">
          @php $topKode = count($ranking) > 0 ? $ranking[0]['kode'] : ''; @endphp
          @foreach($matriks as $row)
          @php $isTop = $row['kode'] === $topKode; @endphp
          <tr class="{{ $isTop ? 'bg-emerald-tint/40' : '' }}">
            <td class="py-gutter-xs px-gutter-xs border-r border-border-slate font-mono text-mono-sm {{ $isTop ? 'text-emerald-deep font-semibold' : '' }}">{{ $row['kode'] }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate {{ $isTop ? 'font-label text-label-md text-charcoal-ink' : 'font-body text-body-sm' }}">{{ $row['nama_supplier'] }}</td>
            @foreach($kriterias as $k)
              <td class="py-gutter-xs px-gutter-xs border-r border-border-slate text-right font-mono text-mono-sm tabular-nums">
                {{ $k->kode === 'C3' ? number_format($row['mentah'][$k->kode], 0, ',', '.') : $row['mentah'][$k->kode] }}
              </td>
            @endforeach
            @foreach($kriterias as $k)
              <td class="py-gutter-xs px-gutter-xs {{ !$loop->last ? 'border-r border-border-slate' : '' }} text-right font-mono text-mono-sm {{ $isTop ? 'text-emerald-deep font-semibold' : 'text-slate-muted' }} tabular-nums">
                {{ number_format($row['utility'][$k->kode], 4) }}
              </td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </section>

    <!-- Tabel 3: Hasil Pemeringkatan Akhir -->
    <section aria-label="Tabel 3 Hasil Pemeringkatan Akhir" class="flex flex-col gap-gutter-sm">
      <h2 class="font-title text-title-md text-charcoal-ink">
        Tabel 3. Hasil Pemeringkatan Akhir
      </h2>
      <table class="w-full text-left border-collapse border border-border-slate">
        <thead>
          <tr class="bg-slate-subtle border-b border-border-slate text-charcoal-ink">
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md text-center">Peringkat</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md">Kode</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md">Nama Supplier</th>
            <th class="py-gutter-xs px-gutter-sm border-r border-border-slate font-label text-label-md text-right">Nilai Akhir</th>
            <th class="py-gutter-xs px-gutter-sm font-label text-label-md">Keterangan Keputusan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-slate">
          @foreach($ranking as $r)
          @php $isFirst = $r['peringkat'] === 1; @endphp
          <tr class="{{ $isFirst ? 'bg-emerald-tint/50' : '' }}">
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate text-center font-label text-label-md {{ $isFirst ? 'text-emerald-deep' : 'text-charcoal-ink' }}">{{ $r['peringkat'] }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate font-mono text-mono-sm {{ $isFirst ? 'text-emerald-deep font-semibold' : '' }}">{{ $r['kode'] }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate {{ $isFirst ? 'font-label text-label-md text-charcoal-ink' : 'font-body text-body-sm' }}">{{ $r['nama_supplier'] }}</td>
            <td class="py-gutter-xs px-gutter-sm border-r border-border-slate text-right font-mono text-mono-sm {{ $isFirst ? 'text-emerald-deep font-semibold' : '' }} tabular-nums">{{ number_format($r['nilai_akhir'], 4) }}</td>
            <td class="py-gutter-xs px-gutter-sm {{ $isFirst ? 'font-label text-label-md text-emerald-deep' : 'font-body text-body-sm text-slate-muted' }}">
              {{ $isFirst ? 'Supplier Utama (Direkomendasikan)' : 'Supplier Cadangan ' . ($r['peringkat'] - 1) }}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </section>

    <!-- Signature Block (Kolom Pengesahan) -->
    <footer class="mt-auto pt-gutter-lg flex items-end justify-end">
      <div class="w-72 flex flex-col gap-gutter-sm text-left">
        <div class="flex flex-col">
          <span class="font-body text-body-sm text-slate-muted">Yogyakarta, {{ now()->translatedFormat('d F Y') }}</span>
          <span class="font-label text-label-md text-charcoal-ink">Manajer Pengadaan &amp; Produksi Bilary Gitar</span>
        </div>

        <div class="flex items-center justify-between gap-gutter-md py-gutter-md">
          <div class="w-24 h-16 rounded-full border border-dashed border-border-slate flex items-center justify-center text-center p-gutter-xs">
            <span class="font-body text-body-sm text-slate-muted">Stempel Perusahaan</span>
          </div>
          <div class="flex-1 h-16"></div>
        </div>

        <div class="border-t border-charcoal-ink pt-gutter-xs flex flex-col">
          <span class="font-label text-label-md text-charcoal-ink">( .................................................. )</span>
          <span class="font-body text-body-sm text-slate-muted">NIP. BG-MGR-001</span>
        </div>
      </div>
    </footer>
  </main>

  <script>
    window.addEventListener('load', function () {
      window.print();
    });
  </script>
</body>
</html>