@extends('layouts.app')

@section('title', 'Rangeform Physical Therapy')
@section('meta_description', 'Denver multi-clinic physical therapy — orthopedic, sports, and post-op plans with shared outcomes so your care continues at any Rangeform location.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rangeform<br>Physical Therapy</h1>
        <p>Denver multi-clinic physical therapy — orthopedic, sports, and post-op plans with shared outcomes so your care continues at any Rangeform location.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a PT evaluation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rangeform offers orthopedic PT, sports rehabilitation, post-op therapy, vestibular care, workplace injury programs, and multi-clinic plan-of-care continuity across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['orthopedic-pt','Orthopedic PT','Goals that follow every clinic.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['sports-rehabilitation','Sports Rehabilitation','Return-to-play with load notes.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-therapy','Post-Op Therapy','Protocol-based surgical rehab.','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver chooses Rangeform</h2>
        <p class="lede">A clinic chain that treats plan-of-care visits, HEP adherence, and multi-site slots as one board — not sticky notes at three desks.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Plan-of-care that travels</h3>
                <p>Goals and visit counts follow every clinic.</p>
            </div>
            <div class="panel">
                <h3>Sports + post-op clarity</h3>
                <p>Return-to-play and incision precautions documented.</p>
            </div>
            <div class="panel">
                <h3>ERP-run multi-site schedules</h3>
                <p>Appointments, invoices, and equipment share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rangeform ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Visits today</div>
                    <div class="metric"><strong>$162k</strong> Pipeline</div>
                    <div class="metric"><strong>4</strong> Clinics open</div>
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
