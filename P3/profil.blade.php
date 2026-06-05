<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Produk</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; padding: 50px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 12px; width: 350px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 6px solid #ef4444; }
        h2 { margin-top: 0; color: #991b1b; font-weight: 700; }
        hr { border: 0; height: 1px; background: #e2e8f0; margin: 15px 0; }
        p { color: #475569; font-size: 15px; line-height: 1.6; }
        .price { color: #ef4444; font-weight: bold; font-size: 16px; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Detail Produk</h2>
        <hr>
        <p><strong>Nama Produk:</strong> {{ $nama_produk }}</p>
        <p><strong>Harga:</strong> <span class="price">{{ $harga }}</span></p>
    </div>

</body>
</html>