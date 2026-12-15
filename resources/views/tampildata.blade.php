
@extends('layouts.backend')

@section('content')

<div class="container mt-4 mb-4">
    <h3 class="text-center mb-4">Edit Data Mahasiswa</h3>

    <div class="card mx-auto" style="max-width: 520px;">
        <div class="card-body">

            <form action="{{ url('/editdata/'.$data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama"
                        value="{{ $data->nama }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim"
                        value="{{ $data->nim }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Studi</label>
                    <input type="text" name="prodi"
                        value="{{ $data->prodi }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        value="{{ $data->email }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="nohp"
                        value="{{ $data->nohp }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="text" name="foto"
                        value="{{ $data->foto }}"
                        class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

            </form>

        </div>
    </div>
</div>

@endsection
