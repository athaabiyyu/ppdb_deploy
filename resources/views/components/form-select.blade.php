<div class="@if(isset($fullWidth)) md:col-span-2 @endif">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        {{ $label }}
        @if($required ?? false)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <div class="relative">
        <span class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
            </svg>
        </span>

        <select 
            name="{{ $name }}"
            @if(isset($id)) id="{{ $id }}" @endif
            class="w-full appearance-none px-4 py-3 border-2 {{ $errors->has($name) ? 'border-red-500' : 'border-gray-200' }} rounded-xl bg-white text-gray-700 pr-12 cursor-pointer transition-all hover:border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500"
        >
            <option value="" disabled {{ old($name, $selected ?? '') == '' ? 'selected' : '' }} class="text-gray-400">
                {{ $placeholder ?? 'Pilih opsi' }}
            </option>
            @foreach($options as $value => $label)
                <option value="{{ $value }}" {{ old($name, $selected ?? '') == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>