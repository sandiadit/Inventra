@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-200 focus:border-[#6366f1] focus:ring-[#6366f1] rounded-xl shadow-[0_1px_2px_0_rgba(0,0,0,0.02)] transition duration-200 px-4 py-2.5']) !!}>
