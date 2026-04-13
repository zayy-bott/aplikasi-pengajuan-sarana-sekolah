@extends('layouts.admin')
@section('title', 'Tambah Lokasi')
@section('content')
    <h4 class="mb-3 mt-3">Tambah Lokasi</h4>

    <div class="card">
        <form action="{{ route('admin.lokasi.store') }}" method="POST" class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @csrf
                    <x-input name="nama" placeholder="Nama Lokasi"/>
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.lokasi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
