<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseGroup;

class OneCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::create([
            'title' => 'Arduino: электроника с нуля',
            'slug' => 'arduino-elektronika-s-nulya',
            'duration' => '4 недели',
            'short_description' => 'Собираем схемы, подключаем датчики и пишем первые программы для Arduino.',
            'description' => 'Курс для начинающих. Разберём основы электроники, макетную плату, датчики, сервоприводы и основы программирования Arduino.',
            'image' => null,
            'is_active' => true,
        ]);

        CourseGroup::create([
            'course_id' => $course->id,
            'title' => 'Поток Февраль 2026',
            'start_date' => '2026-02-10',
            'end_date' => '2026-03-10',
            'time_text' => 'Вт/Чт 18:30',
            'is_active' => true,
        ]);

        CourseGroup::create([
            'course_id' => $course->id,
            'title' => 'Поток Март 2026',
            'start_date' => '2026-03-15',
            'end_date' => '2026-04-15',
            'time_text' => 'Сб 12:00',
            'is_active' => true,
        ]);
    }
}
