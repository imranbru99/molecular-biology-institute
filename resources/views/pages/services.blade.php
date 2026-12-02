@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Molbiowell offers Molecular Biology Skills Diagnostic, Quantitative Biology Coaching, Research Literacy Block, Cedar St Lab, Molecular Biology Cohort, and Program Director Progress Review across New Haven, East Rock, Westville, Wooster Square & Greater New Haven.</p>
        <div class="grid-3">
            @foreach([
                ['molecular-biology-skills-diagnostic','Molecular Biology Skills Diagnostic','https://images.unsplash.com/photo-1532187866686-4aed9c4700b5?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-biology-coaching','Quantitative Biology Coaching','https://images.unsplash.com/photo-1576086218324-48aa69402f6a?auto=format&fit=crop&w=1600&q=80'],
                ['research-literacy-block','Research Literacy Block','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['cedar-st-lab','Cedar St Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['molecular-biology-cohort','Molecular Biology Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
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
