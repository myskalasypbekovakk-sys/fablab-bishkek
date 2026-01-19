@extends('layouts.app')

@section('title', $post->title.' — Новости')

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 900px;">
    <a href="{{ url('/news') }}" class="text-decoration-none small">&larr; Назад к новостям</a>

    <div class="mt-3 mb-4">
      <h1 class="fw-bold">{{ $post->title }}</h1>
      <div class="text-secondary small">
        {{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d.m.Y') : '' }}
      </div>
    </div>

    <div class="card border-0 soft-shadow overflow-hidden">
      <div class="equip-media" style="height:260px;">
        @if($post->cover)
          <img class="equip-img" src="{{ asset($post->cover) }}" alt="{{ $post->title }}">
        @else
          <div class="p-5">
            <div class="text-white fw-semibold">FabLab Bishkek</div>
            <div class="text-white-50">Новости и события</div>
          </div>
        @endif
      </div>

      <div class="card-body p-4 p-md-5">
        <div class="fs-5" style="white-space: pre-line;">
          {{ $post->content }}
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
