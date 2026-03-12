@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<h1 style="text-align:center;">User Management</h1>
<p style="text-align:center;">Ini adalah halaman user management</p>

<div style="display:flex; justify-content:center; margin-top:20px;">
<table border="1" cellpadding="10" style="border-collapse:collapse;">
    
    <tr style="background-color:#0000ff; color:white;">
        <th>ID</th>
        <th>Nama</th>
        <th>NPM</th>
        <th>Kelas</th>
    </tr>

    @foreach ($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->npm }}</td>
        <td>{{ $user->nama_kelas }}</td>
    </tr>
    @endforeach

</table>
</div>

@endsection