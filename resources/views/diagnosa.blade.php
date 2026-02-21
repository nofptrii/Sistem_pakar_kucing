<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Diagnosa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">

          <a href="{{ route('home') }}" class="btn btn-secondary btn-sm mb-3">
            Home
          </a>

          <h3 class="fw-bold mb-1">Form Diagnosa</h3>
          <p class="text-muted mb-4">Pilih gejala yang dialami kucing Anda.</p>

          @if ($errors->any())
            <div class="alert alert-danger rounded-4">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('diagnosa.proses') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label fw-semibold">Nama (opsional)</label>
              <input type="text" name="nama_user" class="form-control"
                     placeholder="Nama pemilik / kucing"
                     value="{{ old('nama_user') }}">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Daftar Gejala</label>
              <div class="row">
                @foreach($gejalas as $g)
                  <div class="col-md-6 mb-2">
                    <div class="form-check">
                      <input class="form-check-input"
                             type="checkbox"
                             name="gejala[]"
                             value="{{ $g->id }}"
                             id="g{{ $g->id }}"
                             {{ in_array($g->id, old('gejala', [])) ? 'checked' : '' }}>
                      <label class="form-check-label" for="g{{ $g->id }}">
                        <span class="badge text-bg-secondary">{{ $g->kode }}</span>
                        {{ $g->nama }}
                      </label>
                    </div>
                  </div>
                @endforeach
              </div>
              <div class="form-text">Pilih minimal 1 gejala.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-lg">
              Proses Diagnosa
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
