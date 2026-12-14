{{-- Contact Us, laid out like goaussietours.com/contact-us: survey hero, contact information boxes left, the enquiry form
     in an orange frame right, Google Maps link, testimonials. Contact details: Admin > Site settings. --}}
@extends('layouts.inner', ['adventureOn' => true, 'extrasOn' => true, 'heroTitle' => 'Contact Us', 'heroAccent' => '',
    'heroText' => 'Have questions or need help planning your trip? Our team is here to assist you every step of the way.',
    'heroImage' => \App\Models\Media::byStem('au-head-contact')?->path])

@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $site['phone_display'] ?: ($site['phone'] ?? '');
    $address = $site['address'] ?? '';
    $boxes = array_filter([
        ($site['email'] ?? '') ? ['mail', 'Customer Support Email:', $site['email'], 'mailto:'.$site['email']] : null,
        $tel ? ['phone', 'Phone:', $phoneShown, 'tel:'.$tel] : null,
        $address ? ['pin', 'Head Office:', $address, 'https://www.google.com/maps/search/?api=1&query='.urlencode($address)] : null,
    ]);
@endphp

@section('main')
    <h1 class="sr-only">{{ $page->title }}</h1>
    <div class="grid items-start gap-12 lg:grid-cols-2">
        <div>
            <h2 class="text-3xl font-extrabold text-brand-navy">We’re Here to Help You Explore Australia</h2>
            <p class="mt-3 text-ink-soft">Have questions about one of our packages or need assistance with bookings? Our team of travel experts is here to help you every step of the way.</p>
            <h3 class="mt-6 text-xl font-bold text-brand-navy">Get in Touch with Us</h3>
            @if(trim(strip_tags($content)) !== '')<div class="au-prose mt-4">{!! $content !!}</div>@endif
            <ul class="mt-6 space-y-4">
                @foreach($boxes as [$ic, $label, $value, $href])
                    <li>
                        <a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="flex items-center gap-5 rounded-lg border border-brand-red/20 bg-white px-6 py-4 shadow-[0_2px_10px_rgb(203_76_70/0.25)] hover:border-brand-red/50">
                            <x-icon :name="$ic" class="size-6 shrink-0 text-brand-red"/>
                            <span><span class="block font-semibold text-ink">{{ $label }}</span><span class="block text-[1.05rem] font-semibold text-ink-soft">{{ $value }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6 border border-gray-200 p-5 text-sm">
                <h3 class="font-bold text-brand-navy">Operating Hours</h3>
                <dl class="mt-3 space-y-1.5">
                    <div><dt class="font-bold">Monday – Friday:</dt><dd>9:00 AM – 7:00 PM (EST) / 6:00 AM – 4:00 PM (PST)</dd></div>
                    <div><dt class="font-bold">Saturday:</dt><dd>10:00 AM – 4:00 PM (EST) / 7:00 AM – 1:00 PM (PST)</dd></div>
                    <div><dt class="font-bold">Sunday:</dt><dd>Closed (Available via email)</dd></div>
                </dl>
            </div>
        </div>
        <div class="border-[14px] border-brand-blue bg-white p-5 sm:p-7">
            <h2 class="text-center text-2xl font-bold uppercase text-brand-navy">Send us a message</h2>
            <p class="mb-5 mt-1 text-center text-sm text-ink-soft">Fill out the quick form below and one of our Travel Experts will respond within 24 hours.</p>
            <x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit"/>
        </div>
    </div>
    @if($address)
        <div class="mt-16 text-center">
            <h2 class="text-2xl font-extrabold">Find Us on Google Maps</h2>
            <a class="btn btn-outline-blue mt-4" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}"><x-icon name="pin" class="size-4"/> Open our office in Google Maps</a>
        </div>
    @endif
@endsection
