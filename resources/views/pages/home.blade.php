@extends('layouts.app')

@section('title', 'Verdantchem Specialty')
@section('meta_description', 'Houston specialty chemical maker for custom blends and toll batches — raw lots, reactor notes, and COA refs live on one ERP job from quote to drum release.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Verdantchem<br>Specialty</h1>
        <p>Houston specialty chemical maker for custom blends and toll batches — raw lots, reactor notes, and COA refs live on one ERP job from quote to drum release.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a blend consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse chemical services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Verdantchem produces custom specialty blends, toll processing, pilot batches, drum packaging, SDS support packs, and scheduled release windows for Gulf Coast industrial buyers.</p>
        <div class="grid-3">
            @foreach([
                ['custom-specialty-blends','Custom Specialty Blends','BOMs and COAs on one job card.','https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80'],
                ['toll-processing','Toll Processing','Customer formulas with plant discipline.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['pilot-batches','Pilot Batches','Scale notes before full production.','https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Gulf Coast buyers call Verdantchem</h2>
        <p class="lede">Formulators who treat SDS, lot genealogy, and release windows as one documented system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-first batches</h3>
                <p>Raw and finished lots link on the job before drums leave.</p>
            </div>
            <div class="panel">
                <h3>COA-ready files</h3>
                <p>Assay and release notes stay attached to the order.</p>
            </div>
            <div class="panel">
                <h3>Toll flexibility</h3>
                <p>Customer-owned formulas run with the same inventory discipline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Verdantchem ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Active batches</div>
                    <div class="metric"><strong>$480k</strong> Chem pipeline</div>
                    <div class="metric"><strong>65</strong> Raw SKUs</div>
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
