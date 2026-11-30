<div {{ $attributes->merge(['class' => 'flex items-center gap-1 text-sm']) }}>
    @foreach (config('app.supported_locales') as $code => $label)
        <a href="{{ route('locale.switch', $code) }}"
           class="px-2 py-1 rounded {{ app()->getLocale() === $code ? 'bg-brand-600 text-white' : 'text-gray-600 hover:bg-gray-200' }}">{{ $label }}</a>
    @endforeach
</div>
