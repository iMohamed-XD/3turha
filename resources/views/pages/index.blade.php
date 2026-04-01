<div  class="grid grid-cols-1 justify-center align-middle">
<x-layout>
    <h1 class="text-center text-2xl font-bold border border-gray-900 p-4 mb-4">Welcome to 3turha</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @forelse($perfumes as $perfume)
        <x-perfume-card :perfume="$perfume" />
        @empty
        <p>No perfumes available</p>
    @endforelse
    </div>
    <a href="{{ route('perfumes.index') }}" class="text-xl text-center block">
        <i class="fa fa-arrow-alt-circle-right"></i>
        All Perfumes</a>
    <x-bottom-banner/>
</x-layout>
</div>
