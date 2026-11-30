<div class="flex gap-2 text-sm print:hidden">
    @foreach ([['reports.summary', __('Summary')], ['reports.monthly', __('Monthly')], ['reports.categories', __('By Category')], ['reports.ledger', __('Ledger / Statement')]] as [$route, $label])
        <a href="{{ route($route) }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs($route) ? 'bg-brand-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">{{ $label }}</a>
    @endforeach
</div>
