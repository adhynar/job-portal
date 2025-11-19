@props(['mode' => 'fill'])

{{-- Pilihan tipe style button ada 2, yaitu 'fill' dan 'outline' --}}

<div>
    <button @if ($mode == 'fill')
                {{ $attributes->merge(['class' => 'w-[120px] h-[50px] border-2 bg-[#A10000] rounded-full font-bold text-white cursor-pointer']) }}    
            @else
                {{ $attributes->merge(['class' => 'w-[120px] h-[50px] border-2 border-[#A10000] rounded-full font-bold text-[#A10000] cursor-pointer']) }}
            @endif
    >{{ $slot }}</button>
</div>