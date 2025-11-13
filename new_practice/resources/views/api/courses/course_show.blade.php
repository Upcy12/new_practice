@php
    $current_page = 'courses'
@endphp
<style>
    .avatar-placeholder {
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
        }

        .course-image-placeholder {
            background: linear-gradient(45deg, #{{ substr(md5($course->id), 0, 6) }}, #{{ substr(md5($course->name), 0, 6) }});
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            border-radius: 8px;
        }
</style>
@extends('layouts.main')
@section('content')
    <section>
        <div class="d-flex flex-column align-items-center justify-content-center container shadow mb-5 bg-body rounded p-0">
            <div class="course-image-placeholder w-100" style="width: 400px; height: 300px;"></div>
            <h1>{{ $course->name }}</h1>
            <p>{{ $course->description }}</p>
            <div class="d-flex flex-raw w-100 my-5">
                <p class="w-50 p-1 text-end">Преподаватель: {{ $course->teacher()->name }} {{ $course->teacher()->sername }}</p>
                <div class="border border-primary"></div>
                <p class="w-50 p-1 text-start">Длительность: {{ $course->duration }}</p>
            </div>
            <div class="w-25 text-center    ">
                <h3>Категория:</h3>
                <div class="shadow p-3 mb-5 rounded m-1 ratio ratio-4x3 d-flex text-center align-items-center justify-content-center fs-3">
                    {{ $course->category()->name }}
                </div>
            </div>
        </div>
    </section>
@endsection
