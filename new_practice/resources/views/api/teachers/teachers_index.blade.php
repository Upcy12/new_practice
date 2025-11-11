@php
    $current_page = 'teachers'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded flex-column">
    <a href="{{ route('teacher_create') }}" class="btn btn-success">Добавить Преподавателя</a>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th class="border-end" scope="col">ID</th>
                <th class="border-end"scope="col">Имя</th>
                <th class="border-end"scope="col">Фамилия</th>
                <th class="border-end"scope="col">Email</th>
                <th class="border-end"scope="col">Специализация</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($teachers as $teacher)
                <tr>
                    <th class="border-end" scope="col">{{$teacher->id }}</th>
                    <th class="border-end" scope="col">{{$teacher->name }}</th>
                    <th class="border-end" scope="col">{{$teacher->sername }}</th>
                    <th class="border-end" scope="col">{{$teacher->email }}</th>
                    <th class="border-end" scope="col">{{$teacher->specialisation() }}</th>
                    <th class="border-end" scope="col">
                        <a href="">Удалить</a>
                    </th>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
