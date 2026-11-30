<div>
    <label class="block text-gray-600 mb-1">{{ __('Account') }}</label>
    <select name="account_id" class="rounded-md border-gray-300">
        <option value="">{{ __('All accounts') }}</option>
        @foreach ($accounts as $a)
            <option value="{{ $a->id }}" @selected($accountId === $a->id)>{{ __($a->name) }}</option>
        @endforeach
    </select>
</div>
