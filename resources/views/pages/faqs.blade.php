{{-- FAQs, laid out like goaussietours.com/frequently-asked-questions: intro, numbered questions in an accordion.
     Questions: Admin > FAQs ("Shows on" = General). --}}
@extends('layouts.inner', ['adventureOn' => true, 'extrasOn' => true, 'testimonialsOn' => false])

@section('main')
    <h1 class="text-3xl font-extrabold text-brand-blue sm:text-4xl">Frequently Asked Questions (FAQs)</h1>
    <div class="au-prose mt-5">
        <p>We&rsquo;re here to make your Australian journey smooth, inspiring, and truly unforgettable.</p>
    </div>
    @if($faqs->isEmpty())
        <p class="mt-8 text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
    @else
        @foreach($faqs->groupBy(fn ($f) => (string) $f->topic) as $topic => $group)
            @if($topic !== '')<h2 class="mt-10 text-2xl font-bold text-brand-navy">{{ $topic }}</h2>@endif
            <div class="{{ $topic !== '' ? 'mt-4' : 'mt-8' }} divide-y divide-gray-200 border-y border-gray-200">
                @foreach($group as $faq)
                    <details class="group" @if($loop->parent->first && $loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-[0.95rem] font-semibold text-ink">
                            <span>{{ $faqs->search(fn ($f) => $f->id === $faq->id) + 1 }}. {{ $faq->question }}</span>
                            <x-icon name="chevron-down" class="size-5 shrink-0 text-brand-blue transition-transform group-open:rotate-180"/>
                        </summary>
                        <div class="au-prose pb-5 text-[0.95rem] text-ink-soft">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                    </details>
                @endforeach
            </div>
        @endforeach
    @endif
@endsection
