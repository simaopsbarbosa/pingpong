@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-zinc-900 border border-zinc-700'])

@php
switch ($align) {
    case 'left':
        $alignmentClasses = 'origin-top-left left-0';
        break;
    case 'top':
        $alignmentClasses = 'origin-top';
        break;
    case 'right':
    default:
        $alignmentClasses = 'origin-top-right right-0';
        break;
}

switch ($width) {
    case '48':
        $width = 'w-48';
        break;
    default:
        $width = $width;
        break;
}
@endphp

<div class="relative inline-block text-left dropdown-container">
    <div class="dropdown-button cursor-pointer">
        {{ $trigger }}
    </div>

    <div class="dropdown-menu hidden absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }} {{ $contentClasses }} ring-1 ring-black ring-opacity-5 focus:outline-none">
        {{ $content }}
    </div>
</div>
