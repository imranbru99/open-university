@extends('layouts.app')

@section('title', 'Openreach University')
@section('meta_description', 'Openreach connects open enrollment, modular course packs, credit transfer and RPL reviews, study support, graduation credentials, and alumni learning on one ERP — so module progress, tutor notes, and invoices stop living in separate inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Openreach<br>University</h1>
        <p>Openreach connects open enrollment, modular course packs, credit transfer and RPL reviews, study support, graduation credentials, and alumni learning on one ERP — so module progress, tutor notes, and invoices stop living in separate inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start open enrollment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse open university modules</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Openreach offers open enrollment, self-paced modules, credit transfer and RPL, study support, graduation and credential desks, and alumni learning pathways across Austin, Round Rock, Cedar Park, Georgetown & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['open-enrollment','Open Enrollment','Start modules without arbitrary gates.','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['course-modules','Course Modules','Self-paced units with tutor marks.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['study-support','Study Support','Callbacks and accessibility desks.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Texas learners choose Openreach</h2>
        <p class="lede">An open university that treats enrollment, modules, transfer credit, study support, graduation, and alumni learning as one learner record — not six disconnected portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Open enrollment without arbitrary gates</h3>
                <p>Learners register for starter modules before committing to a full degree map.</p>
            </div>
            <div class="panel">
                <h3>Modules that stack with visible credit</h3>
                <p>RPL and transfer desks publish accepted credit on the ERP transcript learners own.</p>
            </div>
            <div class="panel">
                <h3>Study support wired to real advisers</h3>
                <p>Tutor callbacks, accessibility flags, and wellness referrals share one learner timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Openreach ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34,210</strong> Active learners</div>
                    <div class="metric"><strong>$36.8M</strong> Module pipeline</div>
                    <div class="metric"><strong>2,640</strong> Open enrollments this term</div>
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
