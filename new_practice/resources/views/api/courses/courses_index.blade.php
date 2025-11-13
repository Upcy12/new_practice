@php
    $current_page = 'courses'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded flex-column">
    <a href="{{ route('create_course') }}" class="btn btn-success">Добавить Курс</a>
    <table class="table table-striped table-hover w-100">
        <thead>
            <tr>
                <th class="border-end" scope="col">ID</th>
                <th class="border-end"scope="col">Название</th>
                <th class="border-end w-25"scope="col">Описание</th>
                <th class="border-end"scope="col">Преподаватель</th>
                <th class="border-end"scope="col">Категория</th>
                <th class="border-end"scope="col">Длительность</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr data-href="{{ route('see_course',$course->id) }}" style="cursor:pointer">
                    <th class="border-end" scope="col"><a href=""></a>{{ $course->id }}</th>
                    <th class="border-end" scope="col">{{ $course->name }}</th>
                    <th class="border-end" style="word-wrap: break-word; word-break: break-all; max-width: 300px;" scope="col"><div class="text-wrap">{{ $course->description }}</div></th>
                    <th class="border-end" scope="col">{{ $course->teacher()->name .' '. $course->teacher()->sername }}</th>
                    <th class="border-end" scope="col"><div class="rounded shadow mb-5 p-1 bg-white">{{ $course->category()->name }}</div></th>
                    <th class="border-end" scope="col">{{ $course->duration }}</th>
                    <th scope="col">
                        <a class="btn btn-danger mx-1" href="">Удалить</a>
                        <a class="btn btn-warning" href="{{ route('course_update', $course->id) }}">Изменить</a>
                    </th>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('tr[data-href]');

    rows.forEach(row => {
        row.addEventListener('click', function() {
            window.location.href = this.dataset.href;
        });

        // Добавляем hover эффект
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fa';
        });

        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>
