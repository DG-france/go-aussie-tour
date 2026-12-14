{{-- Every published tour of one type. --}}
@php $list = \App\Models\Package::published()->whereHas('tourType', fn ($q) => $q->where('slug', $s['tour_type']))->with(['tourType', 'images'])->get(); @endphp
<section data-reveal="up" class="bg-white py-16" aria-label="Tour packages">
    <div class="container-x">
        <h2 class="sr-only">Tour packages</h2>
        <div class="mx-auto grid max-w-6xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($list as $p)<x-au-trip-card :package="$p"/>@endforeach
        </div>
    </div>
</section>
