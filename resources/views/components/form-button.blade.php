<div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-white rounded-2xl shadow-lg p-6">
    <div class="text-sm text-gray-600">
        <p class="font-medium">{{ $message }}</p>
        <p class="text-xs mt-1">{{ $note }}</p>
    </div>
    <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all flex items-center gap-2 w-full sm:w-auto justify-center">
        <span>{{ $label }}</span>
        {{ isset($icon) ? $icon : '' }}
    </button>
</div>