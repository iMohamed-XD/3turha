@props(['cols'=>null,'rows'=>null,'id','name','placeHolder'=>'','label'=>null, 'value'=>''])
<div class="mb-4">
    @if ($label)
        <label class="block text-gray-100" for="{{ $id }}">{{ $label }}</label>
    @endif
    <textarea
        @if ($cols) cols="{{ $cols }}" @endif
        @if ($rows) rows="{{ $rows }}" @endif
        id="{{ $id }}"
        name="{{ $name }}"
        class="w-full px-4 py-2 border rounded focus:outline-none @error($name) border-red-500 @enderror focus:bg-gray-600"
        placeholder="{{ $placeHolder }}">{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
