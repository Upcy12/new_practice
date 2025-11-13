@php
    $current_page = 'teachers'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded w-50">
    <form action="{{ route('teacher_store') }}" method="POST" class="w-75">
        @csrf
        <div class="mb-3 d-flex justify-content-center">
            <h1>Добавить преподавателя</h1>
        </div>
        <div class="mb-3">
                <label for="name" class="form-label">Имя</label>
                <input type="text" class="form-control" name="name">
                @error('name')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="mb-3">
                <label for="sername" class="form-label">Фамилия</label>
                <input type="text" class="form-control" name="sername">
                @error('sername')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
                @error('email')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="mb-3">
                <label for="" class="form-label">Пароль</label>
                <input type="password" class="form-control" name="password">
                @error('password')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="mb-3">
                <label for="specialisation_id" class="form-label">Специализация</label>
                <select name="specialisation_id" id="" class="form-select form-select-lg mb-3">
                    @foreach ($specialisations as $specialisation)
                        <option value="{{ $specialisation->id }}">{{ $specialisation->name }}</option>
                    @endforeach
                </select>
                @error('specialisation_id')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="mb-3">
                <input type="text" name="role_id" value="{{ collect($roles)->where('name', 'Преподаватель')->first()->id }}" hidden>
                @error('role_id')
                    <div class="bg-danger rounded text-white p-1 my-1">
                        {{ $message }}
                    </div>
                @enderror
        </div>
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success">Добавить</button>
        </div>
    </form>
</section>
@endsection
