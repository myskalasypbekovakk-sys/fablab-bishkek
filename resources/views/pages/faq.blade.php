@extends('layouts.app')

@section('title', 'FAQ — FabLab Bishkek')

@section('content')
<section class="section-soft py-5">
  <div class="container" style="max-width: 1000px;">
    <div class="mb-4">
      <h1 class="fw-bold gradient-title">FAQ</h1>
      <p class="text-secondary fs-5 mb-0">Ответы на самые частые вопросы о FabLab Bishkek и бесплатных курсах.</p>
    </div>

    <div class="card border-0 soft-shadow rounded-4 overflow-hidden">
      <div class="card-body p-4 p-md-5">

        <div class="accordion accordion-flush" id="faq">

          <div class="accordion-item">
            <h2 class="accordion-header" id="q1">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
                Курсы правда бесплатные?
              </button>
            </h2>
            <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                Да. Это одна из “фишек” FabLab Bishkek: обучение построено так, чтобы как можно больше людей могли попробовать себя в технологиях
                и сделать первые проекты. Иногда на поток может быть ограничение по местам — тогда действует отбор по заявкам.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="q2">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a2">
                Как попасть на курс?
              </button>
            </h2>
            <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                Всё просто:
                <ol class="mt-2 mb-0">
                  <li>Зарегистрируйся на сайте</li>
                  <li>Выбери курс и поток (группу)</li>
                  <li>Отправь заявку</li>
                  <li>Следи за статусом заявки в кабинете</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="q3">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a3">
                С какого возраста можно участвовать?
              </button>
            </h2>
            <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                Обычно мы принимаем подростков и взрослых. Возрастные условия могут отличаться в зависимости от курса.
                В заявке укажи возраст — администратор подскажет, подходит ли выбранный поток.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="q4">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a4">
                Нужен ли опыт в программировании / электронике?
              </button>
            </h2>
            <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                Нет, для базовых курсов опыт не требуется. Мы начинаем с простых шагов и делаем упор на практику.
                Главное — желание учиться и доводить проекты до результата.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="q5">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a5">
                Можно ли пользоваться оборудованием, если я не на курсе?
              </button>
            </h2>
            <div id="a5" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                В рамках MVP мы делаем упор на обучение через курсы. Но FabLab — это сообщество,
                поэтому иногда бывают открытые дни, мастер-классы и совместные проектные активности.
                Следи за новостями и объявлением мероприятий.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="q6">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a6">
                Как связаться с FabLab?
              </button>
            </h2>
            <div id="a6" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body text-secondary">
                Перейди на страницу <a href="{{ url('/contact') }}">Контакты</a>.
                Там есть форма обратной связи и ссылки на Instagram / WhatsApp.
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>

    <div class="mt-4 text-center text-secondary">
      Не нашёл ответ? Напиши нам через <a href="{{ url('/contact') }}">форму контактов</a>.
    </div>
  </div>
</section>
@endsection
