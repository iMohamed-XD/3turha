@props(['heading'=>'Looking For Perfumes',
    'subHeading'=>'Post your Perfumes and find the perfect
                        customer.'
    ])

<section class="container mx-auto my-6">
            <div
                class="bg-gray-800 text-white rounded p-4 flex items-center justify-between flex-col md:flex-row gap-4"
            >
                <div>
                    <h2 class="text-xl font-semibold">{{ $heading }}</h2>
                    <p class="text-gray-200 text-lg mt-2">
                        {{ $subHeading }}
                    </p>
                </div>
                <x-button-link url="/perfumes/create" icon="edit">Add Perfume</x-button-link>
            </div>
        </section>
