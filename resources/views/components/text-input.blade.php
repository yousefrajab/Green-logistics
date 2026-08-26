@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-cream-300 focus:border-terracotta-500 focus:ring-terracotta-500 rounded-md shadow-sm']) }}>
