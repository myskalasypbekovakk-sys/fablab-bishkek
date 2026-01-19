@extends('layouts.app')

@section('title', 'Контакты — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 1100px;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div>
        <h1 class="fw-bold gradient-title">Контакты</h1>
        <p class="text-secondary fs-5 mb-0">
          Напиши нам — подскажем по курсам, проектам и посещению FabLab.
        </p>
      </div>
      <span class="badge bg-light text-dark border px-3 py-2">
        Ответим в ближайшее время
      </span>
    </div>

    <div class="row g-4">
      {{-- Левая колонка: контакты/соцсети --}}
      <div class="col-lg-5">
        <div class="card border-0 soft-shadow rounded-4 h-100">
          <div class="card-body p-4 p-md-5">
            <div class="fw-bold mb-3">Мы в соцсетях</div>

            <div class="d-grid gap-3">
              <a class="d-flex align-items-center justify-content-between text-decoration-none p-3 rounded-4 border bg-white"
                 href="https://www.instagram.com/fablab.bishkek/" target="_blank" rel="noopener">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-3 d-grid place-items-center"
                       style="width:44px;height:44px;background:linear-gradient(135deg, rgba(16,185,129,.18), rgba(20,184,166,.14), rgba(59,130,246,.12));border:1px solid rgba(15,23,42,.08);">
                    <span style="font-size:20px;">📷</span>
                  </div>
                  <div>
                    <div class="fw-semibold">Instagram</div>
                    <div class="text-secondary small">@fablab.bishkek</div>
                  </div>
                </div>
                <span class="text-secondary">↗</span>
              </a>

              <a class="d-flex align-items-center justify-content-between text-decoration-none p-3 rounded-4 border bg-white"
                 href="https://wa.me/996507194533" target="_blank" rel="noopener">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-3 d-grid place-items-center"
                       style="width:44px;height:44px;background:linear-gradient(135deg, rgba(16,185,129,.22), rgba(34,197,94,.16));border:1px solid rgba(15,23,42,.08);">
                    <span style="font-size:20px;">💬</span>
                  </div>
                  <div>
                    <div class="fw-semibold">WhatsApp</div>
                    <div class="text-secondary small">+996 (507) 194-533</div>
                  </div>
                </div>
                <span class="text-secondary">↗</span>
              </a>

              <div class="p-3 rounded-4 border bg-white">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-3 d-grid place-items-center"
                       style="width:44px;height:44px;background:linear-gradient(135deg, rgba(59,130,246,.14), rgba(16,185,129,.10));border:1px solid rgba(15,23,42,.08);">
                    <span style="font-size:20px;">📍</span>
                  </div>
                  <div>
                    <div class="fw-semibold">Адрес</div>
                    <div class="text-secondary small">
                       <span class="fw-semibold">Chingyza Aitmatova str., 66, Bishkek, Kyrgyzstan</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <hr class="my-4">

            <div class="text-secondary small">
              * Курсы бесплатные. Количество мест ограничено — следи за потоками на странице курсов.
            </div>
          </div>
        </div>
      </div>

      {{-- Правая колонка: форма --}}
      <div class="col-lg-7">
        <div class="card border-0 soft-shadow rounded-4 overflow-hidden">
          <div class="card-body p-4 p-md-5">
            <div class="fw-bold mb-1">Связаться с нами</div>
            <div class="text-secondary mb-4">Оставь сообщение — мы свяжемся с тобой.</div>

            <form method="POST" action="{{ url('/contact') }}">
              @csrf

              <div class="mb-3">
                <label class="form-label fw-semibold">Имя</label>
                <input name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                  <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Email (необязательно)</label>
                  <input name="email" type="email" class="form-control" value="{{ old('email') }}">
                  @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Телефон (необязательно)</label>
                  <input name="phone" class="form-control" value="{{ old('phone') }}">
                  @error('phone')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="text-secondary small mt-2">
                Укажи хотя бы один контакт: Email или телефон.
              </div>

              <div class="mt-3">
                <label class="form-label fw-semibold">Сообщение</label>
                <textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                @error('message')
                  <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                <button class="btn btn-success px-4">Отправить</button>
                <a class="btn btn-outline-success px-4" href="https://wa.me/996507194533" target="_blank" rel="noopener">
                  Написать в WhatsApp
                </a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection
