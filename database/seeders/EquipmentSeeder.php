<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        Equipment::query()->delete(); // чтобы не дублировалось при повторном запуске

        Equipment::insert([
            [
                'title' => '3D-принтер',
                'slug' => '3d-printer',
                'image' => 'images/equipment/3d.jpg',
                'short_description' => 'Печать прототипов и деталей из пластика (PLA/ABS).',
                'description' => 'Подходит для корпусов, креплений, макетов и учебных проектов.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'ЧПУ (CNC) станок',
                'slug' => 'cnc-chpu',
                'image' => 'images/equipment/chpu.jpg',
                'short_description' => 'Фрезеровка дерева/пластика для прототипов и деталей.',
                'description' => 'Используется для точных деталей, макетов и небольших серий.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Набор Arduino / электроника',
                'slug' => 'arduino-kit',
                'image' => 'images/equipment/kit.png',
                'short_description' => 'Датчики, провода, платы и модули для проектов.',
                'description' => 'Идеально для старта в электронике, прототипировании и робототехнике.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Лазерный резак',
                'slug' => 'laser-cutter',
                'image' => 'images/equipment/laser.jpeg',
                'short_description' => 'Резка и гравировка фанеры, акрила и других материалов.',
                'description' => 'Для макетов, деталей, сувениров, табличек и брендированных изделий.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Плоттер / резак (плёнка, наклейки)',
                'slug' => 'plotter',
                'image' => 'images/equipment/plotter.jpg',
                'short_description' => 'Наклейки, трафареты, винил и оформление проектов.',
                'description' => 'Отлично подходит для брендинга, мерча и визуального оформления макетов.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Паяльная станция',
                'slug' => 'soldering-station',
                'image' => 'images/equipment/ps.jpg',
                'short_description' => 'Сборка электронных схем, пайка компонентов и ремонт.',
                'description' => 'Для Arduino, электроники, прототипов и мелкого ремонта.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Швейная машина',
                'slug' => 'sewing-machine',
                'image' => 'images/equipment/sew.jpg',
                'short_description' => 'Текстильные проекты, чехлы, элементы дизайна.',
                'description' => 'Можно делать сумки, чехлы для устройств, тканевые элементы для прототипов.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Ручной инструмент и наборы',
                'slug' => 'tools',
                'image' => 'images/equipment/tools.jpg',
                'short_description' => 'Инструменты для сборки, крепежа и работы с материалами.',
                'description' => 'От отвёрток до клеевых пистолетов — всё для сборки проектов.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Вакуумный стол / пресс',
                'slug' => 'vacuum',
                'image' => 'images/equipment/vakuum.jpg',
                'short_description' => 'Фиксация материалов и аккуратная работа с деталями.',
                'description' => 'Полезно для точных работ, макетов и обработки материалов.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Гидро/водная резка (учебная зона)',
                'slug' => 'water',
                'image' => 'images/equipment/water.jpg',
                'short_description' => 'Демонстрация технологий обработки и резки.',
                'description' => 'Используется для знакомства с процессами и безопасной практики.',
                'is_active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
