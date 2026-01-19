@extends('layouts.app')

@section('title', 'Админ — отзывы')

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 1100px;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div>
        <h1 class="fw-bold gradient-title">Админ — отзывы</h1>
        <p class="text-secondary fs-5 mb-0">Модерация отзывов: подтверждай или отклоняй.</p>
      </div>

      <a href="{{ url('/admin') }}" class="btn btn-outline-dark">← Назад в админку</a>
    </div>

    @if($reviews->count() === 0)
      <div class="card border-0 soft-shadow rounded-4">
        <div class="card-body p-4 p-md-5 text-center">
          <div class="fw-bold mb-1">Нет отзывов</div>
          <div class="text-secondary">Пользователи ещё не отправляли отзывы на модерацию.</div>
        </div>
      </div>
    @else
      <div class="row g-4">
        @foreach($reviews as $r)
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 soft-shadow rounded-4 h-100">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="fw-bold">{{ $r->user->name ?? 'Пользователь' }}</div>
                  @if($r->is_approved)
                    <span class="badge bg-success">Одобрено</span>
                  @else
                    <span class="badge bg-warning text-dark">На проверке</span>
                  @endif
                </div>

                <div class="text-secondary small mb-3">
                  {{ $r->created_at ? $r->created_at->format('d.m.Y H:i') : '' }}
                </div>

                <div class="text-secondary" style="white-space: pre-line;">
                  {{ $r->text }}
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                  @if(!$r->is_approved)
                    <form method="POST" action="{{ url('/admin/reviews/'.$r->id.'/approve') }}">
                      @csrf
                      <button class="btn btn-success">Одобрить</button>
                    </form>
                  @endif

                  <form method="POST" action="{{ url('/admin/reviews/'.$r->id.'/delete') }}"
                        onsubmit="return confirm('Удалить отзыв?')">
                    @csrf
                    <button class="btn btn-outline-danger">Удалить</button>
                  </form>
                </div>

              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

  </div>
</section>
@endsection
