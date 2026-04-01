<x-layout>
    <h2 class="text-3xl text-center mb-4 font-bold p-4 rounded bg-gray-900">Saved Perfumes</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
        @forelse ($bookmarks as $bookmark)
            <x-perfume-card :perfume="$bookmark" />
        @empty
            <p class="text-white text-center">You have no saved perfumes.</p>
        @endforelse
        {{ $bookmarks->links() }}
    </div>
</x-layout>
