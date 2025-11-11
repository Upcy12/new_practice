@php
    $current_page = 'teachers'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded">
    <form action="{{ route('teacher_store') }}" method="POST">
        @csrf
        <div class="mb-3">
                <label for="" class="form-label">Имя</label>
                <input type="text" class="form-control">
        </div>
        <div class="mb-3">
                <label for="" class="form-label">Фамилия</label>
                <input type="text" class="form-control">
        </div>
        <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control">
        </div>
        <div class="mb-3">
                <label for="" class="form-label">Пароль</label>
                <input type="password" class="form-control">
        </div>
        <div class="mb-3">
                <label for="specialisation_id" class="form-label">Специализация</label>
                <select name="specialisation_id" id="">
                    @foreach ($specialisations as $specialisation)
                        <option value="{{ $specialisation->id }}">{{ $specialisation->name }}</option>
                    @endforeach
                </select>
        </div>
        <div class="mb-3">
                <label for="role_id" class="form-label">Роль</label>
                <select name="role_id" id="">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
        </div>
    </form>
</section>
@endsection
