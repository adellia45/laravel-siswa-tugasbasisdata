<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Produk Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f6f1;
    }
    h2 {
      color: #5a3e2b;
      font-weight: bold;
    }
    .btn-brown {
      background-color: #8b5e3c;
      color: white;
    }
    .btn-brown:hover {
      background-color: #6f4a2a;
      color: white;
    }
    .table thead {
      background-color: #5a3e2b;
      color: white;
    }
    .table-bordered {
      border-color: #d2b48c;
    }
    .alert-success {
      background-color: #d9c3a3;
      border-color: #c8a77b;
      color: #4e342e;
    }
  </style>
</head>
<body class="p-4">
<div class="container mt-4">
  <h2>Daftar Produk Penjualan</h2>
  <a href="{{ route('online.create') }}" class="btn btn-brown mb-3">+ Tambah Produk</a>

  @if ($message = Session::get('success'))
    <div class="alert alert-success">{{ $message }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($products as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
          @if($p->gambar)
            <img src="{{ asset('images/'.$p->gambar) }}" width="70">
          @else
            <small>-</small>
          @endif
        </td>
        <td>{{ $p->nama }}</td>
        <td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
        <td>{{ $p->stok }}</td>
        <td>
          <a href="{{ route('online.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('online.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')" style="display:inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</body>
</html>
