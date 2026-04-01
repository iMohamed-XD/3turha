<x-layout>
    <div class="bg-gray-900 h-24 px-4 mb-4 flex justify-center items-center rounded">
        <x-search/>
    </div>

    @if(request()->has('query'))
        <a href="{{ route('perfumes.index') }}" class="bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded mb-4 inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Back to all perfumes
        </a>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @forelse($perfumes as $perfume)
        <x-perfume-card :perfume="$perfume" />
        @empty
        <p>No perfumes available</p>
    @endforelse
    </div>
    {{ $perfumes->links() }}
</x-layout>
