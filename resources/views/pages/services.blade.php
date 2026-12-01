@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Openreach offers open enrollment, self-paced modules, credit transfer and RPL, study support, graduation and credential desks, and alumni learning pathways across Austin, Round Rock, Cedar Park, Georgetown & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['open-enrollment','Open Enrollment','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['course-modules','Course Modules','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['credit-transfer-rpl','Credit Transfer & RPL','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['study-support','Study Support','https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80'],
                ['graduation-credentials','Graduation & Credentials','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['alumni-learning','Alumni Learning','https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1600&q=80'],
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
