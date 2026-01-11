<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <style>
    @page { margin: 16px 18px; }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      color: #111;
      line-height: 1.25;
    }

    .row { width: 100%; }
    .muted { color:#666; font-size:10px; }
    .mono { font-family: DejaVu Sans Mono, monospace; }

    .header {
      margin-bottom: 10px;
      padding-bottom: 10px;
      border-bottom: 1px solid #e5e5e5;
    }

    .title {
      font-size: 14px;
      font-weight: 700;
      margin: 0;
    }

    .meta-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }
    .meta-table td {
      vertical-align: top;
      padding: 0;
    }
    .meta-right {
      text-align: right;
      white-space: nowrap;
    }

    .box {
      border: 1px solid #e5e5e5;
      border-radius: 8px;
      padding: 10px;
      margin: 10px 0 12px 0;
    }
    .box-table {
      width: 100%;
      border-collapse: collapse;
    }
    .box-table td {
      padding: 2px 0;
      vertical-align: top;
    }
    .box-label {
      width: 92px;
      color: #333;
      white-space: nowrap;
    }

    table.items {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }
    table.items th, table.items td {
      padding: 7px 0;
      border-bottom: 1px solid #ededed;
      vertical-align: top;
    }
    table.items thead th {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: .4px;
      color: #666;
      border-bottom: 1px solid #e5e5e5;
      padding-top: 0;
    }

    .col-name { width: 58%; padding-right: 10px; }
    .col-price { width: 14%; text-align: right; white-space: nowrap; }
    .col-qty { width: 8%; text-align: right; white-space: nowrap; }
    .col-sub { width: 20%; text-align: right; white-space: nowrap; }

    .drug { font-weight: 600; }
    .inst { margin-top: 2px; }

    .summary {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    .summary td {
      padding: 7px 0;
      border-bottom: 1px solid #ededed;
      vertical-align: top;
    }
    .summary .label { text-align: right; color: #333; }
    .summary .value { text-align: right; white-space: nowrap; width: 160px; }
    .summary .total td {
      border-bottom: 1px solid #e5e5e5;
      font-weight: 700;
      padding-top: 10px;
      padding-bottom: 10px;
    }

    .footer {
      margin-top: 14px;
      padding-top: 10px;
      border-top: 1px dashed #d7d7d7;
      font-size: 10px;
      color: #555;
    }
  </style>
</head>
<body>
  @php
    $total = 0;
  @endphp

  <!-- HEADER -->
  <div class="header">
    <div class="row">
      <div>
        <p class="title">RS Mini — Resi Pembayaran Resep</p>
        <div class="muted">
          Resi: <span class="mono"><b>{{ $p->receipt_no }}</b></span>
        </div>
      </div>

      <table class="meta-table">
        <tr>
          <td></td>
          <td class="meta-right">
            <div><b>{{ $p->paid_at?->format('d M Y H:i') }}</b></div>
            <div class="muted">Metode: {{ strtoupper($p->payment_method ?? '-') }}</div>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <!-- INFO BOX -->
  <div class="box">
    <table class="box-table">
      <tr>
        <td class="box-label"><b>Pasien</b></td>
        <td>: {{ $p->examination->patient->name }} <span class="muted">(MR: <span class="mono">{{ $p->examination->patient->medical_record_no }}</span>)</span></td>
      </tr>
      <tr>
        <td class="box-label"><b>Dokter</b></td>
        <td>: {{ $p->doctor->name }}</td>
      </tr>
      <tr>
        <td class="box-label"><b>Waktu Periksa</b></td>
        <td>: {{ $p->examination->examined_at?->format('d M Y H:i') }}</td>
      </tr>
    </table>
  </div>

  <!-- ITEMS TABLE -->
  <table class="items">
    <thead>
      <tr>
        <th class="col-name">Obat</th>
        <th class="col-price">Harga</th>
        <th class="col-qty">Qty</th>
        <th class="col-sub">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($p->items as $it)
        @php
          $price = (int) $it->unit_price;
          $qty = (int) $it->qty;
          $sub = $price * $qty;
          $total += $sub;
        @endphp

        <tr>
          <td class="col-name">
            <div class="drug">{{ $it->drug_name ?? $it->medicine_id }}</div>
            @if(!empty($it->instruction))
              <div class="muted inst">{{ $it->instruction }}</div>
            @endif
          </td>

          <td class="col-price">Rp {{ number_format($price, 0, ',', '.') }}</td>
          <td class="col-qty">{{ $qty }} {{ $it->unit }}</td>
          <td class="col-sub">Rp {{ number_format($sub, 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <!-- SUMMARY -->
  <table class="summary">
    <tr class="total">
      <td class="label">TOTAL</td>
      <td class="value">Rp {{ number_format($total, 0, ',', '.') }}</td>
    </tr>

    @if(($p->payment_method ?? '') === 'cash')
      <tr>
        <td class="label">Uang diterima</td>
        <td class="value">Rp {{ number_format((int)($p->cash_received ?? 0), 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">Kembalian</td>
        <td class="value">Rp {{ number_format((int)($p->change_amount ?? 0), 0, ',', '.') }}</td>
      </tr>
    @else
      <tr>
        <td class="label">Pembayaran</td>
        <td class="value">Transfer</td>
      </tr>
    @endif
  </table>

  <!-- FOOTER -->
  <div class="footer">
    Petugas (Apoteker): <b>{{ optional($p->servedByUser)->name ?? '-' }}</b>
    <span class="muted"> • Dicetak: {{ now()->format('d M Y H:i') }}</span>
  </div>
</body>
</html>
