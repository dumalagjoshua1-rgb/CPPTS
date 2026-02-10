@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-cppts-accent focus:ring-cppts-accent rounded-md shadow-sm']) }}>
