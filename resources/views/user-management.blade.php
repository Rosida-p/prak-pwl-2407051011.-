@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<h1 style="text-align:center;">User Management</h1>

<div style="text-align:center; margin-bottom:20px;">
    <a href="{{ route('user-management.create') }}" class="btn btn-primary">
        Tambah User
    </a>
</div>

<div style="display:flex; justify-content:center;">
    <table border="1" cellpadding="10" style="border-collapse:collapse;">
        <tr style="background-color:#0000ff; color:white;">
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->npm }}</td>
            <td>{{ $user->nama_kelas }}</td>
            <td>

                <button class="btn btn-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $user->id }}">
                    Edit
                </button>

                <form action="{{ route('user-management.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Hapus
                    </button>
                </form>

            </td>
        </tr>
        @endforeach

    </table>
</div>

@foreach ($users as $user)
<div class="modal fade" id="editModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('user-management.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>

                    <div class="mb-3">
                        <label>NPM</label>
                        <input type="text" name="npm" class="form-control" value="{{ $user->npm }}">
                    </div>

                    <div class="mb-3">
                        <label>Kelas</label>
                        <select name="kelas_id" class="form-select">
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ $k->id == $user->kelas_id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

@endsection