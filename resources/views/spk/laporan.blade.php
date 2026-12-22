<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Evaluasi Supplier — Bilary Gitar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @page { size: A4; margin: 14mm; }
    @media print {
      body { background: #FFFFFF !important; }
      .no-print { display: none !important; }
      .sheet { box-shadow: none !important; border: none !important; margin: 0 !important; padding: 0 !important; max-width: none !important; }
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased py-8 px-4">

  <!-- Action Bar (hidden when printing) -->
  <div class="no-print max-w-[820px] mx-auto mb-4 flex items-center justify-between gap-4">
    <a href="{{ route('spk.index', ['step' => $hasil ? 4 : 3]) }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">
      ← Kembali ke Aplikasi
    </a>
    @if($hasil && !empty($hasil['rekap']))
      <button type="button" onclick="window.print()" class="px-5 py-2 rounded bg-[#4A2E1B] text-white text-sm font-semibold hover:opacity-90 cursor-pointer">
        Cetak / Simpan PDF (A4)
      </button>
    @endif
  </div>

  <!-- A4 Sheet -->
  <main class="sheet max-w-[820px] mx-auto bg-white border border-slate-200 shadow-sm p-10 flex flex-col gap-6">
    <!-- Letterhead -->
    <header class="flex items-center gap-4 border-b-2 border-slate-900 pb-4">
      <div class="w-14 h-14 rounded bg-[#4A2E1B] text-white flex items-center justify-center font-bold text-lg overflow-hidden shrink-0">
        <img src="{{ asset('images/logo-bilary.jpg') }}" alt="Logo Bilary Gitar" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <span class="hidden">BG</span>
      </div>
      <div>
        <h1 class="text-xl font-bold tracking-tight text-slate-900">BILARY GITAR</h1>
        <p class="text-sm text-slate-600">Sistem Pendukung Keputusan Pemilihan Supplier — Metode SMART</p>
        <p class="text-xs text-slate-500">Divisi Pengadaan Bahan Baku &amp; Komponen Produksi</p>
      </div>
    </header>

    @if(!$hasil || !$periode || empty($hasil['rekap']))
      <div class="py-12 text-center text-slate-600 text-sm">
        Belum ada periode evaluasi yang diproses. Kembali ke Langkah 3 untuk memilih periode dan menghitung peringkat terlebih dahulu.
      </div>
    @else
      <section class="text-center">
        <h2 class="text-base font-bold uppercase tracking-wide">Laporan Hasil Evaluasi Supplier Periodik</h2>
        <p class="text-sm text-slate-600 mt-1">Periode: <strong>{{ $periode['label'] }}</strong> ({{ $hasil['totalTransaksi'] }} transaksi dari {{ count($hasil['rekap']) }} supplier)</p>
      </section>

      <!-- Highlight Pemenang -->
      @php $top = $hasil['topSupplier']; @endphp
      <section class="border border-emerald-700 bg-emerald-50/60 rounded p-4 flex flex-wrap items-center justify-between gap-4">
        <div>
          <p class="text-xs uppercase tracking-wide text-emerald-800 font-semibold">Rekomendasi Prioritas Utama (Peringkat #1)</p>
          <p class="text-lg font-bold text-slate-900">{{ $top['nama'] }} ({{ $top['kode'] }})</p>
          <p class="text-xs text-slate-600">Total {{ $top['jumlah_kirim'] }}x pengiriman • {{ number_format($top['total_pcs'], 0, ',', '.') }} pcs dipasok</p>
        </div>
        <div class="text-right">
          <p class="text-xs text-slate-600">Skor Akhir SMART</p>
          <p class="text-2xl font-mono font-bold text-emerald-800">{{ number_format($top['skor'], 4) }}</p>
        </div>
      </section>

      <!-- 1. Kriteria & Bobot -->
      <section class="flex flex-col gap-2">
        <h3 class="text-sm font-bold text-slate-900">1. Kriteria &amp; Normalisasi Bobot</h3>
        <table class="w-full text-xs border-collapse border border-slate-300">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-300 px-2 py-1.5 text-left">Kode</th>
              <th class="border border-slate-300 px-2 py-1.5 text-left">Kriteria</th>
              <th class="border border-slate-300 px-2 py-1.5 text-center">Sifat</th>
              <th class="border border-slate-300 px-2 py-1.5 text-center">Agregasi</th>
              <th class="border border-slate-300 px-2 py-1.5 text-right">Bobot Awal</th>
              <th class="border border-slate-300 px-2 py-1.5 text-right">Normalisasi (w<sub>j</sub>)</th>
            </tr>
          </thead>
          <tbody>
            @foreach($hasil['kriterias'] as $k)
              @php
                $wCol = $hasil['weightCol'];
                $cfg = $hasil['meta'][$k->kode] ?? ['agg_label' => 'Avg', 'satuan' => ''];
              @endphp
              <tr>
                <td class="border border-slate-300 px-2 py-1.5 font-mono">{{ $k->kode }}</td>
                <td class="border border-slate-300 px-2 py-1.5">{{ $k->nama }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-center">{{ ucfirst($k->tipe) }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-center">{{ $cfg['agg_label'] }} ({{ $cfg['satuan'] }})</td>
                <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">{{ \App\Services\SmartService::formatAngka((float) ($k->{$wCol} ?? 0), 2) }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">{{ number_format($hasil['normBobot'][$k->id] ?? 0, 4) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </section>

      <!-- 2. Matriks Akumulasi -->
      <section class="flex flex-col gap-2">
        <h3 class="text-sm font-bold text-slate-900">2. Rekap Akumulasi Penilaian Supplier</h3>
        <table class="w-full text-xs border-collapse border border-slate-300">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-300 px-2 py-1.5 text-left">Kode</th>
              <th class="border border-slate-300 px-2 py-1.5 text-left">Supplier</th>
              <th class="border border-slate-300 px-2 py-1.5 text-center">Kirim</th>
              @foreach($hasil['kriterias'] as $k)
                <th class="border border-slate-300 px-2 py-1.5 text-right">{{ $k->kode }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($hasil['rekap'] as $row)
              <tr>
                <td class="border border-slate-300 px-2 py-1.5 font-mono">{{ $row['kode'] }}</td>
                <td class="border border-slate-300 px-2 py-1.5">{{ $row['nama'] }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-center font-mono">{{ $row['jumlah_kirim'] }}x</td>
                @foreach($hasil['kriterias'] as $k)
                  @php $val = $row['nilai'][$k->id] ?? 0; @endphp
                  <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">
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
      </section>

      <!-- 3. Matriks Utility -->
      <section class="flex flex-col gap-2">
        <h3 class="text-sm font-bold text-slate-900">3. Matriks Nilai Utility u<sub>j</sub>(a<sub>i</sub>)</h3>
        <table class="w-full text-xs border-collapse border border-slate-300">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-300 px-2 py-1.5 text-left">Kode</th>
              @foreach($hasil['kriterias'] as $k)
                <th class="border border-slate-300 px-2 py-1.5 text-right">{{ $k->kode }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($hasil['rekap'] as $altId => $row)
              <tr>
                <td class="border border-slate-300 px-2 py-1.5 font-mono">{{ $row['kode'] }}</td>
                @foreach($hasil['kriterias'] as $k)
                  <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">{{ number_format($hasil['utility'][$altId][$k->id] ?? 0, 4) }}</td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </section>

      <!-- 4. Peringkat Akhir -->
      <section class="flex flex-col gap-2">
        <h3 class="text-sm font-bold text-slate-900">4. Peringkat Akhir Supplier</h3>
        <table class="w-full text-xs border-collapse border border-slate-300">
          <thead>
            <tr class="bg-slate-100">
              <th class="border border-slate-300 px-2 py-1.5 text-center">Rank</th>
              <th class="border border-slate-300 px-2 py-1.5 text-left">Kode</th>
              <th class="border border-slate-300 px-2 py-1.5 text-left">Nama Supplier</th>
              <th class="border border-slate-300 px-2 py-1.5 text-right">Total Pasokan</th>
              <th class="border border-slate-300 px-2 py-1.5 text-right">Skor Akhir</th>
              <th class="border border-slate-300 px-2 py-1.5 text-center">Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($hasil['peringkat'] as $idx => $item)
              <tr class="{{ $idx === 0 ? 'bg-emerald-50 font-semibold' : '' }}">
                <td class="border border-slate-300 px-2 py-1.5 text-center font-mono">#{{ $idx + 1 }}</td>
                <td class="border border-slate-300 px-2 py-1.5 font-mono">{{ $item['kode'] }}</td>
                <td class="border border-slate-300 px-2 py-1.5">{{ $item['nama'] }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">{{ number_format($item['total_pcs'], 0, ',', '.') }} pcs</td>
                <td class="border border-slate-300 px-2 py-1.5 text-right font-mono">{{ number_format($item['skor'], 4) }}</td>
                <td class="border border-slate-300 px-2 py-1.5 text-center">{{ $idx === 0 ? 'Prioritas Utama' : 'Cadangan' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </section>

      <!-- Signature -->
      <footer class="pt-6 flex justify-end">
        <div class="w-56 text-center text-xs">
          <p>Yogyakarta, {{ $tanggalCetak }}</p>
          <p class="mt-1">Pengelola Pengadaan Bilary Gitar,</p>
          <div class="h-16"></div>
          <p class="font-bold underline">{{ auth()->user()->name }}</p>
        </div>
      </footer>
    @endif
  </main>

</body>
</html>
