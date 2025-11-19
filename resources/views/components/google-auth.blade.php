<div>
    <a {{ $attributes->merge(['class' => 'flex gap-5 bg-white outline-1 outline-slate-400 px-14 py-2 rounded-full cursor-pointer hover:outline-slate-800']) }}>
        <img src="{{ asset('assets/img/google.png') }}" class="w-[30px]" alt="">
        <p class="text-base font-bold">{{ $slot }}</p>
    </a>
</div>