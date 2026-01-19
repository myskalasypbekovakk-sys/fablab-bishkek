<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseGroup;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Arduino ----------
        $arduino = Course::create([
            'title' => 'Arduino: электроника с нуля',
            'slug' => 'arduino-elektronika',
            'short_description' => 'Изучаем основы электроники, работаем с датчиками и пишем первые программы.',
            'duration' => '4 недели',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $arduino->id,
            'title' => 'Поток Март 2026',
            'start_date' => '2026-03-10',
            'end_date' => '2026-04-07',
            'time_text' => 'Вт / Чт 18:30',
            'is_active' => 1,
        ]);

        // ---------- 3D печать ----------
        $print3d = Course::create([
            'title' => '3D-печать и моделирование',
            'slug' => '3d-printing',
            'short_description' => 'Создание 3D-моделей и печать деталей на 3D-принтере.',
            'duration' => '3 недели',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $print3d->id,
            'title' => 'Поток Апрель 2026',
            'start_date' => '2026-04-15',
            'end_date' => '2026-05-05',
            'time_text' => 'Пн / Ср 17:00',
            'is_active' => 1,
        ]);

        // ---------- Лазер ----------
        $laser = Course::create([
            'title' => 'Лазерная резка и дизайн',
            'slug' => 'laser-cutting',
            'short_description' => 'Работа с лазерным станком: резка, гравировка, макеты.',
            'duration' => '2 недели',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $laser->id,
            'title' => 'Поток Май 2026',
            'start_date' => '2026-05-10',
            'end_date' => '2026-05-24',
            'time_text' => 'Сб 12:00',
            'is_active' => 1,
        ]);

        // ---------- Прототипирование ----------
        $proto = Course::create([
            'title' => 'Прототипирование проектов',
            'slug' => 'prototyping',
            'short_description' => 'Командная работа над реальными проектами: от идеи до прототипа.',
            'duration' => '4–6 недель',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $proto->id,
            'title' => 'Летний поток 2026',
            'start_date' => '2026-06-01',
            'end_date' => '2026-07-10',
            'time_text' => 'По договорённости',
            'is_active' => 1,
        ]);

        // ---------- Цифровое производство ----------
        $df = Course::create([
            'title' => 'Digital Fabrication (Цифровое производство)',
            'slug' => 'Digital-Fabrication',
            'short_description' => 'Изучаем основное оборудование и ПО для работы с ним.',
            'duration' => '8 недель',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $arduino->id,
            'title' => 'Поток Март 2026',
            'start_date' => '2026-03-10',
            'end_date' => '2026-04-07',
            'time_text' => 'Вт / Чт 18:30',
            'is_active' => 1,
        ]);

        // ---------- Менеджер ----------
        $lmt = Course::create([
            'title' => 'Labor Manajer Training (Менеджер лаборатории)',
            'slug' => 'LMT',
            'short_description' => 'Курс предназначен для выпусников курса Цифровое производство и напраален на подготовку менеджеров тенхических лабораторий',
            'duration' => '8 недель',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $arduino->id,
            'title' => 'Поток Март 2026',
            'start_date' => '2026-03-10',
            'end_date' => '2026-04-07',
            'time_text' => 'Вт / Чт 18:30',
            'is_active' => 1,
        ]);
        
        $pt = Course::create([
            'title' => 'Professor Training ',
            'slug' => 'PT',
            'short_description' => 'Курс предназначен для преподавателей ВУЗов и направлен на их обучение пользованием оборудования',
            'duration' => '4 недель',
            'is_active' => 1,
        ]);

        CourseGroup::create([
            'course_id' => $arduino->id,
            'title' => 'Поток Март 2026',
            'start_date' => '2026-03-10',
            'end_date' => '2026-04-07',
            'time_text' => 'Вт / Чт 18:30',
            'is_active' => 1,
        ]);
    }
}
