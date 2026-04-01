@props([
    'icon'=>null,
    'bgClass'=>'',
    'hoverClass'=>'hover:bg-yellow-600',
    'textClass'=>'text-white',
    'block'=>null
    ])
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="{{ $bgClass }} {{ $hoverClass }} {{ $textClass }} {{ $block ? "block" : "" }} px-4 py-2 rounded hover:shadow-md transition duration-300">
        <i class="fa fa-sign-out"></i>
        Logout
    </button>
</form>
