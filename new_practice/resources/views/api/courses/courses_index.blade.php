@php
    $current_page = 'courses'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded flex-column">
    <a href="" class="btn btn-success">Добавить Курс</a>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th class="border-end" scope="col">ID</th>
                <th class="border-end"scope="col">Название</th>
                <th class="border-end"scope="col">Описание</th>
                <th class="border-end"scope="col">Преподаватель</th>
                <th class="border-end"scope="col">Категория</th>
                <th class="border-end"scope="col">Длительность</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <th class="border-end" scope="col">{{ $course->id }}</th>
                    <th class="border-end" scope="col">{{ $course->name }}</th>
                    <th class="border-end" scope="col">{{ $course->description }}</th>
                    <th class="border-end" scope="col">{{ $course->teacher()->name .' '. $course->teacher()->sername }}</th>
                    <th class="border-end" scope="col"><div class="rounded shadow mb-5 p-1 bg-white">{{ $course->category()->name }}</div></th>
                    <th class="border-end" scope="col">{{ $course->duration }}</th>
                    <th scope="col"><a href="">Удалить</a></th>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
