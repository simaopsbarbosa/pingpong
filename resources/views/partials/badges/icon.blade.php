{{-- Badge Icon Component - Pass $badge and optional $size --}}
@php
    $size = $size ?? 'md';
    $sizeClasses = [
        'sm' => 'w-5 h-5',
        'md' => 'w-10 h-10',
        'lg' => 'w-20 h-20',
    ];
    $iconSizeClasses = [
        'sm' => 'w-3 h-3',
        'md' => 'w-5 h-5',
        'lg' => 'w-10 h-10',
    ];
@endphp

@if($badge->name === 'First Question')
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-accent/20 border-2 border-surface flex items-center justify-center hover:bg-accent/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-accent" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
        </svg>
    </div>
@elseif($badge->name === 'First Answer')
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-green-500/20 border-2 border-surface flex items-center justify-center hover:bg-green-500/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-green-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"/>
        </svg>
    </div>
@elseif($badge->name === 'Good Question')
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-blue-500/20 border-2 border-surface flex items-center justify-center hover:bg-blue-500/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-blue-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
        </svg>
    </div>
@elseif($badge->name === 'Helpful Answer')
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-purple-500/20 border-2 border-surface flex items-center justify-center hover:bg-purple-500/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-purple-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
    </div>
@elseif($badge->name === 'Commentator')
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-yellow-500/20 border-2 border-surface flex items-center justify-center hover:bg-yellow-500/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"/>
        </svg>
    </div>
@else
    <div class="{{ $sizeClasses[$size] }} rounded-full bg-accent/20 border-2 border-surface flex items-center justify-center hover:bg-accent/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
        <svg class="{{ $iconSizeClasses[$size] }} text-accent" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
    </div>
@endif
