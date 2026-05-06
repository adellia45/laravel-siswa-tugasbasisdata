<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f6f1;
    }
    h2 {
      color: #5a3e2b;
      font-weight: bold;
    }
    label {
      color: #4e342e;
      font-weight: 500;
    }
    .btn-brown {
      background-color: #8b5e3c;
      color: white;
    }
    .btn-brown:hover {
      background-color: #6f4a2a;
      color: white;
    }
    .btn-secondary {
      background-color: #b0a18a;
      border: none;
    }
    .btn-secondary:hover {
      background-color: #9a8870;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      border: 1px solid #d2b48c;
      background-color: #fffdf9;
    }
  </style>
</head>
<body class="p-4">
<div class="container mt-4">
  <div class="card p-4">
    <h2 class="mb-4">Tambah Produk</h2>
    <form action="{{ route('online.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama produk">
      </div>
      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi produk"></textarea>
      </div>
      <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" placeholder="Masukkan harga produk">
      </div>
      <div class="mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok">
      </div>
      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar Produk</label>
        <input type="file" name="gambar" class="form-control">
      </div>
      <button type="submit" class="btn btn-brown">Simpan</button>
      <a href="{{ route('online.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
</body>
</html>
