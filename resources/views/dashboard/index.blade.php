<x-layout>
    {{-- Header --}}
    <div class="px-8 pt-10 pb-6 border-b border-gray-700">
        <p class="text-xs uppercase tracking-widest text-yellow-400 mb-1">Management</p>
        <h1 class="text-4xl font-bold text-white tracking-tight">Your Collection</h1>
        <p class="text-gray-300 text-sm mt-1">{{ $perfumes->count() }} fragrance{{ $perfumes->count() !== 1 ? 's' : '' }} in your portfolio</p>
    </div>

    {{-- Two Column Layout --}}
    <div class="px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        {{-- LEFT: Profile Info --}}
        <div class="lg:col-span-1">
            <div class="sticky top-8 bg-gray-900 border border-gray-800 rounded-2xl p-6">
                <p class="text-xs flex justify-center uppercase tracking-widest text-yellow-400 mb-1">Account</p>
                <h2 class="text-xl flex justify-center font-bold text-white tracking-tight mb-5">Profile Settings</h2>
                <div class="mb-2 flex justify-center">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}"
                                alt="{{ $user->name }}'s avatar"
                                class="w-32 h-32 object-cover rounded mb-2">
                        @endif
                    </div>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-1">
                    @csrf
                    @method('PUT')

                    <x-inputs.text id="name" name="name" label="Name" value="{{ $user->name }}" />
                    <x-inputs.text id="email" name="email" type="email" label="E-mail" value="{{ $user->email }}" />
                    <input type="hidden" name="existing_perfume_image" value="{{ $user->avatar }}">
                    <x-inputs.file id="avatar" name="avatar" label="Avatar" />

                    <div class="pt-1">
                        <button
                            type="submit"
                            class="w-full py-2.5 rounded-lg text-sm font-semibold text-black bg-yellow-400 hover:bg-yellow-300 active:scale-95 transition-all duration-150"
                        >
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RIGHT: Perfume Collection --}}
        <div class="lg:col-span-2">
            <p class="text-xs uppercase tracking-widest text-yellow-400 mb-1">Collection</p>
            <h2 class="text-xl font-bold text-white tracking-tight mb-5">Your Fragrances</h2>

            @forelse($perfumes as $perfume)
                <div class="group flex items-center justify-between gap-6 px-5 py-4 mb-3 rounded-xl bg-gray-900 border border-gray-800 hover:border-yellow-700 hover:bg-gray-800 transition-all duration-200">

                    {{-- Left: Image + Info --}}
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 rounded-lg overflow-hidden bg-gray-800 shrink-0 ring-1 ring-gray-700 group-hover:ring-yellow-600 transition-all duration-200">
                            <img
                                src="/storage/{{ $perfume->perfume_image }}"
                                alt="{{ $perfume->name }}"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div class="min-w-0">
                            <p class="text-white font-semibold text-base truncate">{{ $perfume->name }}</p>
                            <p class="text-gray-500 text-xs mt-0.5">{{ $perfume->company_name }}</p>
                        </div>
                    </div>

                    {{-- Center: Price + Discount --}}
                    <div class="hidden md:flex items-center gap-4 shrink-0">
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-0.5">Price</p>
                            <p class="text-white font-medium text-sm">${{ number_format($perfume->price, 2) }}</p>
                        </div>
                        <div class="w-px h-8 bg-gray-700"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-0.5">Discount</p>
                            @if($perfume->discount > 0)
                                <span class="text-xs font-semibold text-green-400">{{ $perfume->discount }}% off</span>
                            @else
                                <span class="text-xs text-gray-600">—</span>
                            @endif
                        </div>
                    </div>

                    {{-- Right: Actions --}}
                    @can('update', $perfume)
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('perfumes.edit', $perfume->id) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-yellow-300 bg-yellow-900/40 border border-yellow-800 hover:bg-yellow-800 hover:text-white transition-all duration-150"
                            >
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('perfumes.destroy', $perfume->id) }}?from=dashboard"
                                onsubmit="return confirm('Delete {{ $perfume->name }}? This cannot be undone.')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-red-400 bg-red-900/20 border border-red-900 hover:bg-red-800 hover:text-white transition-all duration-150"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>

                    @endcan

                </div>
                <div class="mt-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-0.5">Buyers</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($perfume->buyers as $buyer)
                                    <div class="py-2">
                                        <p class="text-white">
                                            <strong>
                                                Name: {{ $buyer->fullname }}
                                            </strong>
                                        </p>

                                        <p class="text-white">
                                            <strong>
                                                Phone: {{ $buyer->phone }}
                                            </strong>
                                        </p>

                                        <p class="text-white">
                                            <strong>
                                                Email: {{ $buyer->email }}
                                            </strong>
                                        </p>

                                        <p class="text-white">
                                            <strong>
                                                Location: {{ $buyer->location }}
                                            </strong>
                                        </p>

                                        <p class=" text-white my-4">
                                            <a href="{{ asset('storage/'. $buyer->resume) }}" class="text-blue-500 hover:text-blue-700" download>
                                                <i class="fas fa-download"></i>
                                                View Details</a>
                                        </p>
                                        <p class=" text-white my-4">
                                            <form action="{{ route('buyer.destroy', $buyer->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-500 hover:text-red-700" >
                                                <i class="fas fa-download"></i>
                                                Delete order
                                            </button>
                                            </form>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                {{ $perfumes->links() }}
            @empty
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-16 h-16 rounded-full bg-gray-800 flex items-center justify-center mb-4">
                        <span class="text-3xl">🧴</span>
                    </div>
                    <p class="text-white font-semibold text-lg">No fragrances yet</p>
                    <p class="text-gray-500 text-sm mt-1">Add your first perfume to get started</p>
                </div>
            @endforelse
        </div>

    </div>
</x-layout>
