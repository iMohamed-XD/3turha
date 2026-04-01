@props(['perfume'])

<div class="group relative flex flex-col rounded-xl bg-gray-900 border border-gray-800 hover:border-yellow-700 overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-yellow-950/40">

    {{-- Image --}}
    <div class="relative overflow-hidden h-64 bg-gray-800">
        <img
            src="/storage/{{ $perfume->perfume_image }}"
            alt="{{ $perfume->name }}"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        />

        {{-- Season badge overlay --}}
        <div class="absolute top-3 left-3">
            @if ($perfume->season == "winter")
                <span class="text-xs font-medium bg-sky-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                    ❄ Winter
                </span>
            @elseif ($perfume->season == "summer")
                <span class="text-xs font-medium bg-lime-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                    ☀ Summer
                </span>
            @else
                <span class="text-xs font-medium bg-yellow-600/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                    ✦ {{ $perfume->season === 'neutral' ? 'Year-round' : ucfirst($perfume->season) }}
                </span>
            @endif
        </div>

        {{-- Discount badge overlay --}}
        @if($perfume->discount > 0)
            <div class="absolute top-3 right-3">
                <span class="text-xs font-bold bg-green-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                    {{ $perfume->discount }}% off
                </span>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex flex-col flex-1 p-5">

        {{-- Name + Brand --}}
        <div class="mb-3">
            <h2 class="text-lg font-semibold text-white leading-snug tracking-tight">{{ $perfume->name }}</h2>
            <p class="text-xs uppercase tracking-widest text-yellow-400 mt-0.5">{{ $perfume->company_name }}</p>
        </div>

        {{-- Description --}}
        <p class="text-gray-500 text-sm leading-relaxed mb-4">
            {{ Str::limit($perfume->description, 100) }}
        </p>

        {{-- Tags --}}
        @if ($perfume->tags)
            <div class="flex flex-wrap gap-1.5 mb-4">
                @foreach(explode(',', $perfume->tags) as $tag)
                    <span class="text-xs border border-gray-700 text-gray-400 rounded-full px-2.5 py-0.5 hover:border-yellow-700 hover:text-yellow-400 transition-colors duration-150">
                        {{ trim($tag) }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Spacer to push price + button to bottom --}}
        <div class="mt-auto">

            {{-- Divider --}}
            <div class="border-t border-gray-800 mb-4"></div>

            {{-- Price + CTA --}}
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Price</p>
                    <p class="text-white font-bold text-lg">${{ number_format($perfume->price, 2) }}</p>
                </div>

                    <a href="{{ route('perfumes.show', $perfume->id) }}"
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg text-sm font-medium text-yellow-300 bg-yellow-900/40 border border-yellow-800 hover:bg-yellow-700 hover:text-white transition-all duration-150"
                >
                    View Details
                    <span class="text-yellow-400 group-hover:translate-x-0.5 transition-transform duration-150">→</span>
                </a>
            </div>

        </div>
    </div>
</div>
