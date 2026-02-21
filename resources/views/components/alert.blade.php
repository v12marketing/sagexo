@props([
  'type' => null,
  'message' => null,
])

@php($classes = match ($type) {
  'success' => 'border-green-200 bg-green-50 text-green-800',
  'caution' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
  'warning' => 'border-red-200 bg-red-50 text-red-800',
  default => 'border-indigo-200 bg-indigo-50 text-indigo-800',
})

@php($iconColor = match ($type) {
  'success' => 'text-green-500',
  'caution' => 'text-yellow-500',
  'warning' => 'text-red-500',
  default => 'text-indigo-500',
})

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-xl border px-4 py-3 {$classes}"]) }}>
  <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $iconColor }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    @if ($type === 'success')
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    @elseif ($type === 'warning')
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
    @else
      <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
    @endif
  </svg>
  <div class="text-sm">
    {!! $message ?? $slot !!}
  </div>
</div>
