<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">

  <style>
    body {
      font-family: "Times New Roman", serif;
      font-size: 11px;
    }

    h3 {
      text-align: center;
      margin-bottom: 12px;
      line-height: 1.3;
    }

    table.main {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    table.main th,
    table.main td {
      border: 1px solid #000;
      padding: 6px;
      vertical-align: middle;
      word-wrap: break-word;
    }

    table.main th {
      white-space: nowrap;
      text-align: center;
      font-weight: bold;
    }

    .center {
      text-align: center;
    }

    .bidang {
      text-align: center;
      font-weight: bold;
    }

    .rumus {
      text-align: center;
    }

    .nilai-masuk {
      text-align: center;
      font-size: 10px;
    }

    /* Hilangkan semua border di tabel rumus */
    table.rumus-table,
    table.rumus-table td {
      border: none !important;
      padding: 2px 6px;
    }

    /* ===========================
   RUMUS PECAHAN PEARLS
   =========================== */

    .rumus-table {
      border-collapse: collapse;
    }

    .rumus-pembilang,
    .rumus-penyebut {
      text-align: center;
      font-weight: bold;
      padding: 2px 8px;
      /* white-space: nowrap; */
    }

    .rumus-garis {
      border-top: 1.5px solid #000;
      /* Garis horizontal pecahan */
      height: 2px;
      /* Tebal garis */
      width: 100%;
    }

    .rumus-x100 {
      padding-left: 6px;
      font-size: 10px;
      vertical-align: middle;
      white-space: nowrap;
    }
  </style>
</head>

<body>

  <h3>
    {{ strtoupper($koperasi->nama ?? 'NAMA KOPERASI') }}<br>
    {{ strtoupper($judul ?? 'LAPORAN') }}<br>
    {{ $periode ?? '-' }}
  </h3>

  <table class="main">
    <thead>
      <tr>
        <th width="15%">BIDANG</th>
        <th width="5%"></th>
        <th width="48%">RUMUS</th>
        <th width="9%">TARGET</th>
        <th width="13%">NILAI MASUK</th>
        <th width="10%">HASIL (%)</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($rows as $row)
      <tr>
        @if ($row['show_bidang'])
        <td class="bidang" rowspan="{{ $row['rowspan'] }}">
          {{ $row['bidang'] }}
        </td>
        @endif

        <td class="center">{{ $row['kode'] }}</td>

        <!-- ================= RUMUS PECAHAN ================= -->
        <td class="rumus">
          <table class="rumus-table" style="margin:0 auto; border-collapse:collapse; display:inline-table;">

            <!-- PEMBILANG -->
            <tr>
              <td class="rumus-pembilang">
                {{ $row['rumus_pembilang'] }}
              </td>
              <!-- x100 di kanan -->
              <td rowspan="3" class="rumus-x100">× 100</td>
            </tr>

            <!-- GARIS PEMBAGI -->
            <tr>
              <div style="border-top:1px solid #000; margin:3px 6px;"></div>
            </tr>

            <!-- PENYEBUT -->
            <tr>
              <td class="rumus-penyebut">
                {{ $row['rumus_penyebut'] }}
              </td>
            </tr>

          </table>
        </td>

        <!-- ================================================= -->

        <td class="center">
          {{ $row['target'] }}
        </td>

        <!-- NILAI MASUK (PECAHAN ANGKA) -->
        <td class="nilai-masuk">
          <div>{{ number_format($row['pembilang'], 0, ',', '.') }}</div>
          <div style="border-top:1px solid #000; margin:3px 6px;"></div>
          <div>{{ number_format($row['penyebut'], 0, ',', '.') }}</div>
        </td>

        <td class="center">
          {{ rtrim(rtrim(number_format($row['hasil'], 2, ',', '.'), '0'), ',') }}
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

</body>

</html>