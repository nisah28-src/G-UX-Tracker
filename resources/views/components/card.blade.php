
@props(['title'=>'null'])

<div {{ $attributes->class('border-2 border-black bg-[#fffdf9] mx-auto p-6 shadow-[6px_6px_0_#111]') }}>
    <h2 class="text-xl font-bold mb-4">{{ $title }}</h2>
    {{ $slot }}
   <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div>