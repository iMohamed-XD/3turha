<x-layout>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 px-4 py-8">

        {{-- Main Content --}}
        <section class="md:col-span-3 flex flex-col gap-6">

            {{-- Top Bar: Back + Actions --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('perfumes.index') }}"
                    class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-yellow-400 transition-colors duration-150">
                    ← Back to Collection
                </a>

                @can('update', $perfume)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('perfumes.edit', $perfume->id) }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-yellow-300 bg-yellow-900/40 border border-yellow-800 hover:bg-yellow-700 hover:text-white transition-all duration-150">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('perfumes.destroy', $perfume->id) }}"
                                onsubmit="return confirm('Delete {{ $perfume->name }}? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-red-400 bg-red-900/20 border border-red-900 hover:bg-red-800 hover:text-white transition-all duration-150">
                                Delete
                            </button>
                        </form>
                    </div>
                @endcan
            </div>

            {{-- Hero Card: Image + Core Info --}}
            <div class="rounded-xl bg-gray-900 border border-gray-800 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

                    {{-- Image --}}
                    <div class="relative bg-gray-800 h-80 md:h-auto overflow-hidden">
                        <img
                            src="/storage/{{ $perfume->perfume_image }}"
                            alt="{{ $perfume->name }}"
                            class="w-full h-full object-cover"
                        />
                        {{-- Season overlay --}}
                        <div class="absolute top-4 left-4">
                            @if ($perfume->season == "winter")
                                <span class="text-xs font-medium bg-sky-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">❄ Winter</span>
                            @elseif ($perfume->season == "summer")
                                <span class="text-xs font-medium bg-lime-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">☀ Summer</span>
                            @else
                                <span class="text-xs font-medium bg-purple-600/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                                    ✦ {{ $perfume->season === 'neutral' ? 'Year-round' : ucfirst($perfume->season) }}
                                </span>
                            @endif
                        </div>
                        @if($perfume->discount > 0)
                            <div class="absolute top-4 right-4">
                                <span class="text-xs font-bold bg-green-500/90 text-white rounded-full px-2.5 py-1 backdrop-blur-sm">
                                    {{ $perfume->discount }}% off
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="p-7 flex flex-col justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-yellow-400 mb-1">{{ $perfume->company_name }}</p>
                            <h2 class="text-3xl font-bold text-white tracking-tight mb-3">{{ $perfume->name }}</h2>
                            <p class="text-gray-400 text-sm leading-relaxed">{{ $perfume->description }}</p>
                        </div>

                        <div class="mt-6 space-y-3">
                            {{-- Price --}}
                            <div class="flex items-center justify-between py-3 border-t border-gray-800">
                                <span class="text-xs uppercase tracking-wider text-gray-500">Price</span>
                                <span class="text-white font-bold text-xl">${{ number_format($perfume->price, 2) }}</span>
                            </div>

                            {{-- Location --}}
                            <div class="flex items-center justify-between py-3 border-t border-gray-800">
                                <span class="text-xs uppercase tracking-wider text-gray-500">Provider Location</span>
                                <span class="text-gray-300 text-sm">{{ $perfume->city }}, {{ $perfume->state }}</span>
                            </div>

                            {{-- Tags --}}
                            @if ($perfume->tags)
                                <div class="flex items-start justify-between py-3 border-t border-gray-800">
                                    <span class="text-xs uppercase tracking-wider text-gray-500 mt-1">Tags</span>
                                    <div class="flex flex-wrap gap-1.5 justify-end">
                                        @foreach(explode(',', $perfume->tags) as $tag)
                                            <span class="text-xs border border-gray-700 text-gray-400 rounded-full px-2.5 py-0.5">
                                                {{ trim($tag) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ingredients --}}
            @if ($perfume->ingreadiants)
                <div class="rounded-xl bg-gray-900 border border-gray-800 p-6">
                    <p class="text-xs uppercase tracking-widest text-yellow-400 mb-1">Composition</p>
                    <h3 class="text-lg font-semibold text-white mb-3">Ingredients</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">{{ $perfume->ingreadiants }}</p>
                </div>
            @endif

            {{-- Buy Now --}}

            @auth
                <div x-data="{ open: false }" >
                <button @click="open = true"
                class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl text-sm font-semibold text-white bg-yellow-700 hover:bg-yellow-600 border border-yellow-600 transition-all duration-150">
                    Buy Now →
                </button>
                <div x-cloak x-show="open" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50" >
                    <div @click.away="open = false" class="bg-gray-800 p-6 rounded-lg shadow-md w-full max-w-md">
                        <h2 class="text-2xl font-bold mb-4">Contact Provider</h2>
                        <h3 class="text-lg font-semibold mb-4">
                            Buy {{ $perfume->name }}
                        </h3>
                        <form method="POST" action="{{ route('buyer.store', $perfume) }}" enctype="multipart/form-data">
                        @csrf
                            <x-inputs.text name="fullname" id="fullname" label="Full Name" placeHolder="Your full name" required/>
                            <x-inputs.text name="email" id="email" label="Email Address" placeHolder="Your email address"  required/>
                            <x-inputs.text name="phone" id="phone" label="Phone Number" placeHolder="Your phone number" />
                            <x-inputs.text-area name="message" id="message" label="Message" placeHolder="Your message" />
                            <x-inputs.text name="location" id="location" label="Your Location" placeHolder="City, State or Country" />
                            <x-inputs.file name="resume" id="resume" label="Upload Resume (PDF)" accept=".pdf" required/>
                            <button type="submit" class="flex my-4 items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-500 border border-yellow-500 transition-all duration-150">
                                Submit
                            </button>
                            <button type="reset" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-500 border border-red-500 transition-all duration-150">
                                Reset
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <p class="text-center text-2xl text-white bg-gray-400 rounded p-4 my-4" >
                <i class="fas fa-circle mr-4"></i>
                Log in to buy this Perfume</p>
            @endauth

            {{-- Map --}}
            <div class="rounded-xl overflow-hidden border border-gray-800">
                <div id="map" class="w-full h-64"></div>
            </div>

        </section>

        {{-- Sidebar: Provider --}}
        <aside class="flex flex-col gap-4">
            <div class="rounded-xl bg-gray-900 border border-gray-800 p-6 sticky top-6">
                <p class="text-xs uppercase tracking-widest text-yellow-400 mb-4 text-center">Provider</p>
                @if ($perfume->company_logo)
                    <div class="w-full h-36 rounded-lg overflow-hidden bg-gray-800 mb-4 ring-1 ring-gray-700">
                        <img src="/storage/{{ $perfume->company_logo }}" alt="{{ $perfume->company_name }}"
                            class="w-full h-full object-cover" />
                    </div>
                @endif
                <h4 class="text-white font-bold text-lg">{{ $perfume->company_name }}</h4>
                @if ($perfume->company_description)
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">{{ $perfume->company_description }}</p>
                @endif
                @guest
                    <p class=" rounded mt-10 bg-gray-600 font-bold w-full py-2 text-white text-center">You have to log in to Wishlist a perfume</p>
                @else
                    @if (auth()->user()->bookmarks()->where('perfume_id', $perfume->id)->exists())
                        <div class="border-t border-gray-800 mt-5 pt-5">
                            <form action="{{ route('bookmarks.remove', $perfume->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-red-300 bg-red-900/40 border border-red-800 hover:bg-red-700 hover:text-white transition-all duration-150">
                                    ✦ Remove from Wishlist
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="border-t border-gray-800 mt-5 pt-5">
                            <form action="{{ route('bookmarks.add', $perfume->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-yellow-300 bg-yellow-900/40 border border-yellow-800 hover:bg-yellow-700 hover:text-white transition-all duration-150">
                                    ✦ Add to Wishlist
                                </button>
                            </form>
                        </div>
                    @endif
                @endguest
            </div>
        </aside>
    </div>
</x-layout>
