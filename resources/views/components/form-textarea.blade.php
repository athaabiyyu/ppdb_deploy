<div class="@if(isset($fullWidth)) md:col-span-2 @endif">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        {{ $label }}
        @if($required ?? false)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <textarea 
        name="{{ $name }}"
        rows="{{ $rows ?? 3 }}"
        placeholder="{{ $placeholder ?? '' }}"
        class="input-focus w-full px-4 py-3 border-2 {{ $errors->has($name) ? 'border-red-500' : 'border-gray-200' }} rounded-xl transition-all resize-none"
    >{{ old($name, $value ?? '') }}</textarea>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>