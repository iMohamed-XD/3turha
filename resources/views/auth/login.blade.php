<x-layout>
    <div class="bg-gray-800 rounded-lg shadow-md w-full md:max-w-xl mx-auto mt-12 p-8 py-12">
        <h2 class="text-4xl text-center font-bold mb-4">Login</h2>
        <form method="POST" action="{{ route('login.authenticate') }}">
            @csrf
            <x-inputs.text id='email' name='email' label='Enter your Email' placeHolder='e.g. someone@example.com' type='email' />
            <x-inputs.text id='password' name='password' label='Enter your Password' placeHolder='e.g. 12345678' type='password' />

            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-700
            text-white px-4 py-2 rounded font-bold">
                Login
            </button>
            <p class="mt-4 text-white text-center" >New Here?
                <a class="font-bold hover:bg-gray-700 rounded px-4 py-1" href="{{ route('register') }}">Register Right Now!</a>
            </p>


        </form>
    </div>
</x-layout>
