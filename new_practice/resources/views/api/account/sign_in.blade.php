@extends('layouts.authorisation')
@section('content')
    <section class="d-flex justify-content-center py-3 container shadow p-3 mb-5 bg-body rounded w-50 h-50 border border-primary">
        <form action="{{ route('sign_in') }}" method="post" class="my-5">
            @csrf
            <div class="mb-3 d-flex justify-content-center">
                <h1>Вход</h1>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
                @error('email')
                    <div class="bg-danger text-white rounded p-1 m-1">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Пароль</label>
                <input type="password" class="form-control" name="password">
                @error('password')
                    <div class="bg-danger text-white rounded p-1 m-1">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-success">Войти</button>
            </div>
            @if(session('not_true'))
                <div class="bg-danger text-white rounded my-1">
                    <p>{{ session('not_true') }}</p>
                </div>
            @endif
        </form>
    </section>
    sinus@gmo
    lolik12
@endsection
