@extends('templates.app')

@section('content')
<div class="container my-4">

    {{-- alert --}}
    @if (Session::get('success'))
        <div class="alert alert-success shadow-sm">
            {{ Session::get('success') }}
        </div>
    @endif

    {{-- tombol kembali --}}
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('staff.dataNasabah.index') }}" class="btn btn-secondary">
            kembali
        </a>
    </div>

    <h4 class="text-center mb-3 fw-bold">data nasabah (sampah)</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-bordered table-striped mb-0">
                <thead class="table-success">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>nama</th>
                        <th>email</th>
                        <th>no hp</th>
                        <th style="width: 200px;">aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dataNasabahTrash as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->no_hp }}</td>

                            <td class="d-flex gap-2">

                                {{-- restore --}}
                                <form action="{{route('staff.dataNasabah.restore', $item['id'])}}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-success btn-sm">
                                        kembalikan
                                    </button>
                                </form>

                                {{-- hapus permanent --}}
                                <form action="{{route('staff.dataNasabah.deletePermanent', $item['id'])}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('hapus permanen data ini? tindakan ini tidak dapat dibatalkan')">
                                        hapus permanen
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                tidak ada data dalam sampah
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
