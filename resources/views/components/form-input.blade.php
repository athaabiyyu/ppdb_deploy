<div class="@if(isset($fullWidth)) md:col-span-2 @endif">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        {{ $label }}
        @if($required ?? false)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <input 
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? '') }}"
        placeholder="{{ $placeholder ?? '' }}"
        @if(isset($maxlength) && $type !== 'number') maxlength="{{ $maxlength }}" @endif
        @if(isset($min)) min="{{ $min }}" @endif
        @if(isset($maxlength) && $type === 'number') data-maxlength="{{ $maxlength }}" @endif
        class="input-focus w-full px-4 py-3 border-2 {{ $errors->has($name) ? 'border-red-500' : 'border-gray-200' }} rounded-xl transition-all"
    >
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numberInputs = document.querySelectorAll('input[data-maxlength][type="number"]');
            
            numberInputs.forEach(input => {
                const maxLength = parseInt(input.getAttribute('data-maxlength'));
                
                input.addEventListener('input', function() {
                    if (this.value.length > maxLength) {
                        this.value = this.value.slice(0, maxLength);
                    }
                });
            });
        });
    </script>
@endpush