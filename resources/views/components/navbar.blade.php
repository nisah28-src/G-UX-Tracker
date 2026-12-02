@php
    $links = [
        ['label' => 'Main Page', 'route' => route('mainpage')],
        ['label' => 'Analytics', 'route'=> route('analytics')],

    ];
@endphp


<header class="border-b-2 border-black bg-amber-500 dark:border-gray-700 dark:bg-gray-800">
     <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{route('home')}}" class="text-2xl font-bold">GELANGGANG.</a>

        <ul class="flex gap-x-4">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link['route'] }}" class="text-sm font-semibold text-gray-700 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
</header>