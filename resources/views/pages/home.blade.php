@extends('layouts.app')

@section('title', 'Stemridge STEM High School')
@section('meta_description', 'Stemridge connects stem lab tour, stem track enrollment, maker & robotics block, industry mentor conference, and summer aerospace lab on one ERP — so placement, conferences, and tuition stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stemridge<br>STEM High</h1>
        <p>Stemridge connects stem lab tour, stem track enrollment, maker & robotics block, industry mentor conference, and summer aerospace lab on one ERP — so placement, conferences, and tuition stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book STEM lab tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore stem programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stemridge offers STEM Lab Tour, STEM Track Enrollment, Maker & Robotics Block, Industry Mentor Conference, After-School STEM Clubs, and Summer Aerospace Lab across Huntsville, Madison, Decatur, Athens & North Alabama.</p>
        <div class="grid-3">
            @foreach([
                ['stem-lab-tour','STEM Lab Tour','Clear next steps after the visit.','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['stem-track-enrollment','STEM Track Enrollment','Placement and tuition on one record.','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['maker-robotics-block','Maker & Robotics Block','Maker & Robotics Block notes families can trust.','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Huntsville families choose Stemridge</h2>
        <p class="lede">A stem high school that treats admissions, classroom placement, and parent updates as one enrollment — not scattered email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions families can follow</h3>
                <p>Tour and intake checklists post to the guardian portal before placement decisions.</p>
            </div>
            <div class="panel">
                <h3>Classrooms tied to one pupil record</h3>
                <p>Faculty notes, conferences, and billing references the same enrollment timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run front office</h3>
                <p>Tuition, care add-ons, and supply kits stay synchronized for office and teaching teams.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stemridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> STEM innovators</div>
                    <div class="metric"><strong>$312k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>18</strong> Open seats</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
