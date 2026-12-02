
<x-layout title="Main Page">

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
        <a href="{{ route('syllabus') }}" class="text-blue-500 hover:underline">Go to Syllabus</a>
    </x-card>
</div>

<div class="flex flex-row gap-2 mt-6">
    <x-card class="justify-start" title="Announcements">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Announcements</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the latest announcements.</p>
    </x-card>
    <div class="flex flex-col gap-2 mt-6">
    <x-card class="justify-start" title="Announcements">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Announcements</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the latest announcements.</p>
    </x-card>
    <x-card class="justify-start" title="Announcements">
        <h1 class="text-2xl font-bold mb-4">Welcome to the Announcements</h1>
        <p class="text-gray-700 dark:text-gray-300">This is where you can view the latest announcements.</p>
    </x-card>
</div>
</div>


</x-layout>
   