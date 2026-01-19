@extends('layouts.app')

@section('title', 'FabLab Bishkek')

@section('content')
{{-- HERO --}}
<section class="hero py-5">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <div class="hero-logo fade-up mb-4">
  <img src="{{ asset('images/hero.jpg') }}" alt="FabLab Bishkek">
</div>

>

        <h1 class="display-5 fw-bold mb-3">FabLab Bishkek</h1>
        <p class="lead mb-4">
          Образовательная цифровая мастерская, где можно учиться, создавать прототипы и делать реальные проекты.
          <span class="fw-semibold">Все курсы бесплатные.</span>
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ url('/courses') }}" class="btn btn-light btn-lg fw-semibold">Выбрать курс</a>
          <a href="{{ url('/equipment') }}" class="btn btn-outline-light btn-lg">Оборудование</a>
        </div>

        <div class="mt-4 small opacity-75">
          Arduino · 3D-печать · Лазер · Прототипирование · Комьюнити
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card border-0 soft-shadow rounded-4">
          <div class="card-body p-4 p-md-5">
            <h5 class="fw-bold mb-2">Как попасть?</h5>
            <ol class="text-secondary mb-0">
              <li>Зарегистрируйся</li>
              <li>Выбери курс и поток</li>
              <li>Отправь заявку</li>
              <li>Жди подтверждение в кабинете</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="hero-divider"></div>

{{-- ABOUT --}}
<section class="py-5 section-soft">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h2 class="fw-bold mb-2">
          <span class="gradient-title">О нас</span>
        </h2>
        <p class="text-secondary mb-3">
          FabLab Bishkek — это открытая цифровая мастерская (makerspace), где люди учатся создавать:
          от первых схем на Arduino до реальных прототипов на 3D-принтере и лазере.
        </p>
        <p class="text-secondary mb-4">
          Идея FabLab — дать доступ к современным технологиям и комьюнити. Мы верим, что
          “учиться через практику” — самый быстрый путь к навыкам и проектам.
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ url('/courses') }}" class="btn btn-success btn-lg">Перейти к курсам</a>
          <a href="{{ url('/contact') }}" class="btn btn-outline-secondary btn-lg">Связаться</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-12">
            <div class="card border-0 soft-shadow rounded-4 glow-card">
              <div class="card-body p-4">
                <div class="fw-bold mb-1">Что у нас есть</div>
                <div class="text-secondary small">
                  3D-печать · лазерная резка · электроника · инструменты · наставники · проекты · демо-дни
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card border-0 soft-shadow rounded-4 glow-card h-100">
              <div class="card-body p-4">
                <div class="fw-bold mb-1">Формат</div>
                <div class="text-secondary small">Курсы, воркшопы, проектная работа и комьюнити-встречи.</div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card border-0 soft-shadow rounded-4 glow-card h-100">
              <div class="card-body p-4">
                <div class="fw-bold mb-1">Фишка</div>
                <div class="text-secondary small">Курсы бесплатные — главное мотивация и участие.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- STATS --}}
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="fw-bold mb-1">FabLab в цифрах</h2>
        <div class="text-secondary">Небольшие результаты, которыми мы гордимся.</div>
      </div>
    </div>

    <div class="row g-3">
      @foreach($stats as $s)
        <div class="col-6 col-lg-3">
          <div class="card border-0 soft-shadow rounded-4 card-hover h-100">
            <div class="card-body p-4 text-center">
              <div class="display-6 fw-bold">{{ $s['value'] }}</div>
              <div class="text-secondary">{{ $s['label'] }}</div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- GALLERY --}}
<section class="py-5 bg-white border-top border-bottom">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="fw-bold mb-1">Что можно делать в FabLab</h2>
        <div class="text-secondary">Немного атмосферы и направлений.</div>
      </div>
    </div>

    <div class="row g-3">
      @foreach($gallery as $g)
        @php
          $img = $g['image'] ?? null;
          $path = $img ? public_path('images/gallery/'.$img) : null;
          $exists = $path && file_exists($path);
          $src = $exists ? asset('images/gallery/'.$img) : null;
        @endphp

        <div class="col-md-6 col-lg-4">
          <div class="gallery-card h-100 position-relative reveal">
            @if($src)
              <img class="gallery-thumb" src="{{ $src }}" alt="{{ $g['title'] }}">
              <div class="gallery-overlay"></div>
              <div class="position-absolute bottom-0 start-0 p-4 text-white">
                <div class="fw-bold fs-5">{{ $g['title'] }}</div>
                <div class="text-white-50 small mt-1">{{ $g['text'] }}</div>
              </div>
            @else
              <div class="p-4">
                <div class="fw-bold fs-5">{{ $g['title'] }}</div>
                <div class="text-secondary small mt-2">{{ $g['text'] }}</div>
                <div class="text-danger small mt-2">Картинка не найдена: images/gallery/{{ $img }}</div>
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- PARTNERS --}}
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <h2 class="fw-bold mb-1">Партнёры</h2>
        <div class="text-secondary">Компании и сообщества, которые поддерживают инициативу.</div>
      </div>
    </div>

    <div class="partner-strip soft-shadow">
      <div class="partner-track">
        @foreach(array_merge($partners, $partners) as $p)
          @php
            $name = $p['name'] ?? 'Partner';
            $logo = $p['logo'] ?? null;

            $words = preg_split('/\s+/', trim($name));
            $a = mb_substr($words[0] ?? 'F', 0, 1);
            $b = mb_substr($words[1] ?? ($words[0] ?? 'B'), 0, 1);
            $abbr = mb_strtoupper($a.$b);

            $path = $logo ? public_path('images/partners/'.$logo) : null;
            $exists = $path && file_exists($path);
          @endphp

          <div class="partner-card">
            @if($exists)
              <div class="partner-logo-img">
                <img src="{{ asset('images/partners/'.$logo) }}" alt="{{ $name }}">
              </div>
            @else
              <div class="partner-logo-fallback">{{ $abbr }}</div>
            @endif

            <div class="fw-semibold">{{ $name }}</div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="text-secondary small mt-2">
      * Наведи курсор на ленту — она остановится.
    </div>
  </div>
</section>


@endsection
