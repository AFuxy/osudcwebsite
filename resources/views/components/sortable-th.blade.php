@props(['label', 'href', 'active' => false, 'direction' => 'desc'])

<th scope="col" class="px-6 py-3">
    <a href="{{ $href }}" class="inline-flex items-center gap-1 hover:text-gray-900 dark:hover:text-white">
        <span>{{ $label }}</span>
        @if($active)
            <svg class="w-3 h-3 {{ $direction === 'asc' ? 'rotate-180' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 16.5l-6-6h12l-6 6z"/>
            </svg>
        @else
            <svg class="w-3 h-3 opacity-40" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 5l4 4H8l4-4zm0 14l-4-4h8l-4 4z"/>
            </svg>
        @endif
    </a>
</th>
