<form method="get" action="{{ route('perfume.search') }}" class="block mx-5 space-y-2 md:mx-auto md:space-x-2">
    <input
        type="text"
        name="query"
        placeholder="Keywords"
        class="w-full md:w-72 px-4 py-3 focus:outline-none bg-gray-400"
    />
    <button class="w-full md:w-auto bg-yellow-700 hover:bg-yellow-600 text-white px-4 py-3 focus:outline-none" >
        <i class="fa fa-search mr-1"></i> Search
    </button>
</form>
