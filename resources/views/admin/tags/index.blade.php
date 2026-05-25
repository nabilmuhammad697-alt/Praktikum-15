@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Tag</h2>

        <a href="{{ url('/admin/tags/create') }}" class="btn btn-primary">
            Tambah Tag
        </a>
    </div>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Nama Tag</th>
        </tr>

        @foreach($tags as $tag)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $tag->name }}</td>
        </tr>
        @endforeach

    </table>

</div>

@endsection
