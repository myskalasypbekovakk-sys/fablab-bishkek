@extends('layouts.app')

@section('title', 'Отзывы — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 1100px;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div>
        <h1 class="fw-bold gradient-title">Отзывы</h1>
        <p class="text-secondary fs-5 mb-0">Только зарегистрированные пользователи могут оставлять отзывы. После модерации они появятся на сайте.</p>
      </div>
      @auth
        <span class="badge bg-success px-3 py-2">Вы вошли как {{ auth()->user()->name }}</span>
      @endauth
    </div>

    {{-- Форма --}}
    <div class="card border-0 soft-shadow rounded-4 overflow-hidden mb-4">
      <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="fw-bold">Оставить отзыв</div>
          <span class="text-secondary small">— это помогает FabLab становиться лучше</span>
        </div>

        @guest
          <div class="alert alert-info mb-0">
            Чтобы оставить отзыв, нужно <a href="{{ route('login') }}">войти</a> или <a href="{{ route('register') }}">зарегистрироваться</a>.
          </div>
        @else
          <form method="POST" action="{{ url('/reviews') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label fw-semibold">Текст отзыва</label>
              <textarea name="text" class="form-control" rows="5" placeholder="Поделись впечатлениями о FabLab..." required>{{ old('text') }}</textarea>
              @error('text')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
              <button class="btn btn-success px-4">
                Отправить на модерацию
              </button>
              <div class="text-secondary small align-self-sm-center">
                Публикация появится после подтверждения админом.
              </div>
            </div>
          </form>
        @endguest
      </div>
    </div>

    {{-- Лента отзывов --}}
    <div class="row g-4">
      @forelse($approved as $r)
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 soft-shadow rounded-4 h-100 card-hover">
            <div class="card-body p-4">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="fw-bold">{{ $r->user->name ?? 'Пользователь' }}</div>
                <span class="badge bg-light text-dark border">Проверено</span>
              </div>

              <div class="text-secondary" style="white-space: pre-line;">
                {{ $r->text }}
              </div>

              <div class="mt-3 small text-secondary">
                {{ $r->created_at ? $r->created_at->format('d.m.Y') : '' }}
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="card border-0 soft-shadow rounded-4">
            <div class="card-body p-4 p-md-5 text-center">
              <div class="fw-bold mb-1">Пока нет опубликованных отзывов</div>
              <div class="text-secondary">Стань первым — оставь отзыв после входа.</div>
            </div>
          </div>
        </div>
      @endforelse
    </div>

  </div>
</section>
@endsection
