@php
    $photos = [
        ['drooling.jpg', __('Drooling from the mouth'), __('Long, thick strings of saliva hang from the mouth. This is often the first sign.'), __('Our farm photo'), null],
        ['mouth.jpg', __('Sores in the mouth'), __('A raw red sore on the gum and the dental pad, with a dry crust on the nose.'), 'dr. Tsv. Alexandrov (Izvora)', 'https://commons.wikimedia.org/wiki/File:FMD_Ki_4.JPG'],
        ['tongue.jpg', __('Sores on the tongue and gum'), __('Raw sores on the gum and blisters on the tongue, which the vet pulls out to look.'), 'dr. D. Denev', 'https://commons.wikimedia.org/wiki/File:FMD_Rz.JPG'],
        ['hoof.jpg', __('Sore at the top of the hoof'), __('A raw red sore where the skin meets the hoof, with mud on the foot.'), 'dr. Tsv. Alexandrov (Izvora)', 'https://commons.wikimedia.org/wiki/File:FMD_Ki_2.JPG'],
    ];
@endphp

<p class="mt-4 text-sm font-semibold text-gray-800">{{ __('Real photos of FMD in cattle') }}</p>
<div class="mt-2 grid gap-4 sm:grid-cols-2">
    @foreach ($photos as [$file, $title, $text, $author, $source])
        <figure class="rounded-lg border border-gray-200 p-2">
            <img src="{{ asset('images/docs/fmd/'.$file) }}" data-zoom="{{ asset('images/docs/fmd/'.str_replace('.jpg', '-large.jpg', $file)) }}" alt="{{ $title }}" class="h-52 w-full cursor-zoom-in rounded object-cover" loading="lazy">
            <figcaption class="mt-2 px-1">
                <p class="text-sm font-semibold text-gray-900">{{ $title }}</p>
                <p class="text-xs text-gray-600">{{ $text }}</p>
                @if ($source)
                    <p class="mt-1 text-[11px] text-gray-400">{{ $author }}, <a href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener" class="underline">CC BY-SA 3.0</a>, <a href="{{ $source }}" target="_blank" rel="noopener" class="underline">Wikimedia Commons</a> · {{ __('resized') }}</p>
                @else
                    <p class="mt-1 text-[11px] text-gray-400">{{ $author }}</p>
                @endif
            </figcaption>
        </figure>
    @endforeach
</div>
<p class="mt-2 text-xs text-gray-500">{{ __('These are real photos. An animal in the early days can look milder. If you are not sure, call the vet.') }}</p>
