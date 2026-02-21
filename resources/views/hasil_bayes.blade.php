<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil Diagnosa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">

          <a href="{{ route('diagnosa.form') }}" class="btn btn-secondary btn-sm mb-3">
            ← Kembali
          </a>

          <h3 class="fw-bold mb-1">Hasil Diagnosa</h3>
          <p class="text-muted mb-4">Berikut hasil perhitungan Teorema Bayes.</p>

          @php
            $topNama = array_key_first($hasil);
            $topNilai = $hasil[$topNama] ?? 0;
          @endphp

          {{-- Kesimpulan (Pasti / Hampir Pasti / dst) --}}
          @php
            $status = 'Tidak Ada';
            if ($topNilai >= 90) $status = 'Pasti';
            elseif ($topNilai >= 70) $status = 'Hampir Pasti';
            elseif ($topNilai >= 50) $status = 'Kemungkinan Besar';
            elseif ($topNilai >= 30) $status = 'Mungkin';
            else $status = 'Tidak Ada';
          @endphp

          <div class="alert alert-success rounded-4">
            <div class="fw-semibold">Diagnosa Teratas:</div>
            <div class="fs-4 fw-bold mb-1">{{ $topNama }}</div>
            <div>
              <span class="badge text-bg-success">{{ $topNilai }}%</span>
              <span class="badge text-bg-dark">{{ $status }}</span>
            </div>
          </div>

          <h5 class="fw-bold mt-4">Ranking Probabilitas</h5>

          <div class="table-responsive">
            <table class="table table-bordered align-middle mt-2">
              <thead class="table-light">
                <tr>
                  <th style="width:60px;">#</th>
                  <th>Penyakit</th>
                  <th style="width:140px;">Nilai</th>
                </tr>
              </thead>
              <tbody>
                @foreach($hasil as $nama => $nilai)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $nama }}</td>
                    <td>
                      <span class="badge text-bg-primary">{{ $nilai }}%</span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <a href="{{ route('diagnosa.form') }}" class="btn btn-outline-primary w-100 mt-3">
            Diagnosa Lagi
          </a>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
