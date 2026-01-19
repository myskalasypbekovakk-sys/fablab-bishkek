@extends('layouts.app')

@section('title', 'Новости — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container">
    <div class="mb-5">
      <h1 class="fw-bold gradient-title">Новости</h1>
      <p class="text-secondary fs-5 mt-2">Анонсы курсов, события, проекты участников и обновления мастерской.</p>
    </div>

    @if($posts->count() === 0)
      <div class="alert alert-info">Пока нет новостей.</div>
    @else
      <div class="row g-4">
        @foreach($posts as $post)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 soft-shadow card-hover overflow-hidden">

              <div class="equip-media">
                @if($post->cover)
                  <img class="equip-img" src="{{ asset($post->cover) }}" alt="{{ $post->title }}">
                @else
                  <div class="p-4">
                    <div class="text-white fw-semibold">FabLab News</div>
                    <div class="text-white-50 small">Обновления и события</div>
                  </div>
                @endif
                <div class="equip-badge">
                  <span class="badge bg-success">
                    {{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d.m.Y') : 'Новость' }}
                  </span>
                </div>
              </div>

              <div class="card-body p-4">
                <h5 class="fw-bold mb-2">{{ $post->title }}</h5>
                <p class="text-secondary small mb-3">{{ $post->excerpt }}</p>

                <a class="btn btn-outline-success w-100" href="{{ url('/news/'.$post->slug) }}">
                  Подробнее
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
