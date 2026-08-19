@props(['name', 'label', 'icon' => '', 'type' => 'text', 'placeholder' => ''])

<div>
    <label for="{{ $name }}" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
        <span>{{ $icon }}</span> <span>{{ $label }}</span>
    </label>
    
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full bg-gray-950 text-gray-200 border rounded-lg px-4 py-2 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition shadow-inner placeholder:text-gray-600 ' . ($errors->has($name) ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-700')]) }}>
    
    @error($name)
        <p class="text-red-500 text-[10px] mt-1.5 font-bold tracking-wide flex items-center space-x-1">
            <span>⚠️</span> <span>{{ $message }}</span>
        </p>
    @enderror
</div>