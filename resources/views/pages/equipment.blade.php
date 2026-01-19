@extends('layouts.app')

@section('title', 'Оборудование — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container">
    <div class="mb-5">
      <h1 class="fw-bold gradient-title">Оборудование</h1>
      <p class="text-secondary fs-5 mt-2">
        Каталог техники FabLab Bishkek — для прототипирования, обучения и проектов.
      </p>
    </div>

    @if($items->count() === 0)
      <div class="alert alert-info">Пока нет оборудования. Добавь через сидер или админку.</div>
    @else
      <div class="row g-4">
        @foreach($items as $item)
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 soft-shadow card-hover overflow-hidden">
              <div class="equip-media">
  @if($item->image)
    <img class="equip-img" src="{{ asset($item->image) }}" alt="{{ $item->title }}">
  @else
    <div class="text-secondary small">Фото скоро будет</div>
  @endif

  <div class="equip-badge">
    <span class="badge bg-success">FabLab</span>
  </div>
</div>


              <div class="card-body p-4">
                <h5 class="fw-bold mb-2">{{ $item->title }}</h5>
                <p class="text-secondary small mb-0">{{ $item->short_description }}</p>

                @if($item->description)
                  <div class="mt-3 small text-secondary">
                    {{ $item->description }}
                  </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
