@props(['messages'])

@if ($messages)
    <ul role="alert" {{ $attributes->merge(['class' => 'mt-1.5 space-y-1 text-xs font-medium text-red-600']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
