@extends('layouts.app')

@section('title', 'Velura Wax Studio')
@section('meta_description', 'Precision face and body waxing on South Congress — clean rooms, aftercare that actually sticks, and every appointment tracked from booking to follow-up.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Velura<br>Wax Studio</h1>
        <p>Precision face and body waxing on South Congress — clean rooms, aftercare that actually sticks, and every appointment tracked from booking to follow-up.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a wax appointment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View waxing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Velura offers Brazilian and bikini waxing, brow sculpting, facial waxing, full-leg and arm packages, underarm maintenance, and first-timer consults across greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['brazilian-wax','Brazilian Wax','Hard or soft wax matched to your skin.','https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=1600&q=80'],
                ['brow-sculpt','Brow Sculpt','Shape maps that stay consistent visit to visit.','https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1600&q=80'],
                ['facial-wax','Facial Wax','Lip, chin, and cheek with calming prep.','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin books Velura</h2>
        <p class="lede">Wax specialists who treat skin prep and aftercare as part of the service — not a pamphlet after you leave.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Skin-first prep</h3>
                <p>Exfoliation notes and product checks before wax so irritation is not a surprise.</p>
            </div>
            <div class="panel">
                <h3>Brow + body craft</h3>
                <p>Hard and soft wax matched to the area — brows get a different protocol than legs.</p>
            </div>
            <div class="panel">
                <h3>ERP-run chairs</h3>
                <p>Bookings, inventory, and memberships live on one client record for the front desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Velura ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Open bookings</div>
                    <div class="metric"><strong>$48k</strong> Month pipeline</div>
                    <div class="metric"><strong>92</strong> Wax kits</div>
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
