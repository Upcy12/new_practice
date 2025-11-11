@php
    $current_page = 'categories'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded flex-column">
    <a href="" class="btn btn-success mx-5">Добавить Категорию</a>
    <div class="d-flex flex-wrap m-5">
        @foreach ($categories as $category)
            <div class="shadow p-3 mb-5 rounded m-1 ratio ratio-1x1" style="width: 32%">
                <a href="" class="d-flex align-items-center justify-content-center fs-3">
                    {{ $category->name }}

                </a>
            </div>
        @endforeach
    </div>
</section>
@endsection
