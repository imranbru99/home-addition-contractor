@extends('layouts.app')

@section('title', 'About Timberline Roomworks')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-16">
    <p class="font-display text-5xl font-extrabold text-alpine">Timberline</p>
    <h1 class="mt-3 text-2xl font-semibold text-ink/80">A home addition studio built for Front Range living</h1>
    <div class="mt-10 grid gap-10 md:grid-cols-2">
        <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1400&q=80"
             alt="Modern home with clean exterior lines ready for expansion"
             class="h-80 w-full rounded-2xl object-cover">
        <div class="space-y-4 text-ink/80">
            <p>Timberline Roomworks started in Boulder with a simple rule: never sell square footage without owning the structure, envelope, and finish sequence. Our crews specialize in room additions, second stories, ADUs, sunrooms, and kitchen expansions.</p>
            <p>We coordinate engineering, permitting, and weather-aware builds. The ERP at /admin is the same system that schedules crews, tracks framing inventory, and invoices by milestone.</p>
            <p>Service area: Denver, Boulder, Louisville, Lafayette, Longmont, Superior, and nearby Front Range neighborhoods.</p>
        </div>
    </div>
</section>
@endsection
