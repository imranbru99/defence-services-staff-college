@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dsscwell offers Joint Staff Skills Diagnostic, Operations Research Coaching, Strategic Briefing Block, DSSC Campus Study Lab, Joint Services Cohort, and Directing Staff Progress Review across Wellington, Coonoor, Ooty, Mettupalayam & Nilgiris.</p>
        <div class="grid-3">
            @foreach([
                ['joint-staff-skills-diagnostic','Joint Staff Skills Diagnostic','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['operations-research-coaching','Operations Research Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['strategic-briefing-block','Strategic Briefing Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['dssc-campus-study-lab','DSSC Campus Study Lab','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['joint-services-cohort','Joint Services Cohort','https://images.unsplash.com/photo-1579093763862-4a40a7082247?auto=format&fit=crop&w=1600&q=80'],
                ['directing-staff-progress-review','Directing Staff Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
