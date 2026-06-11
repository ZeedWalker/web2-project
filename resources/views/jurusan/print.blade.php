<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body onload="window.print()">
    <h1>Data Jurusan</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jurusan</th>
                <th>Akreditasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusans as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_jurusan }}</td>
                <td>{{ $item->akreditasi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
