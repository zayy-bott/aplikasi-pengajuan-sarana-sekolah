@extends('layouts.admin')
@section('title', 'Edit Lokasi')
@section('content')
    <h4 class="mb-3 mt-3">Edit Lokasi</h4>

    <div class="card">
        <form action="{{ route('admin.lokasi.update', $lokasi->id) }}" method="POST" class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @csrf
                    @method('PUT')
                    <x-input name="nama" placeholder="Nama Lokasi" :value="$lokasi->nama"/>
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.lokasi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
