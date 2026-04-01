@props(['id','name','type'=>'file','label'=>null,'value'=>'','placeHolder'=>'', 'required'=>false,'accept'=>''])

<div class="mb-4">
    @if ($label)
        <label class="block text-gray-100" for="{{ $id }}">{{ $label }}</label>
    @endif
    <input
        id="{{ $id }}"
        type="{{ $type }}"
        name="{{ $name }}"
        placeholder="{{ $placeHolder }}"
        accept="{{ $accept }}"
        {{ $required ? 'required' : '' }}
        class="w-full bg-gray-950 border border-gray-700 hover:border-gray-500 focus:border-yellow-600 focus:ring-1 focus:ring-yellow-600 rounded-lg px-4 py-2.5 text-white text-sm outline-none transition-all duration-150 @error($name) border-red-500 @enderror"
    />
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

