<x-layout>
    <x-slot name="title">
        Edit Perfume
    </x-slot>
    <div class="bg-gray-800 mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl">
        <h2 class="text-4xl text-center font-bold mb-4">
            Edit Perfume
        </h2>
        <form method="POST" action="{{ route('perfumes.update',$perfume->id) }}"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-100">
                Perfume Info
            </h2>
            {{-- name --}}
            <x-inputs.text id='name' name='name' label='Perfume name' type='text' placeHolder='Eau De Perfume' value='{{ $perfume->name }}' />

            {{-- description --}}
            <x-inputs.text-area cols='30' rows='7' id='description' name='description' label='Perfume Description'
            placeHolder='A soft and sophisticated musk fragrance that works harmoniously with your natural skin......' value='{{ $perfume->description }}' />

            {{-- price --}}
            <x-inputs.text id='price' name='price' label='Price' type='number' placeHolder='e.g. $100' value='{{ $perfume->price }}' />

            {{-- discount --}}
            <x-inputs.text id='discount' name='discount' label='Discount' type='number' placeHolder='e.g. %50' value='{{ $perfume->discount }}' />


            {{-- ingreadiants --}}
            <x-inputs.text-area id='ingreadiants' name='ingreadiants' label='Ingreadiants'
            placeHolder='White Musk, Cashmere Woo' value='{{ $perfume->ingreadiants }}'/>


            {{-- tags --}}
            <x-inputs.text id='tags' name='tags' label='Tags (comma-separated)' type='text' placeHolder='musk,soft,versatile' value='{{ $perfume->tags }}' />

            {{-- season --}}
            <x-inputs.select id='season' name='season' label='Perfume Type' :value="$perfume->season" :options="[
                'summer'=>'Summer',
                'winter'=>'Winter',
                'neutral'=>'Year-around',
            ]" />

            {{-- perfume image --}}
            <div class="mb-2">
                @if ($perfume->perfume_image)
                    <img src="{{ asset('storage/' . $perfume->perfume_image) }}"
                        alt="Current Perfume Image"
                        class="w-32 h-32 object-cover rounded mb-2">
                @endif
            </div>
            <input type="hidden" name="existing_perfume_image" value="{{ $perfume->perfume_image }}">
            <x-inputs.file id='perfume_image' name='perfume_image' label='Perfume Image (leave empty to keep current)' type='file' />




            <h2 class="text-2xl font-bold mb-6 text-center text-white">
                Provider Info
            </h2>

            {{-- address --}}
            <x-inputs.text id='address' name='address' label='Address' type='text' placeHolder='123 Main St' value='{{ $perfume->address }}' />

            {{-- city --}}
            <x-inputs.text id='city' name='city' label='City' type='text' placeHolder='Albany' value='{{ $perfume->city }}' />

            {{-- state --}}
            <x-inputs.text id='state' name='state' label='State' type='text' placeHolder='NY' value='{{ $perfume->state }}' />
            {{-- zipcode --}}
            <x-inputs.text id='zipcode' name='zipcode' label='ZIP Code' type='text' placeHolder='12201' value='{{ $perfume->zipcode }}' />
            {{-- company name --}}
            <x-inputs.text id='company_name' name='company_name' label='Provider Name' type='text' placeHolder='Provider Name' value='{{ $perfume->company_name }}' />

            {{-- company description --}}
            <x-inputs.text-area id='company_description' name='company_description' label='Provider Description'
            placeHolder='Provider description' value='{{ $perfume->company_description }}' />

            {{-- contact phone --}}
            <x-inputs.text id='contact_phone' name='contact_phone' label='Contact Phone' type='text' placeHolder='1-234-56789' value='{{ $perfume->contact_phone }}' />

            {{-- contact email --}}
            <x-inputs.text id='contact_email' name='contact_email' label='Contact Email' type='text' placeHolder='someone@example.com' value='{{ $perfume->contact_email }}' />

            {{-- company logo --}}
            <div class="mb-2">
                @if ($perfume->company_logo)
                    <img src="{{ asset('storage/' . $perfume->company_logo) }}"
                        alt="Current Provider Logo"
                        class="w-32 h-32 object-cover rounded mb-2">
                @endif
            </div>
            <input type="hidden" name="existing_company_logo" value="{{ $perfume->company_logo }}">
            <x-inputs.file id='company_logo' name='company_logo' label='Provider Logo (leave empty to keep current)' type='file' />


            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
                Save
            </button>
        </form>
    </div>
</x-layout>

