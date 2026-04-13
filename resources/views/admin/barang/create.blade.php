@extends('layouts.admin')
@section('title', 'Tambah Barang')
@section('content')
    <h4 class="mb-3 mt-3">Tambah Barang</h4>

    <div class="card">
        <form action="{{ route('admin.barang.store') }}" method="POST" class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @csrf
                    <x-select label="Lokasi" name="lokasi_id" :options="$lokasi" label-field="nama" required/>
                    <x-input name="nama" placeholder="Nama Barang" required/>
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
