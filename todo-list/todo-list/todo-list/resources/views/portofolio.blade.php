<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Portofolio - Daftar Proyek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
        }
        th {
            background-color: #f0f0f0;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Daftar Proyek</h1>

    <table>
        <thead>
            <tr>
                <th>Nama Proyek</th>
                <th>Judul</th>
                <th>Tahun</th>
                <th>Deskripsi</th>
                <th>Tools</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($portofolio as $project)
                <tr>
                    <td>{{ $project['nama_proyek'] }}</td>
                    <td>{{ $project['judul'] }}</td>
                    <td>{{ $project['tahun'] }}</td>
                    <td>{{ $project['deskripsi'] }}</td>
                    <td>{{ $project['tools'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table><br>
    <nav style="margin-top:20px;">
        <a href="{{ route('home') }}">Home</a>              <!-- <- link ke home -->
        <a href="{{ route('portofolio') }}">Portofolio</a>
    </nav>
   <a href="{{ route('portofolio.detail', ['slug' => 'laravel']) }}">Lihat Detail Laravel</a>


</body>
</html>
