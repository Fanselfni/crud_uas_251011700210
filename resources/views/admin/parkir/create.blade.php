@extends('admin.template')

@section('title', 'Tambah Data Parkir')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4">Tambah Data Parkir</h4>
        @include('admin.parkir._form', ['action' => route('admin.parkir.store')])
    </div>
</div>
@endsection
