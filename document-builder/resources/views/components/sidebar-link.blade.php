@props(['href', 'active' => false])

<a href="{{ $href }}"
   {{ $attributes->merge([
       'class' => 'group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-150 ' .
           ($active
               ? 'bg-indigo-600 text-white'
               : 'text-gray-300 hover:bg-gray-800 hover:text-white')
   ]) }}
>
    @isset($icon)
        <span class="{{ $active ? 'text-white' : 'text-gray-400 group-hover:text-white' }}">
            {{ $icon }}
        </span>
    @endisset
    {{ $slot }}
</a>
