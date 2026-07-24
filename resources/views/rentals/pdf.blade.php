<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $rental->invoice_number }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #334155;
            line-height: 1.6;
            margin: 0;
            padding: 24px;
        }
        .header-table, .details-table, .items-table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 22px; font-weight: 900; color: #1e40af; letter-spacing: -0.5px; }
        .invoice-number { font-size: 18px; font-weight: 800; color: #0f172a; }
        .box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 14px;
            border-radius: 10px;
        }
        .items-table th {
            background-color: #0f172a;
            color: #fff;
            padding: 10px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .items-table td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        .total-row td {
            font-weight: 800;
            font-size: 14px;
            color: #2563eb;
            border-top: 2px solid #0f172a;
            padding-top: 12px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-muted { color: #64748b; font-size: 10px; }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }
        .car-image { width: 200px; height: 120px; object-fit: cover; border-radius: 8px; }
        .footer {
            margin-top: 32px;
            border-top: 1px solid #cbd5e1;
            padding-top: 12px;
            font-size: 10px;
            color: #94a3b8;
        }
        hr { border: none; border-top: 1px solid #e2e8f0; margin: 20px 0; }
    </style>
</head>
<body>

    <!-- Header: Brand & Invoice Info -->
    <table class="header-table" style="margin-bottom: 16px;">
        <tr>
            <td style="vertical-align: top;">
                <div class="brand">PyyRent</div>
                <div class="text-muted" style="margin-top: 4px;">
                    PT PyyRent Indonesia<br>
                    Jl. Raya Utama No. 88, Jakarta Selatan<br>
                    Telp: (021) 8899-7766 &nbsp;|&nbsp; Email: info@pyyrent.id
                </div>
            </td>
            <td class="text-right" style="vertical-align: top;">
                <div class="text-muted" style="font-weight: 700; letter-spacing: 0.08em; margin-bottom: 4px;">INVOICE OFFICIAL</div>
                <div class="invoice-number">{{ $rental->invoice_number }}</div>
                <div class="text-muted" style="margin-top: 4px;">
                    Tanggal: {{ $rental->created_at->format('d F Y') }}
                </div>
            </td>
        </tr>
    </table>

    <hr>

    <!-- Car Image + Details Row -->
    <table class="header-table" style="margin-bottom: 16px;">
        <tr>
            <td style="vertical-align: top; width: 220px; padding-right: 16px;">
                <img src="{{ public_path($rental->car->image_url ?: 'images/cars/default.jpg') }}" alt="{{ $rental->car->name }}" class="car-image">
            </td>
            <td style="vertical-align: top;">
                <div style="font-size: 10px; font-weight: 800; color: #2563eb; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 4px;">{{ $rental->car->brand }}</div>
                <div style="font-size: 18px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">{{ $rental->car->name }}</div>
                <table style="font-size: 10px; color: #475569;">
                    <tr>
                        <td style="padding: 2px 12px 2px 0;"><strong>Plat Nomor:</strong> {{ $rental->car->plat_nomor }}</td>
                        <td style="padding: 2px 12px 2px 0;"><strong>Transmisi:</strong> {{ $rental->car->transmission }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 12px 2px 0;"><strong>Bahan Bakar:</strong> {{ $rental->car->fuel_type }}</td>
                        <td style="padding: 2px 12px 2px 0;"><strong>Kapasitas:</strong> {{ $rental->car->seats }} Kursi</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top: 8px;">
                            <strong>Periode Sewa:</strong>
                            {{ $rental->start_date->format('d/m/Y') }} s/d {{ $rental->end_date->format('d/m/Y') }}
                            ({{ $rental->total_days }} Hari)
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <hr>

    <!-- Customer + Payment Details -->
    <table class="details-table" style="margin-bottom: 16px;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                <div class="box">
                    <strong style="display: block; color: #0f172a; margin-bottom: 6px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Data Pelanggan</strong>
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a;">{{ $rental->customer_name }}</div>
                    <div class="text-muted" style="margin-top: 4px; font-size: 11px;">
                        <div>NIK: {{ $rental->customer_nik }}</div>
                        <div>No. HP: {{ $rental->customer_phone }}</div>
                        <div>Email: {{ $rental->customer_email }}</div>
                    </div>
                </div>
            </td>
            <td style="width: 50%; vertical-align: top; padding-left: 10px;">
                <div class="box">
                    <strong style="display: block; color: #0f172a; margin-bottom: 6px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Status & Pembayaran</strong>
                    <div style="font-size: 11px;">
                        <div style="margin-bottom: 4px;">Status: <strong>{{ $rental->status }}</strong></div>
                        <div>Metode: {{ $rental->payment_method }}</div>
                        <div>Rekening: BCA 123-456-7890 a.n PyyRent</div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Deskripsi Sewa</th>
                <th class="text-center">Durasi</th>
                <th class="text-right">Harga / Hari</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $rental->car->brand }} {{ $rental->car->name }}</strong>
                    <div class="text-muted">{{ $rental->start_date->format('d/m/Y') }} s/d {{ $rental->end_date->format('d/m/Y') }}</div>
                </td>
                <td class="text-center"><strong>{{ $rental->total_days }} Hari</strong></td>
                <td class="text-right">{{ $rental->car->formatted_price }}</td>
                <td class="text-right"><strong>{{ $rental->formatted_total_price }}</strong></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right" style="padding-right: 12px;">TOTAL BIAYA SEWA:</td>
                <td class="text-right">{{ $rental->formatted_total_price }}</td>
            </tr>
        </tbody>
    </table>

    @if($rental->notes)
        <div class="box" style="margin-top: 16px;">
            <strong style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; color: #475569;">Catatan Tambahan</strong>
            <div style="margin-top: 4px; font-size: 11px;">{{ $rental->notes }}</div>
        </div>
    @endif

    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td>
                    * Bukti invoice ini sah dan diterbitkan secara otomatis oleh Sistem PyyRent.<br>
                    Harap membawa KTP asli saat pengambilan kendaraan.
                </td>
                <td class="text-right" style="vertical-align: bottom; padding-bottom: 4px;">
                    <strong style="font-size: 12px; color: #334155;">PyyRent Official</strong>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
