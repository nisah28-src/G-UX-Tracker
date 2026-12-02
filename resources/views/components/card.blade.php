
@props(['title'=>'', 'shadow'=>'true'])

<div {{ $attributes->class(['border-2 border-black text-black bg-[#fffdf9] mx-auto p-6', 'shadow-[6px_6px_0_#f97316]'=> $shadow,]) }}>
    <h2 class="text-xl font-bold mb-4">{{ $title }}</h2>
    {{ $slot }}
   <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
    <!--use variant if got different style,-->
    <!--props used to declare the properties that can be passed to the component, e.g. title and shadow.  is used to merge the classes passed to the component with the default classes. $slot is used to display the content passed to the component. -->
    <!--everything is basic PHP, no need to use blade syntax, e.g. {{ $title }} can be replaced with  -->
</div>