@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="container py-5">
  <div class="card border-0 soft-shadow rounded-4 mb-4">
  <div class="card-body p-3 d-flex gap-2 flex-wrap">
    <a href="{{ url('/admin') }}" class="btn btn-dark">Заявки</a>
    <a href="{{ url('/admin/reviews') }}" class="btn btn-outline-dark">Отзывы</a>
    <a href="{{ url('/admin/contacts') }}" class="btn ...">Сообщения</a>
  </div>
</div>

  <h1 class="fw-bold mb-4">Админ-панель — заявки</h1>

  <div class="card border-0 soft-shadow rounded-4">
    <div class="card-body p-4">
      @if($applications->count() === 0)
        <div class="text-secondary">Пока нет заявок.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Курс</th>
                <th>Поток</th>
                <th>Имя</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Возраст</th>
                <th>Статус</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($applications as $a)
                <tr>
                  <td class="text-secondary">#{{ $a->id }}</td>
                  <td class="fw-semibold">{{ $a->course?->title }}</td>
                  <td>{{ $a->group?->title }}</td>
                  <td>{{ $a->full_name }}</td>
                  <td>{{ $a->phone }}</td>
                  <td class="text-secondary">{{ $a->email }}</td>
                  <td>{{ $a->age }}</td>
                  <td>
                    <span class="badge text-bg-secondary">{{ $a->status }}</span>
                  </td>
                  <td style="min-width: 220px;">
                    <form method="POST" action="{{ route('admin.applications.status', $a->id) }}" class="d-flex gap-2">
                      @csrf
                      <select name="status" class="form-select form-select-sm">
                        <option value="new" {{ $a->status==='new' ? 'selected' : '' }}>new</option>
                        <option value="approved" {{ $a->status==='approved' ? 'selected' : '' }}>approved</option>
                        <option value="rejected" {{ $a->status==='rejected' ? 'selected' : '' }}>rejected</option>
                      </select>
                      <button class="btn btn-sm btn-success">Сохранить</button>
                    </form>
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
