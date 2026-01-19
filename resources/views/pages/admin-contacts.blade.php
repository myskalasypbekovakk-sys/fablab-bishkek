@extends('layouts.app')

@section('title', 'Админ — сообщения')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Админ — сообщения</h1>

  <div class="card border-0 soft-shadow rounded-4">
    <div class="card-body p-4">
      @if($messages->count() === 0)
        <div class="text-secondary">Сообщений пока нет.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Сообщение</th>
                <th>Дата</th>
              </tr>
            </thead>
            <tbody>
              @foreach($messages as $m)
                <tr>
                  <td>#{{ $m->id }}</td>
                  <td class="fw-semibold">{{ $m->name }}</td>
                  <td class="text-secondary">{{ $m->email ?? '—' }}</td>
                  <td class="text-secondary">{{ $m->phone ?? '—' }}</td>
                  <td style="max-width:520px;">{{ $m->message }}</td>
                  <td class="text-secondary small">{{ $m->created_at->format('d.m.Y H:i') }}</td>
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
