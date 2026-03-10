@extends('layouts.admin')

@section('content')

    {{-- Page Heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Edit Data Obat
            <span class="badge badge-info ml-2" style="font-size: 0.6em; vertical-align: middle;">Query Builder</span>
        </h1>
        <a href="{{ route('obat-qb.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    {{-- Alert Validasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-exclamation-triangle mr-2"></i>Terjadi Kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Form Edit Obat --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">
                Form Edit Obat: {{ $obat->nama_obat }}
                <small class="text-muted font-weight-normal ml-2">— menggunakan DB::table('obat')->where()->update()</small>
            </h6>
        </div>
        <div class="card-body">
            {{--
                PENTING (Query Builder):
                - $obat adalah stdClass (bukan Eloquent Model)
                - Route menggunakan $obat->id (bukan Route Model Binding)
            --}}
            <form action="{{ route('obat-qb.update', $obat->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nama_obat">Nama Obat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_obat') is-invalid @enderror"
                            id="nama_obat" name="nama_obat"
                            value="{{ old('nama_obat', $obat->nama_obat) }}"
                            placeholder="Masukkan nama obat">
                        @error('nama_obat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="kategori">Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kategori') is-invalid @enderror"
                            id="kategori" name="kategori"
                            value="{{ old('kategori', $obat->kategori) }}"
                            placeholder="Contoh: Antibiotik, Vitamin, dll">
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="satuan">Satuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('satuan') is-invalid @enderror"
                            id="satuan" name="satuan"
                            value="{{ old('satuan', $obat->satuan) }}"
                            placeholder="Contoh: Tablet, Kapsul, Botol">
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="harga">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                            id="harga" name="harga"
                            value="{{ old('harga', $obat->harga) }}"
                            placeholder="0" min="0" step="100">
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="stok">Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror"
                            id="stok" name="stok"
                            value="{{ old('stok', $obat->stok) }}"
                            placeholder="0" min="0">
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror"
                        id="keterangan" name="keterangan" rows="3"
                        placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $obat->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('obat-qb.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
