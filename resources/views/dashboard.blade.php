@extends('layouts.app')

@section('title', 'Кабинет')

@section('content')
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div>
      <h1 class="fw-bold mb-1">Кабинет</h1>
      <div class="text-secondary">Здесь ты видишь свои заявки на курсы.</div>
    </div>
  </div>

  <div class="card border-0 soft-shadow rounded-4">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-3">Мои заявки</h5>

      @if($applications->count() === 0)
        <div class="text-secondary">
          У тебя пока нет заявок. Выбери курс и подай заявку.
          <div class="mt-3">
            <a class="btn btn-success" href="{{ url('/courses') }}">Перейти к курсам</a>
          </div>
        </div>
      @else
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Курс</th>
                <th>Поток</th>
                <th>Статус</th>
              </tr>
            </thead>
            <tbody>
              @foreach($applications as $a)
                <tr>
                  <td>
                    <div class="fw-semibold">{{ $a->course?->title }}</div>
                    <div class="text-secondary small">{{ $a->email }}</div>
                  </td>
                  <td>
                    <div class="fw-semibold">{{ $a->group?->title }}</div>
                    <div class="text-secondary small">{{ $a->group?->time_text }}</div>
                  </td>
                  <td>
                    @php
                      $badge = 'secondary';
                      $text = 'Новая';

                      if ($a->status === 'approved') { $badge = 'success'; $text='Одобрена'; }
                      if ($a->status === 'rejected') { $badge = 'danger'; $text='Отклонена'; }
                    @endphp

                    <span class="badge text-bg-{{ $badge }}">{{ $text }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
