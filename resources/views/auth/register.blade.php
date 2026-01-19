@extends('layouts.app')

@section('title', 'Регистрация — FabLab Bishkek')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h3 fw-bold mb-2">Регистрация</h1>
          <p class="text-secondary mb-4">Создай аккаунт, чтобы записываться на бесплатные курсы.</p>

          @if ($errors->any())
            <div class="alert alert-danger small">
              {{ $errors->first() }}
            </div>
          @endif

          <form method="POST" action="{{ route('register') }}" class="vstack gap-3">
            @csrf

            <div>
              <label class="form-label">Имя</label>
              <input name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div>
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div>
              <label class="form-label">Пароль</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <div>
              <label class="form-label">Повтори пароль</label>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button class="btn btn-success btn-lg w-100">Создать аккаунт</button>

            <div class="text-center small text-secondary">
              Уже есть аккаунт? <a href="{{ route('login') }}" class="text-success text-decoration-none">Вход</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
