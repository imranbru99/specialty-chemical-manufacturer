@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Verdantchem produces custom specialty blends, toll processing, pilot batches, drum packaging, SDS support packs, and scheduled release windows for Gulf Coast industrial buyers.</p>
        <div class="grid-3">
            @foreach([
                ['custom-specialty-blends','Custom Specialty Blends','https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80'],
                ['toll-processing','Toll Processing','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['pilot-batches','Pilot Batches','https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1600&q=80'],
                ['drum-packaging','Drum & Tote Packaging','https://images.unsplash.com/photo-1581093588401-fbb62a02f120?auto=format&fit=crop&w=1600&q=80'],
                ['sds-support-packs','SDS Support Packs','https://images.unsplash.com/photo-1581093458791-9d42e3c7e498?auto=format&fit=crop&w=1600&q=80'],
                ['scheduled-release','Scheduled Release Windows','https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80'],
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
