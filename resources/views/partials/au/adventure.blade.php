{{-- "Embark on Your Next Adventure" band. The counters are real database counts (the source's fixed figures are not copied). --}}
@php
    $counts = array_filter([
        [\App\Models\Package::published()->where('is_sample', false)->count(), 'Tour packages'],
        [\App\Models\Destination::where('is_active', true)->count(), 'Destinations'],
        [\App\Models\TeamMember::active()->count(), 'Travel consultants'],
        [7, 'Days support'],
    ], fn ($c) => $c[0] > 0);
@endphp
<section class="relative isolate overflow-hidden bg-brand-navy py-20 text-center text-white" aria-labelledby="adventure">
    @if($bg = \App\Models\Media::byStem('au-band-adventure'))<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/60" aria-hidden="true"></div>
    <div class="container-x max-w-4xl">
        <h2 id="adventure" class="text-3xl font-bold sm:text-4xl">Embark on Your Next Adventure<br>Book Your Dream Tour Today!</h2>
        <dl class="mx-auto mt-10 grid max-w-2xl grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach($counts as [$n, $label])
                <div class="flex flex-col-reverse rounded-xl border-2 border-white/70 px-3 py-5">
                    <dt class="mt-2 text-xs font-bold uppercase">{{ $label }}</dt>
                    <dd class="font-display text-3xl font-bold" data-count-to="{{ $n }}">{{ $n }}</dd>
                </div>
            @endforeach
        </dl>
        <button type="button" class="btn btn-primary mt-8" @click="$store.modal.show()">Get Quote Now!</button>
    </div>
</section>
