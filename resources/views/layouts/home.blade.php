@extends('layouts.app')

@section('title', 'FabLab Bishkek')

@section('content')
<section class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white">
    <div class="max-w-7xl mx-auto px-6 py-24">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            FabLab Bishkek — место, где идеи становятся реальностью
        </h1>
        <p class="max-w-xl mb-8">
            Бесплатные курсы, современное оборудование и сообщество инженеров,
            дизайнеров и изобретателей.
        </p>
        <a href="/courses"
           class="inline-block bg-white text-emerald-600 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition">
            Записаться на курс
        </a>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">
    <h2 class="text-2xl font-bold mb-10 text-center">FabLab в цифрах</h2>

    <div class="grid md:grid-cols-4 gap-6 text-center">
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="text-3xl font-bold text-emerald-600">1200+</div>
            <div class="text-sm">Выпускников</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="text-3xl font-bold text-emerald-600">300+</div>
            <div class="text-sm">Проектов</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="text-3xl font-bold text-emerald-600">40+</div>
            <div class="text-sm">Курсов</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="text-3xl font-bold text-emerald-600">15</div>
            <div class="text-sm">Единиц оборудования</div>
        </div>
    </div>
</section>
@endsection
