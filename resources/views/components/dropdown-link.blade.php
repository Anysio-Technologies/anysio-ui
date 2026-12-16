@props(['active' => false])

<a {{ $attributes->class([
    'block w-full px-4 py-2 text-start text-sm leading-5 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out',
    'text-indigo-600 font-semibold' => $active,
    'text-gray-700' => ! $active,
]) }}>{{ $slot }}</a>
