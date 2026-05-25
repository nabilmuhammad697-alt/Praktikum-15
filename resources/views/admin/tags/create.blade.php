@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Tambah Tag</h2>

    <form action="{{ url('/admin/tags') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Tag</label>

            <input
                type="text"
                name="name"
                class="form-control"
            >
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>
    </form>

</div>

@endsection
