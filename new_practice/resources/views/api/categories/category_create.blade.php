@php
    $current_page = 'categories'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex align-items-center justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded w-50">
    <form action="{{ route('category_store') }}" method="POST" class="w-75">
        @csrf
        <div class="mb-3 d-flex justify-content-center">
            <h1>Добавить категорию</h1>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Название категории</label>
            <input type="text" class="form-control" name="name">
            @error('name')
                <div class="bg-danger rounded text-white p-1 my-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success">Добавить категорию</button>
        </div>
    </form>
</section>
@endsection
