<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md p-6 mb-4']) }}>
    @if($title)
        <h2 class="text-xl font-semibold mb-4">{{ $title }}</h2>
    @endif
    {{ $slot }}
</div>
