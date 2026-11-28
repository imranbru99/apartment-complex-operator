@extends('layouts.app')

@section('title', 'Riverglen Residences')
@section('meta_description', 'Charlotte multifamily ops for leasing, unit turns, and maintenance — work orders, make-ready inventory, and resident invoices tracked so communities feel cared for.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Riverglen<br>Residences</h1>
        <p>Charlotte multifamily ops for leasing, unit turns, and maintenance — work orders, make-ready inventory, and resident invoices tracked so communities feel cared for.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour a community</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See resident services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Riverglen Residences operates multifamily leasing, unit turns, maintenance work orders, amenity programming, resident billing support, and owner reporting across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['leasing-tours','Leasing & Tours','Prospect to keys in hand.','https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1600&q=80'],
                ['unit-make-ready','Unit Make-Ready','Turns with inventory punch lists.','https://images.unsplash.com/photo-1560448204-603b3fc33ddc?auto=format&fit=crop&w=1600&q=80'],
                ['maintenance-work-orders','Maintenance Work Orders','SLA tickets with parts tracking.','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte partners with Riverglen</h2>
        <p class="lede">An operator that treats leasing pipelines, make-ready turns, and maintenance SLAs as one system — not three vendor portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Leasing with visibility</h3>
                <p>Prospects, applications, and move-in checklists share one project card.</p>
            </div>
            <div class="panel">
                <h3>Make-ready cadence</h3>
                <p>Paint, flooring, and punch lists deplete inventory against the unit job.</p>
            </div>
            <div class="panel">
                <h3>24/7 work-order path</h3>
                <p>Urgent tickets escalate with parts and tech notes already attached.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Riverglen ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,240</strong> Units under mgmt</div>
                    <div class="metric"><strong>$410k</strong> Rent pipeline</div>
                    <div class="metric"><strong>37</strong> Open WOs</div>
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
