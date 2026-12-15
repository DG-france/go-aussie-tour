{{-- Testimonials, as on goaussietours.com/testimonials: night-skyline header with the survey, the shared "What Our
     Explorers Say" slider (the general reviews), the Embark band, payments, partners and the closing call to action.
     Reviews: Admin > Testimonials. --}}
@extends('layouts.inner', ['reviewsFirst' => true, 'adventureOn' => true, 'extrasOn' => true, 'journalOn' => false, 'heroH1' => true, 'heroTitle' => 'Testimonials', 'heroAccent' => '',
    'heroText' => 'See What Travelers From Around The World Are Saying About Their Australian Adventures With Us.',
    'heroImage' => \App\Models\Media::byStem('au-head-testimonials')?->path])
