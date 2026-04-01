@props(['id','name','options'=>[],'label'=>null,'value'=>''])

<div class="mb-4">
    @if ($label)
        <label class="block text-gray-100" for="{{ $id }}">{{ $label }}</label>
    @endif
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        class="w-full px-4 py-2 border rounded bg-gray-800 focus:bg-gray-600 focus:outline-none @error($name) border-red-500 @enderror">
        @foreach ($options as $optionValue => $optionLabel )
            <option value="{{ $optionValue }}" {{ old($name, $value ) == $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
