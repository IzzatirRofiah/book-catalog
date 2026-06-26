<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Buku</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        h2,
        h3 {
            text-align: center;
        }

        p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Laporan Katalog Buku</h2>

    <p>
        <strong>Total Buku :</strong> {{ $totalBooks }}
    </p>

    <p>
        <strong>Total Kategori :</strong> {{ $totalCategories }}
    </p>

    <h3>Jumlah Buku per Kategori</h3>

    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Buku</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->books_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <h3>Daftar Buku Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name }}</td>
                    <td>{{ $book->published_year }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>