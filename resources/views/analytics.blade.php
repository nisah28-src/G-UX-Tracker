@php

    $currentDate = now();
    $currentMonth = $currentDate->month;
    $currentYear = $currentDate->year;

    //getting 1st day of the month
    $firstDayofMonth= \Carbon\Carbon::create($currentYear, $currentMonth, 1);

    //getting last day of month
    $lastDayofMonth= $firstDayofMonth->copy()->endOfMonth();

    //get number of days in month
    $daysInMonth = $lastDayofMonth->day;

    //get number of blank days before the month starts (to align the first day of the month with the correct day of the week)
    $blanks = $firstDayofMonth->dayOfWeek;

    // Create an array to hold the dates of the month
    $datesInMonth = [];

    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = \Carbon\Carbon::create($currentYear, $currentMonth, $day);
        $datesInMonth[] = [
            'date' => $date,
            'dayOfWeek' => $date->dayOfWeek,
        ];
    }

    //header for the days of the week, as array  
    //blank days count before the exact date of month starts
    //displaying the dates of the month, key(datesInMonth) accessing value through $dateInfo, checking if the date is today and applying a different background color if it is
@endphp

<x-layout title="Analytics">
    <h1 class="text-3xl font-bold mb-6">Training Analysis</h1>

    <div class= "flex flex-row gap-6">
    <x-card class="justify-start" title="Hello!">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Main Page</h1>
        <p class="text-gray-700 dark:text-gray-300">This is the main page of the application.</p>
    </x-card>
    <x-card class="justify-start" title="Attendance Board">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Attendance Board</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view and manage attendance records.</p>
    </x-card>
    <x-card class="justify-start" title="Syllabus View">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Syllabus View</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the course syllabus.</p>
    </x-card>
</div>

<div class="flex flex-row gap-2 m-6 justify-around shadow">
    <x-card :shadow="false">
    <div>
    <h1 class="text-3xl font-bold mb-6 mt-6">Date</h1>   
        <div class="grid grid-cols-7 border-black">

        @foreach (['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'] as $day)
        <div class="border-2 border-black p-4">
            <p class="text-lg font-bold">{{ ucfirst($day) }}</p>
        </div>
        @endforeach

        @for($i = 0; $i < $blanks; $i++)
            <div class="border"></div>
        @endfor

        @foreach ($datesInMonth as $dateInfo)
            <div class="min-h-24 border p-2 {{$dateInfo['date']->isToday() ? 'bg-orange-100': ''}}">{{ $dateInfo['date']->format('d') }}</div>
        
        @endforeach
    
         </div>
    </div>
    </x-card>


    <div class="flex flex-col gap-2 mt-20">
    <x-card class="justify-end" title="Announcements">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Announcements</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the latest announcements.</p>
    </x-card>
    <x-card class="justify-end" title="Announcements">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Announcements</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the latest announcements.</p>
    </x-card>

</div>
    
    

</x-layout>