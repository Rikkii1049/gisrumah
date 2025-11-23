<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GIS-RUMAH Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background: linear-gradient(135deg, #6dd5ed 0%, #2193b0 100%);
      min-height: 100vh;
    }
    .navbar {
      box-shadow: 0 2px 8px rgba(33,147,176,0.15);
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <marquee class="navbar-brand fw-bold">
      <i class="bi bi-geo-alt-fill"></i> ADMIN - SISTEM INFORMASI GEOGRAFIS RUMAH MAKAN HALAL UNIMA
    </marquee>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a href="{{ route('logout') }}" class="btn btn-link nav-link text-white text-decoration-none">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- CONTENT AREA -->
<div class="container-fluid p-3">

  <!-- ADD BUTTON -->
  <div class="row mb-4">
    <div class="col-12">
      <button class="btn btn-light mb-3" onclick="toggleForm()">Tambah Data</button>

      <!-- FORM (HIDDEN BY DEFAULT) -->
      <div id="formContainer" style="display: none;">
        <h3>Tambah Data Rumah Makan</h3>

        <form action="{{ route('resto.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Rumah Makan</label>
              <input name="nama" type="text" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jam Buka/Tutup</label>
              <input name="jam" type="text" class="form-control" placeholder="08:00-22:00">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Kontak</label>
              <input name="kontak" type="text" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Lokasi</label>
              <input name="alamat" type="text" class="form-control">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Foto</label>
              <input name="gambar" type="file" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Sahur Buka?</label>
              <select name="sahur" class="form-control">
                <option value="Tutup" selected>Tidak</option>
                <option value="Buka">Ya</option>
              </select>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Latitude</label>
              <input name="lat" type="text" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Longitude</label>
              <input name="lon" type="text" class="form-control">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Deskripsi</label>
              <input name="deskripsi" type="text" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Status Halal</label>
              <input name="halal" type="text" class="form-control">
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary ms-2" onclick="toggleForm()">Batal</button>
        </form>
      </div>
    </div>
  </div>

  <table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Resto</th>
            <th>Alamat</th>
            <th>Halal?</th>
            <th>Deskripsi</th>
            <th>Lat/Lon</th>
            <th>Buka/Tutup</th>
            <th>Sahur?</th>
            <td>No. Telp</td>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($restos as $r)
        <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->nama }}</td>
            <th>{{ $r->alamat }}</th>
            <td>{{ $r->halal }}</td>
            <td>{{ $r->deskripsi }}</td>
            <td>{{ $r->lat }}/{{ $r->lon }}</td>
            <td>{{ $r->jam_buka }}</td>
            <td>{{ $r->sahur }}</td>
            <td>{{ $r->no_telp }}</td>
            <td>
                @if($r->gambar->count() > 0)
                    <img src="{{ asset('images/' . $r->gambar->first()->nama) }}" width="100" alt="gambar resto">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </td>

            <td class="text-center gap-2">
              <a class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $r->id }}">Edit</a>
              <form method="POST" action="{{ route('resto.destroy', $r->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
              </form>
            </td>
        </tr>
        <div class="modal fade" id="editModal{{ $r->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form method="POST" action="{{ route('resto.update', $r->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Resto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Nama Resto</label>
                                <input type="text" class="form-control" name="nama" value="{{ $r->nama }}">
                            </div>

                            <div class="mb-3">
                                <label>Alamat</label>
                                <input type="text" class="form-control" name="alamat" value="{{ $r->alamat }}">
                            </div>                           
               
                            <div class="mb-3">
                                <label>Status halal</label>
                                <input type="text" class="form-control" name="halal" value="{{ $r->halal }}">
                            </div>

                            <div class="mb-3">
                              <label for="textareadeskripsi" class="form-label">Deskripsi</label>
                              <textarea class="form-control" id="textareadeskripsi" rows="3" name="deskripsi">{{ $r->halal }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Latitude</label>
                                <input type="text" class="form-control" name="lat" value="{{ $r->lat }}">
                            </div>

                            <div class="mb-3">
                                <label>Longitude</label>
                                <input type="text" class="form-control" name="lon" value="{{ $r->lon }}">
                            </div>

                            <div class="mb-3">
                                <label>Jam Buka/Tutup</label>
                                <input type="text" class="form-control" name="jam" value="{{ $r->jam_buka }}">
                            </div>

                            <div class="mb-3">
                                <label>Sahur? "buka/tutup"</label>
                                <input type="text" class="form-control" name="sahur" value="{{ $r->sahur }}">
                            </div>

                            <div class="mb-3">
                                <label>No. Telepon</label>
                                <input type="text" class="form-control" name="no_telp" value="{{ $r->no_telp }}">
                            </div>

                            <div class="mb-3">
                                <label>Gambar</label><br>

                                @if ($r->gambar->count() > 0)
                                    <img src="{{ asset('images/' . $r->gambar->first()->nama) }}" width="100" class="mb-2"><br>
                                    <small>Upload baru (opsional)</small>
                                @endif

                                <input type="file" class="form-control mt-2" name="gambar">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn btn-primary">Save Changes</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
        

        @endforeach
    </tbody>
  </table>


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function toggleForm() {
    let formContainer = document.getElementById('formContainer');
    formContainer.style.display = (formContainer.style.display === 'none') ? 'block' : 'none';
  }
</script>

</body>
</html>
