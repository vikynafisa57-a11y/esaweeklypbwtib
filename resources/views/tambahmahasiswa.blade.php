@extends('layouts.backend')


@section('content')

<div class="container text-center mt-4 mb-6">
    <h3>Tambah Data Mahasiswa</h3>
</div>
<div class="row justify-content-center"></div>

<div class="card mb-4 mx-auto" style="max-width: 520px;">
    <div class="cardbody">
        <div class="row justify-content-center">
                <form action="/insertmahasiswa" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Program Studi</label>
        <input type="text" name="prodi" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="nohp" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="text" name="foto" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>
</form>
            </div>
        </div>
    </div>

    </div>
</div>

@endsection