@extends('layouts.app')

@section('title', 'Заявка принята')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4 text-center">
          <div class="display-6">✅</div>
          <h1 class="fw-bold mt-2">Заявка принята</h1>
          <p class="text-secondary mb-4">Мы свяжемся с тобой в ближайшее время.</p>
          <a href="{{ url('/courses') }}" class="btn btn-success">Вернуться к курсам</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
