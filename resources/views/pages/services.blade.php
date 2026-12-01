@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stemridge offers STEM Lab Tour, STEM Track Enrollment, Maker & Robotics Block, Industry Mentor Conference, After-School STEM Clubs, and Summer Aerospace Lab across Huntsville, Madison, Decatur, Athens & North Alabama.</p>
        <div class="grid-3">
            @foreach([
                ['stem-lab-tour','STEM Lab Tour','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['stem-track-enrollment','STEM Track Enrollment','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['maker-robotics-block','Maker & Robotics Block','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['industry-mentor-conference','Industry Mentor Conference','https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-stem-clubs','After-School STEM Clubs','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['summer-aerospace-lab','Summer Aerospace Lab','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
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
