@extends('layouts.admin')

@section('content')

    {{-- Page Heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Data Pembukuan (Query Builder)
            <span class="badge badge-info ml-2" style="font-size: 0.6em; vertical-align: middle;">Query Builder</span>
        </h1>
        <a href="{{ route('pembukuan-qb.create') }}" class="btn btn-info btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Transaksi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Tabel Data Pembukuan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Daftar Transaksi (QB)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @forelse ($pembukuan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <span
                                        class="badge badge-{{ $item->jenis_transaksi == 'Pemasukan' ? 'success' : 'danger' }}">
                                        {{ $item->jenis_transaksi }}
                                    </span>
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pembukuan-qb.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pembukuan-qb.destroy', $item->id) }}" method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mb-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @php
                                if ($item->jenis_transaksi == 'Pemasukan')
                                    $total += $item->jumlah;
                                else
                                    $total -= $item->jumlah;
                            @endphp
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($pembukuan->count() > 0)
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">Total Saldo:</th>
                                <th class="text-right {{ $total >= 0 ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                }
            });
        });
    </script>
@endpush