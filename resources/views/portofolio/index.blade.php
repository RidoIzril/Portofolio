@extends('layouts.app')

@section('content')

@include('partials.hero')

@include('partials.about')

@include('partials.education')

<div class="tech-marquee" aria-label="Tech stack">
    <div class="tech-marquee-track">
        @foreach (array_merge(range(1,2)) as $loopIdx)
            @foreach (['Laravel','PHP','Tailwind CSS','JavaScript','MySQL','Git','REST API','Java','Bootstrap','UI / UX'] as $tech)
                <span class="tech-chip">{{ $tech }}</span><span class="tech-star">✦</span>
            @endforeach
        @endforeach
    </div>
</div>

@include('partials.skills')

@include('partials.project')

@include('partials.contact')

@endsection