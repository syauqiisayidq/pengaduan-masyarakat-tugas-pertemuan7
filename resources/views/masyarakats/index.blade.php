<!DOCTYPE html>
<html>

<head>
    <title>Data Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="container mt-4">

    <div class="title mb-3">
        <h1>Data Masyarakat</h1>
    </div>

    <div class="top-action mb-3">
        <a href="{{ route('masyarakats.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor KTP</th>
                <th>Nomor KK</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($masyarakats as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nomor_ktp }}</td>
                <td>{{ $item->nomor_kk }}</td>
                <td>{{ $item->jenis_kelamin }}</td>
                <td>{{ $item->alamat }}</td>

                <td>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            Aksi
                        </button>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('masyarakats.edit', $item->id) }}">
                                    Edit
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('masyarakats.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="dropdown-item text-danger">
                                        Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>