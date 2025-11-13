@php
    $current_page = 'courses'
@endphp
@extends('layouts.main')
@section('content')
<section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded w-50">
    <form action="{{ route('course_store') }}" method="POST" class="w-75">
        @csrf
        <div class="mb-3 d-flex justify-content-center">
            <h1>Добавить курс</h1>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Название курса</label>
            <input type="text" class="form-control" name="name">
            @error('name')
                <div class="bg-danger rounded text-white p-1 my-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea class="form-control" name="description" rows="4"></textarea>
            @error('description')
                <div class="bg-danger rounded text-white p-1 my-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">Преподаватель</label>
            <select name="user_id" class="form-select form-select-lg mb-3">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}">
                        {{ $teacher->name }} {{ $teacher->sername }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Категория</label>
            <select name="category_id" class="form-select form-select-lg mb-3">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Длительность (часов)</label>
            <input type="number" class="form-control" name="duration" min="1">
            @error('duration')
                <div class="bg-danger rounded text-white p-1 my-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success">Добавить курс</button>
        </div>
    </form>
</section>
@endsection
