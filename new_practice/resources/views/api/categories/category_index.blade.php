@php
    $current_page = 'categories'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded flex-column">
    <a href="{{ route(name: 'category_create') }}" class="btn btn-success mx-5">Добавить Категорию</a>
    <div class="d-flex flex-wrap m-5">
        @foreach ($categories as $category)
            <div class="shadow d-flex justify-content-center fs-3 align-items-center p-3 mb-5 rounded m-1 ratio ratio-1x1" style="width: 32%">
                {{ $category->name }}
            </div>
        @endforeach
    </div>
</section>
@endsection
