@props([
    'name', 
    'label' => null, 
    'checked' => false, 
    'value' => '1'
])

<label {{ $attributes->merge(['class' => 'relative inline-flex items-center cursor-pointer group']) }}>
    <input type="hidden" name="{{ $name }}" value="0">
    
    <input type="checkbox" 
           name="{{ $name }}" 
           value="{{ $value }}" 
           {{ $checked ? 'checked' : '' }}
           class="sr-only peer">

    <div class="w-9 h-5 bg-zinc-700 peer-focus:outline-none rounded-full peer 
                peer-checked:after:translate-x-full peer-checked:after:border-white 
                after:content-[''] after:absolute after:top-[2px] after:left-[2px] 
                after:bg-white after:border-gray-300 after:border after:rounded-full 
                after:h-4 after:w-4 after:transition-all 
                peer-checked:bg-accent"></div>

    @if($label)
        <span class="ml-2 text-sm text-text-secondary group-hover:text-text-primary transition-colors">
            {{ $label }}
        </span>
    @endif
</label>