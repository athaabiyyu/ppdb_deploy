<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        {{ $label }}
        @if($required ?? false)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <div class="file-input-wrapper">
        <input 
            type="file" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            accept="{{ $accept ?? '.jpg,.jpeg,.png' }}"
            onchange="updateFileName(this)"
            @if($required ?? false) required @endif
        >
        <label for="{{ $name }}" class="file-input-label">
            {!! $icon ?? '<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>' !!}
            <span class="file-name placeholder">{{ $placeholder ?? 'Pilih file' }}</span>
        </label>
    </div>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>