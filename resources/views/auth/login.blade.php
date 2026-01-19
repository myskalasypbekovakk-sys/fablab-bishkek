@extends('layouts.app')

@section('title', 'Вход — FabLab Bishkek')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h3 fw-bold mb-2">Вход</h1>
          <p class="text-secondary mb-4">Войди в аккаунт, чтобы подать заявку на курс.</p>

          @if ($errors->any())
            <div class="alert alert-danger small">
              {{ $errors->first() }}
            </div>
          @endif

          <form method="POST" action="{{ route('login') }}" class="vstack gap-3">
            @csrf

            <div>
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div>
              <label class="form-label">Пароль</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">Запомнить меня</label>
            </div>

            <button class="btn btn-success btn-lg w-100">Войти</button>

            <div class="text-center small text-secondary">
              Нет аккаунта? <a href="{{ route('register') }}" class="text-success text-decoration-none">Регистрация</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
