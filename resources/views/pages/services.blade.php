@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hotelspan offers Hospitality Skills Diagnostic, Revenue Management Coaching, Guest Relations Literacy Block, Rhodanie Front Desk Lab, Hotel Operations Cohort, and GM Progress Review across Lausanne, Ouchy, Flon, Pully & Canton of Vaud.</p>
        <div class="grid-3">
            @foreach([
                ['hospitality-skills-diagnostic','Hospitality Skills Diagnostic','https://images.unsplash.com/photo-1566073770549-8f5d86e7bbf0?auto=format&fit=crop&w=1600&q=80'],
                ['revenue-management-coaching','Revenue Management Coaching','https://images.unsplash.com/photo-1571896349842-33c89594cc2e?auto=format&fit=crop&w=1600&q=80'],
                ['guest-relations-literacy-block','Guest Relations Literacy Block','https://images.unsplash.com/photo-1551882547-4c23c59baa0a?auto=format&fit=crop&w=1600&q=80'],
                ['rhodanie-front-desk-lab','Rhodanie Front Desk Lab','https://images.unsplash.com/photo-1520250492591-50dca7a99927?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-operations-cohort','Hotel Operations Cohort','https://images.unsplash.com/photo-1542314831-0684fed0878b?auto=format&fit=crop&w=1600&q=80'],
                ['gm-progress-review','GM Progress Review','https://images.unsplash.com/photo-1582719508461-9050e9eb8b78?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
