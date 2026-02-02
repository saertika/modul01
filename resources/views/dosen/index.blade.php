<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">📚 Data Dosen</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nama Dosen</th>
                    <td>{{ $nama }}</td>
                </tr>
                <tr>
                    <th>NIDN</th>
                    <td>{{ $nip }}</td>
                </tr>
            </table>

            <a href="/" class="btn btn-secondary mt-2">⬅ Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
