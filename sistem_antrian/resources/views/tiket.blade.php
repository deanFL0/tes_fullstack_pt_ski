<!DOCTYPE html>
<html>

<head>
    <style>
        @page {
            size: 120mm 60mm;
            margin: 5mm;
        }

        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .ticket {
            border: 2px dashed #000;
            padding: 20px;
        }

        .kode {
            font-size: 40px;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="ticket">
        <h2>Tiket Antrian Stand {{ $stand }}</h2>
        <div class="kode">
            {{ $kode }}
        </div>
    </div>

</body>

</html>