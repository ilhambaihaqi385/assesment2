@extends('layouts.master')

@section('konten')
<h1>Daftar Kategori</h1>
<hr>
<div class="card">
    <div class="card-header">Kategori Kami</div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_kategori as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name_category }}</td>
                    <td>{{ $item->desc_category }}</td>
                    <td>
                        <a href="/category/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="/category/{{ $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data Kategori Kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            Halaman : {{ $data_kategori->currentPage() }} <br>
            Jumlah Data : {{ $data_kategori->total() }} <br>
            Data Per Halaman : {{ $data_kategori->perPage() }} <br>
            {{ $data_kategori->links() }}
        </div>
    </div>
</div>
@endsection