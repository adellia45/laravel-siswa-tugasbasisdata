<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container mt-4">
  <h2>Edit Produk</h2>
  <form action="{{ route('online.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')


    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama" class="form-control" value="{{ $product->nama }}">
    </div>

    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="{{ $product->harga }}">
    </div>

    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" value="{{ $product->stok }}" required>
    </div>

    <div class="mb-3">
      <label>Gambar Sekarang</label><br>
      @if($product->gambar)
        <img src="{{ asset('images/'.$product->gambar) }}" width="100"><br>
      @else
        <small>Tidak ada gambar</small><br>
      @endif
      <label>Ganti Gambar</label>
      <input type="file" name="gambar" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('online.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
