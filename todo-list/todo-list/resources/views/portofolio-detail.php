<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Proyek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
        }
        h1 {
            color: #444;
        }
        .detail {
            margin-top: 20px;
        }
        .detail p {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #0066cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detail Proyek</h1>
        <div class="detail">
            <p><span class="label">Nama Proyek:</span> {{ $project['nama_proyek'] }}</p>
            <p><span class="label">Judul:</span> {{ $project['judul'] }}</p>
            <p><span class="label">Tahun:</span> {{ $project['tahun'] }}</p>
            <p><span class="label">Deskripsi:</span> {{ $project['deskripsi'] }}</p>
            <p><span class="label">Tools:</span> {{ $project['tools'] }}</p>
        </div>
        <a href="{{ url('/portofolio') }}">← Kembali ke daftar proyek</a>
    </div>
    <td><a href="{{ url('/portofolio/' . $loop->index) }}">Lihat Detail</a></td>
    <a href="{{ route('portofolio') }}">← Kembali ke Daftar Proyek</a>
    <a href="{{ route('home') }}" style="margin-left:10px;">Home</a>
</body>
</html>
