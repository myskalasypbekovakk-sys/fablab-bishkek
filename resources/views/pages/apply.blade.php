@extends('layouts.app')
@section('title', 'Заявка — '.$course->title)

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 760px;">
    <h1 class="fw-bold mb-2">Заявка на курс</h1>
    <p class="text-secondary mb-4">
      Курс: <strong>{{ $course->title }}</strong>
    </p>

    <div class="card border-0 soft-shadow">
      <div class="card-body p-4">
        <form method="POST" action="{{ url('/apply') }}">
          @csrf

          <input type="hidden" name="course_id" value="{{ $course->id }}">

          <div class="mb-3">
            <label class="form-label">Поток / группа</label>
            <select name="course_group_id" class="form-select" required>
              @foreach($groups as $g)
                <option value="{{ $g->id }}">
                  {{ $g->title }} ({{ $g->start_date }} — {{ $g->end_date }}, {{ $g->time_text }})
                </option>
              @endforeach
            </select>
            @error('course_group_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">ФИО</label>
            <input name="full_name" class="form-control" required value="{{ old('full_name') }}">
            @error('full_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required value="{{ old('email', auth()->user()->email) }}">
              @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Телефон</label>
              <input name="phone" class="form-control" required value="{{ old('phone') }}">
              @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="mt-3">
            <label class="form-label">Возраст</label>
            <input name="age" type="number" class="form-control" value="{{ old('age') }}">
            @error('age') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <button class="btn btn-success w-100 mt-4">Отправить заявку</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
