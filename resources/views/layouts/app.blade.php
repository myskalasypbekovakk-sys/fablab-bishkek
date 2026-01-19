<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FabLab Bishkek')</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero{
  position: relative;
  color: #fff;
  overflow: hidden;

  /* фирменный зелёный + картинка */
  background-image:
    linear-gradient(90deg,
      rgba(16,185,129,.92) 0%,
      rgba(20,184,166,.88) 45%,
      rgba(16,185,129,.78) 100%
    ),
    url("/images/hero.jpg");

  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

        /* на мобилках fixed иногда глючит */
        @media (max-width: 991px){
          .hero{
            background-attachment: scroll;
          }
        }

        /* остальной тюнинг */
        .card-hover:hover { transform: translateY(-4px); transition: 0.2s; }
        .soft-shadow { box-shadow: 0 10px 25px rgba(0,0,0,.08); }

        .fade-up { animation: fadeUp .5s ease both; }
        @keyframes fadeUp {
          from { opacity: 0; transform: translateY(10px); }
          to { opacity: 1; transform: translateY(0); }
        }

        /* брендовый фон секций */
        .section-soft {
          background:
            radial-gradient(1200px 520px at 8% 15%, rgba(16,185,129,.22), transparent 60%),
            radial-gradient(900px 480px at 92% 35%, rgba(20,184,166,.18), transparent 58%),
            radial-gradient(900px 520px at 50% 110%, rgba(59,130,246,.10), transparent 60%),
            linear-gradient(180deg, #ffffff, #f7fbff);
        }

        .gradient-title {
          background: linear-gradient(90deg, #10b981, #14b8a6, #3b82f6);
          -webkit-background-clip: text;
          background-clip: text;
          color: transparent;
        }

        /* Партнёры: лента */
        .partner-strip {
          position: relative;
          overflow: hidden;
          border-radius: 1.75rem;
          border: 1px solid rgba(15,23,42,.08);
          background: linear-gradient(135deg, rgba(16,185,129,.16), rgba(20,184,166,.12), rgba(59,130,246,.10));
        }

        .partner-track {
          display: flex;
          gap: 18px;
          align-items: center;
          width: max-content;
          padding: 20px 18px;
          animation: marquee 18s linear infinite;
        }

        .partner-strip:hover .partner-track { animation-play-state: paused; }

        @keyframes marquee {
          from { transform: translateX(0); }
          to   { transform: translateX(-50%); }
        }

        .partner-card {
          display: flex;
          align-items: center;
          gap: 14px;
          padding: 16px 20px;
          border-radius: 999px;
          background: rgba(255,255,255,.90);
          border: 1px solid rgba(15,23,42,.10);
          box-shadow: 0 14px 30px rgba(0,0,0,.08);
          transition: transform .2s ease, box-shadow .2s ease;
          white-space: nowrap;
          position: relative;
        }

        .partner-card:hover {
          transform: translateY(-3px) scale(1.03);
          box-shadow: 0 22px 44px rgba(0,0,0,.12);
        }

        /* “неон” */
        .partner-card::before {
          content: "";
          position: absolute;
          inset: -1px;
          border-radius: 999px;
          background: linear-gradient(90deg, rgba(16,185,129,.55), rgba(20,184,166,.45), rgba(59,130,246,.45));
          opacity: .18;
          filter: blur(10px);
          z-index: 0;
        }
        .partner-card > * { position: relative; z-index: 1; }

        /* логотипы партнёров */
        .partner-logo-img {
          width: 56px;
          height: 56px;
          border-radius: 16px;
          padding: 8px;
          background: rgba(255,255,255,.95);
          border: 1px solid rgba(15,23,42,.08);
          display: grid;
          place-items: center;
          overflow: hidden;
        }

        .partner-logo-img img {
          width: 100%;
          height: 100%;
          object-fit: contain;
        }

        .partner-logo-fallback {
          width: 56px;
          height: 56px;
          border-radius: 16px;
          display: grid;
          place-items: center;
          font-weight: 900;
          letter-spacing: .5px;
          color: #0f172a;
          background: linear-gradient(135deg, rgba(16,185,129,.28), rgba(20,184,166,.22), rgba(59,130,246,.18));
          border: 1px solid rgba(15,23,42,.08);
        }

        /* divider после hero */
        .hero-divider {
          height: 34px;
          background:
            radial-gradient(600px 60px at 15% 50%, rgba(16,185,129,.35), transparent 60%),
            radial-gradient(700px 60px at 85% 50%, rgba(59,130,246,.22), transparent 55%),
            linear-gradient(90deg, rgba(16,185,129,.10), rgba(20,184,166,.10), rgba(59,130,246,.10));
          border-bottom: 1px solid rgba(15,23,42,.06);
        }

        /* Галерея */
        .gallery-card {
          border-radius: 1.25rem;
          overflow: hidden;
          border: 1px solid rgba(15,23,42,.08);
          box-shadow: 0 14px 30px rgba(0,0,0,.08);
          transition: transform .22s ease, box-shadow .22s ease;
          background: #fff;
        }
        .gallery-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 24px 46px rgba(0,0,0,.14);
        }

        .gallery-thumb {
          height: 190px;
          width: 100%;
          object-fit: cover;
          display: block;
          transform: scale(1.02);
          transition: transform .35s ease;
        }
        .gallery-card:hover .gallery-thumb {
          transform: scale(1.08);
        }

        .gallery-overlay {
          position: absolute;
          inset: 0;
          background: linear-gradient(180deg, rgba(2,6,23,0) 30%, rgba(2,6,23,.72) 100%);
          opacity: .9;
        }

        .reveal { animation: reveal .55s ease both; }
        @keyframes reveal {
          from { opacity: 0; transform: translateY(10px); }
          to { opacity: 1; transform: translateY(0); }
        }
        /* --- ЛОГОТИП В HERO --- */
.hero-logo{
  width: 120px;
  height: 120px;
  border-radius: 32px;
  padding: 10px;
  background: rgba(255,255,255,.96);

  display: flex;
  align-items: center;
  justify-content: center;

  box-shadow:
    0 18px 40px rgba(0,0,0,.20),
    0 0 0 1px rgba(15,23,42,.06);
}

/* 🔥 САМОЕ ВАЖНОЕ */
.hero-logo img{
  width: 160%;
  height: 160%;
  object-fit: contain;
}
/* --- Equipment cards --- */
.equip-media{
  position: relative;
  height: 190px;
  background:
    radial-gradient(900px 240px at 10% 10%, rgba(16,185,129,.20), transparent 55%),
    radial-gradient(900px 260px at 90% 30%, rgba(59,130,246,.12), transparent 55%),
    linear-gradient(135deg, rgba(16,185,129,.10), rgba(20,184,166,.08));
  overflow: hidden;
}

.equip-img{
  width: 100%;
  height: 100%;
  object-fit: cover;      /* главное: заполняет блок */
  object-position: center; /* центрируем */
  display: block;
  transform: scale(1.02);
  transition: transform .35s ease;
}

.card-hover:hover .equip-img{
  transform: scale(1.08);
}

.equip-badge{
  position: absolute;
  left: 14px;
  bottom: 14px;
}
/* --- News --- */
.news-img{
  height: 190px;
  width: 100%;
  object-fit: cover;
  border-top-left-radius: .75rem;
  border-top-right-radius: .75rem;
}

    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container py-2">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">
      FabLab Bishkek
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">

        <li class="nav-item"><a class="nav-link" href="{{ url('/courses') }}">Курсы</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/equipment') }}">Оборудование</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/news') }}">Новости</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/reviews') }}">Отзывы</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/faq') }}">FAQ</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Контакты</a></li>

        @auth
          @if(auth()->user()->is_admin)
            <li class="nav-item">
              <a href="{{ url('/admin') }}" class="btn btn-dark ms-lg-2">Админка</a>
            </li>
          @else
            <li class="nav-item">
              <a class="btn btn-success ms-lg-2" href="{{ url('/dashboard') }}">Кабинет</a>
            </li>
          @endif

          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
              @csrf
              <button class="btn btn-outline-secondary ms-lg-2">Выход</button>
            </form>
          </li>
        @else
          <li class="nav-item">
            <a class="btn btn-outline-success ms-lg-2" href="{{ route('login') }}">Вход</a>
          </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>

