@if (session('status'))
    <div class="mb-4 rounded-md bg-brand-50 p-4 text-sm text-brand-800 print:hidden">{{ session('status') }}</div>
@endif
@if ($errors->any() && ! $errors->has('name') && ! $errors->has('opening_balance'))
    <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 print:hidden">{{ $errors->first() }}</div>
@endif
