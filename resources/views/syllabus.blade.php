@php
    $lessons = [
        [
            'title' => 'Lesson 1',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
        [
            'title' => 'Lesson 2',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
        [
            'title' => 'Lesson 3',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
        [
            'title' => 'Lesson 4',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
        [
            'title' => 'Lesson 5',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
        [
            'title' => 'Lesson 6',
            'description' => 'Introduction to the course and overview of the syllabus.',
        ],
    ];
    @endphp


<x-layout title="Lessons">

<h1 class="text-3xl font-bold mb-6">Syllabus</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

   @foreach ($lessons as $Lesson)
    <x-card class="justify-start transition hover:-translate-y-0.5 hover:shadow-[10px_10px_0_#111]" title="{{ $Lesson['title'] }}">
        <p class="text-gray-700 dark:text-gray-300">{{ $Lesson['description'] }}</p>
    </x-card>
    @endforeach
    </div>