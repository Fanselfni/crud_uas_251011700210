@extends('admin.template')

@section('title', 'Edit Data Parkir')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4">Edit Data Parkir</h4>
        @include('admin.parkir._form', ['action' => route('admin.parkir.update', $parkir->id)])
    </div>
</div>
@endsection