<main>
  @yield('content')
</main>

<footer class="bg-dark text-light mt-5">
  <div class="container py-5">
    <div class="row g-4">

      {{-- Бренд --}}
      <div class="col-12 col-md-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="fw-bold fs-5">FabLab Bishkek</div>
          <span class="badge bg-success">Free</span>
        </div>
        <div class="text-white-50">
          Образовательная цифровая мастерская, где можно учиться, создавать прототипы и делать реальные проекты.
        </div>

        <div class="mt-3 small text-white-50">
          Курсы бесплатные — количество мест может быть ограничено.
        </div>
      </div>

      {{-- Навигация --}}
      <div class="col-6 col-md-2">
        <div class="fw-semibold mb-2">Разделы</div>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/') }}">Главная</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/courses') }}">Курсы</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/equipment') }}">Оборудование</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/news') }}">Новости</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/reviews') }}">Отзывы</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/faq') }}">FAQ</a></li>
          <li><a class="text-decoration-none text-white-50 hover-link" href="{{ url('/contact') }}">Контакты</a></li>
        </ul>
      </div>

      {{-- Контакты --}}
      <div class="col-6 col-md-3">
        <div class="fw-semibold mb-2">Контакты</div>

        <div class="d-grid gap-2">
          <a class="text-decoration-none text-white-50 hover-link" target="_blank" rel="noopener"
             href="https://www.instagram.com/fablab.bishkek/">
            📷 Instagram: <span class="text-light">@fablab.bishkek</span>
          </a>

          <a class="text-decoration-none text-white-50 hover-link" target="_blank" rel="noopener"
             href="https://wa.me/996507194533">
            💬 WhatsApp: <span class="text-light">+996 (507) 194-533</span>
          </a>

          <div class="text-white-50">
            📍 Адрес: <span class="text-light">Chingyza Aitmatova str., 66, Bishkek, Kyrgyzstan</span>
          </div>
        </div>

        <div class="mt-3">
          <a class="btn btn-outline-light btn-sm" href="{{ url('/contact') }}">Написать сообщение</a>
        </div>
      </div>

      {{-- График --}}
      <div class="col-12 col-md-3">
        <div class="fw-semibold mb-2">График работы</div>

        <div class="rounded-4 border border-light border-opacity-10 p-3 bg-black bg-opacity-25">
          <div class="d-flex justify-content-between text-white-50">
            <span>Пн–Пт</span>
            <span class="text-light">10:00 – 18:00</span>
          </div>
          <div class="d-flex justify-content-between text-white-50 mt-2">
            <span>Сб и Вс</span>
            <span class="text-light">выходной</span>
          </div>

          <div class="text-white-50 small mt-3">
            * В дни мероприятий расписание может меняться — смотри новости.
          </div>
        </div>
      </div>

    </div>

    <hr class="border-light border-opacity-10 my-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div class="text-white-50 small">
        © {{ date('Y') }} FabLab Bishkek. Все права защищены.
      </div>
      <div class="text-white-50 small">
        Сделано для MVP · Laravel + Bootstrap
      </div>
    </div>
  </div>
</footer>

<style>
  .hover-link:hover { color: #fff !important; }
</style>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
