<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sistem Pakar Diagnosa Kucing Persia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5 text-center">
    <div class="card shadow-sm p-5">
        <h2 class="fw-bold">Sistem Pakar Diagnosa Penyakit Kucing Persia</h2>
        <p class="text-muted mt-3">
            Menggunakan Metode Naive Bayes <br>
            (Studi Kasus: GratiaVet Care)
        </p>

        <a href="{{ route('diagnosa.form') }}" class="btn btn-primary btn-lg mt-4">
            Mulai Diagnosa
        </a>
    </div>
</div>

</body>
</html>
