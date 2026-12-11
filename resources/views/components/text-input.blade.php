@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-md border border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 transition placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 disabled:bg-stone-50 disabled:text-stone-500']) }}>
