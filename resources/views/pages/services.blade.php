@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Staffcollegespan offers Staff College Skills Diagnostic, Staff Planning Math Coaching, Doctrine Literacy Block, Staff College Road Study Lab, Staff Officer Cohort, and Commandant Progress Review across Wellington, Coonoor, Ooty, Mettupalayam & Nilgiris.</p>
        <div class="grid-3">
            @foreach([
                ['staff-college-skills-diagnostic','Staff College Skills Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['staff-planning-math-coaching','Staff Planning Math Coaching','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['doctrine-literacy-block','Doctrine Literacy Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['staff-college-road-study-lab','Staff College Road Study Lab','https://images.unsplash.com/photo-1532012197267-da07d1e70fcc?auto=format&fit=crop&w=1600&q=80'],
                ['staff-officer-cohort','Staff Officer Cohort','https://images.unsplash.com/photo-1503454536598-1a224326e932?auto=format&fit=crop&w=1600&q=80'],
                ['commandant-progress-review','Commandant Progress Review','https://images.unsplash.com/photo-1546417985-13b3d20811d7?auto=format&fit=crop&w=1600&q=80'],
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
