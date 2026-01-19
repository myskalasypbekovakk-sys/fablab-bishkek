@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container py-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4 p-md-5">
          <span class="badge text-bg-success">Бесплатно</span>
          <h1 class="fw-bold mt-3">{{ $course->title }}</h1>
          <p class="text-secondary">{{ $course->description }}</p>

          <div class="mt-3 small text-secondary">
            Длительность: <span class="fw-semibold">{{ $course->duration ?? '—' }}</span>
          </div>

          <hr class="my-4">

          <h5 class="fw-bold mb-2">Потоки / группы</h5>
          @if($course->groups->count() === 0)
            <div class="text-secondary">Пока нет активных потоков.</div>
          @else
            <div class="vstack gap-2">
              @foreach($course->groups as $g)
                <div class="p-3 bg-light rounded-3">
                  <div class="fw-semibold">{{ $g->title }}</div>
                  <div class="small text-secondary">
                    {{ $g->start_date }} — {{ $g->end_date }} · {{ $g->time_text }}
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-1">Подать заявку</h5>
          <div class="text-secondary small mb-3">Заполни форму — и мы свяжемся с тобой.</div>

          @auth
            @if ($errors->any())
              <div class="alert alert-danger small">
                Проверь поля формы — есть ошибки.
              </div>
            @endif

            <form method="POST" action="{{ url('/courses/'.$course->slug.'/apply') }}" class="vstack gap-3">
              @csrf

              <div>
                <label class="form-label">Поток</label>
                <select name="course_group_id" class="form-select" required>
                  <option value="">Выбери поток</option>
                  @foreach($course->groups as $g)
                    <option value="{{ $g->id }}" {{ old('course_group_id') == $g->id ? 'selected' : '' }}>
                      {{ $g->title }} ({{ $g->time_text }})
                    </option>
                  @endforeach
                </select>
                @error('course_group_id') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div>
                <label class="form-label">Имя и фамилия</label>
                <input name="full_name" class="form-control" required value="{{ old('full_name') }}">
                @error('full_name') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div>
                <label class="form-label">Телефон</label>
                <input name="phone" class="form-control" required value="{{ old('phone') }}">
                @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div>
                <label class="form-label">Возраст</label>
                <input name="age" type="number" class="form-control" min="8" max="99" required value="{{ old('age') }}">
                @error('age') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div>
                <label class="form-label">Email</label>
                <input class="form-control" value="{{ auth()->user()->email }}" disabled>
                <div class="text-secondary small mt-1">Email берём из аккаунта.</div>
              </div>

              <button class="btn btn-success btn-lg w-100">Отправить заявку</button>
            </form>
          @else
            <a class="btn btn-outline-success w-100" href="{{ route('login') }}">Войти, чтобы подать заявку</a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
