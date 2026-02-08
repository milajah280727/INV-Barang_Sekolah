<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Barcode Kecil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Ukuran Kertas Custom (Width x Height) */
        @page {
            size: 62mm 26mm; /* Atur ukuran kertas di sini */
            margin: 0;
        }

        body {
            background-color: #fff;
            margin: 0;
            padding: 0;
            width: 59.5mm;
            height: 40mm;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .stiker-content {
            width: 100%;
            padding: 5px;
        }

        /* Kartu Utama - Padding diperkecil agar tidak makan tempat */
        .card-barcode {
            background-color: #f8f9fa; /* bg-light */
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #dee2e6;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .barcode-img img, .barcode-img svg {
            max-width: 100%;
            height: 40px; /* Sedikit diperkecil agar proporsional */
            object-fit: contain;
        }

        .item-name {
            font-size: 11px; /* Ukuran teks nama barang */
            font-weight: bold;
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .item-code {
            font-family: monospace;
            font-weight: bold;
            color: #1b1b1b; /* text-primary */
            font-size: 12px;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        /* Sembunyikan tombol saat print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="stiker-content">

    <div class="card-barcode">
        <div class="item-name">
            <?= esc($item['nama_barang']) ?>
        </div>

        <div class="barcode-img d-flex justify-content-center align-items-center">
            <?= $barcode ?>
        </div>
        
        <div class="item-code">
            <?= esc($item['kode_barang']) ?>
        </div>
    </div>
</div>

</body>
</html>