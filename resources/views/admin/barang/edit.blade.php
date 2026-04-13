@extends('layouts.admin')
@section('title', 'Edit Barang')
@section('content')
    <h4 class="mb-3 mt-3">Edit Barang</h4>

    <div class="card">
        <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @csrf
                    @method('PUT')
                    <x-select label="Lokasi" name="lokasi_id" :options="$lokasi" label-field="nama" :value="$barang->lokasi_id" required/>
                    <x-input name="nama" placeholder="Nama Barang" :value="$barang->nama" required/>
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
