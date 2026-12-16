@props(['steps', 'row' => false])

{{-- Numbered steps joined by a line. With "row" they stand side by side on wide screens. --}}
<ol {{ $attributes->class(['grid', 'lg:grid-cols-4 lg:gap-8' => $row]) }}>
    @foreach ($steps as [$step, $detail])
        <li @class(['relative flex gap-6 pb-10 last:pb-0', 'lg:block lg:pb-0' => $row])>
            @unless ($loop->last)
                <span @class(['absolute start-[31px] top-16 bottom-0 w-0.5 bg-leaf', 'lg:start-16 lg:-end-8 lg:top-[31px] lg:bottom-auto lg:h-0.5 lg:w-auto' => $row]) aria-hidden="true"></span>
            @endunless
            <span class="numeral grid size-16 shrink-0 place-items-center rounded-full border-2 border-leaf font-display text-[28px] font-extrabold tabular-nums" aria-hidden="true">{{ $loop->iteration }}</span>
            <div @class(['pt-1', 'lg:pt-6 lg:pe-4' => $row])>
                <h3 class="title-3">{{ $step }}</h3>
                <p class="mt-1">{{ $detail }}</p>
            </div>
        </li>
    @endforeach
</ol>
