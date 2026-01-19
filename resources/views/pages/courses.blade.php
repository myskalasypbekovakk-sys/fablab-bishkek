@extends('layouts.app')

@section('title', 'Курсы — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container">
    <div class="mb-5">
      <h1 class="fw-bold gradient-title">Курсы FabLab Bishkek</h1>
      <p class="text-secondary fs-5 mt-2">
        Все курсы бесплатные. Выбирай направление и подавай заявку.
      </p>
    </div>

    @if($courses->count() === 0)
      <div class="alert alert-info">Пока нет курсов. Добавь курсы через сидер или админку.</div>
    @else
      <div class="row g-4">
        @foreach($courses as $course)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 soft-shadow card-hover">
              <div class="card-body p-4">
                <span class="badge bg-success mb-3">Бесплатно</span>
                <h5 class="fw-bold">{{ $course->title }}</h5>
                <p class="text-secondary small">
                  {{ $course->short_description }}
                </p>
                <div class="small text-secondary mb-3">
                  Длительность: <strong>{{ $course->duration ?? '—' }}</strong>
                </div>

                {{-- Кнопка заявки (пока просто ведёт на страницу заявки) --}}
               <a class="btn btn-success w-100" href="{{ url('/apply?course='.$course->id) }}">
  Подать заявку
</a>

              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
