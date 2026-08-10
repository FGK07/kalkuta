<!-- The only way to do great work is to love what you do. - Steve Jobs -->
<a href="{{ $route }}" @class([
    'underline decoration-2 underline-offset-8 font-semibold font-jakarta text-lg text-primary' => $active,
    'text-gray-600 text-lg font-semibold font-jakarta hover:text-primary hover:underline decoration-2 underline-offset-8 transition-colors duration-200' => !$active,
])>
    {{ $slot }}
</a>
