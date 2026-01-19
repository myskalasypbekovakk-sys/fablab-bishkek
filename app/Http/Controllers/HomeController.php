<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Выпускников', 'value' => '800+'],
            ['label' => 'Проектов', 'value' => '250+'],
            ['label' => 'Мастер-классов', 'value' => '120+'],
            ['label' => 'Партнёров', 'value' => '20+'],
        ];

       $partners = [
    ['name' => 'Skillbox', 'logo' => 'skillbox.png'],
    ['name' => 'IT Academy', 'logo' => 'itacadem.png'],
    ['name' => 'Arduino Community', 'logo' => 'arduino.png'],
    ['name' => 'STEM KG', 'logo' => 'stemkg.jpg'],
    ['name' => 'KGTU', 'logo' => 'kstu.jpg'],
    ['name' => 'KOICA', 'logo' => 'koica.png'],
    ['name' => 'Local Makers', 'logo' => 'lm.png'],
];


        $gallery = [
    ['title' => '3D-печать', 'text' => 'Прототипы и детали для проектов', 'image' => 'f1.jpg'],
    ['title' => 'Лазерная резка', 'text' => 'Гравировка и раскрой материалов', 'image' => 'f3.jpg'],
    ['title' => 'Электроника', 'text' => 'Arduino, датчики, пайка', 'image' => 'f2.jpg'],
    ['title' => 'Проекты', 'text' => 'Командная работа и демо-дни', 'image' => 'f4.jpg'],
    ['title' => 'Курсы', 'text' => 'Бесплатное обучение', 'image' => 'f5.jpg'],
    ['title' => 'Комьюнити', 'text' => 'Встречи, хакатоны, обмен опытом', 'image' => 'f6.jpg'],
];

        return view('pages.home', compact('stats', 'partners', 'gallery'));
    }
}
