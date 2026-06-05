<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 3 - Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; padding: 50px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 12px; width: 350px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 6px solid #10b981; }
        h2 { margin-top: 0; color: #065f46; font-weight: 700; }
        hr { border: 0; height: 1px; background: #e2e8f0; margin: 15px 0; }
        p { color: #475569; font-size: 15px; line-height: 1.6; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Data Mahasiswa</h2>
        <hr>
        <p><strong>Nama Lengkap:</strong> {{ $nama }}</p>
        <p><strong>Jurusan:</strong> {{ $jurusan }}</p>
    </div>

</body>
</html>