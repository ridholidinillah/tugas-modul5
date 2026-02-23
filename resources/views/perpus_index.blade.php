<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Perpustakaan</title>
</head>
<body>
    <h2>Katalog Buku Perpustakaan STMIK IKMI Cirebon</h2>
    
    <h3>Daftar Judul Buku:</h3>
    <ul>
        @foreach($data_buku as $buku)
            <li>{{ $buku }}</li>
        @endforeach
    </ul>
</body>
</html>