<x-layout>
    <x-slot name="title">
        Create New Perfume
    </x-slot>
    <div class="bg-gray-800 mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl">
        <h2 class="text-4xl text-center font-bold mb-4">
            Create New Perfume
        </h2>
        <form method="POST" action="/perfumes"  enctype="multipart/form-data">
        @csrf
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-100">
                Perfume Info
            </h2>
            {{-- name --}}
            <x-inputs.text id='name' name='name' label='Perfume name' type='text' placeHolder='Eau De Perfume' />

            {{-- description --}}
            <x-inputs.text-area cols='30' rows='7' id='description' name='description' label='Perfume Description'
            placeHolder='A soft and sophisticated musk fragrance that works harmoniously with your natural skin......' />

            {{-- price --}}
            <x-inputs.text id='price' name='price' label='Price' type='number' placeHolder='e.g. $100' />

            {{-- discount --}}
            <x-inputs.text id='discount' name='discount' label='Discount' type='number' placeHolder='e.g. %50' />


            {{-- ingreadiants --}}
            <x-inputs.text-area id='ingreadiants' name='ingreadiants' label='Ingreadiants'
            placeHolder='White Musk, Cashmere Woo'/>


            {{-- tags --}}
            <x-inputs.text id='tags' name='tags' label='Tags (comma-separated)' type='text' placeHolder='musk,soft,versatile' />

            {{-- season --}}
            <x-inputs.select id='season' name='season' label='Perfume Type' :options="[
                'summer'=>'Summer',
                'winter'=>'Winter',
                'neutral'=>'Year-around',
            ]" />

            {{-- perfume image --}}
            <x-inputs.file id='perfume_image' name='perfume_image' label='Perfume Image' type='file' />




            <h2 class="text-2xl font-bold mb-6 text-center text-white">
                Provider Info
            </h2>

            {{-- address --}}
            <x-inputs.text id='address' name='address' label='Address' type='text' placeHolder='123 Main St' />

            {{-- city --}}
            <x-inputs.text id='city' name='city' label='City' type='text' placeHolder='Albany' />

            {{-- state --}}
            <x-inputs.text id='state' name='state' label='State' type='text' placeHolder='NY' />
            {{-- zipcode --}}
            <x-inputs.text id='zipcode' name='zipcode' label='ZIP Code' type='text' placeHolder='12201' />
            {{-- company name --}}
            <x-inputs.text id='company_name' name='company_name' label='Provider Name' type='text' placeHolder='Provider Name' />

            {{-- company description --}}
            <x-inputs.text-area id='company_description' name='company_description' label='Provider Description'
            placeHolder='Provider description'/>

            {{-- contact phone --}}
            <x-inputs.text id='contact_phone' name='contact_phone' label='Contact Phone' type='text' placeHolder='1-234-56789' />

            {{-- contact email --}}
            <x-inputs.text id='contact_email' name='contact_email' label='Contact Email' type='text' placeHolder='someone@example.com' />

            {{-- company logo --}}
            <x-inputs.file id='company_logo' name='company_logo' label='Provider Logo' type='file' />


            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
                Save
            </button>
        </form>
    </div>
</x-layout>

