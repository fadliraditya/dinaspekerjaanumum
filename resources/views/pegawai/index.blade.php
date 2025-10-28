@extends('layouts.app')

@section('title', 'Data Pegawai - Dinas Pekerjaan Umum')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Data Pegawai
                </h5>
                {{-- <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Tambah Pegawai
                </a> --}}
            </div>
            <div class="card-body">
                @if($pegawai->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Divisi</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pegawai as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $p->nik }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->jabatan ?? '-' }}</td>
                                    <td>{{ $p->divisi ?? '-' }}</td>
                                    <td>{{ $p->telepon ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('pegawai.show', $p->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            {{-- <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a> --}}
                                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data pegawai</h5>
                        <p class="text-muted">Klik tombol "Tambah Pegawai" untuk menambahkan data pegawai pertama.</p>
                        <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Tambah Pegawai
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
