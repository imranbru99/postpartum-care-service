@extends('layouts.app')

@section('title', 'Afterglow Postpartum Care')
@section('meta_description', 'Day visits, overnight recovery support, and meal logistics for Twin Cities families — rest blocks and invoices on one calm system.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Afterglow<br>Postpartum Care</h1>
        <p>Day visits, overnight recovery support, and meal logistics for Twin Cities families — rest blocks and invoices on one calm system.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book postpartum support</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View care packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Afterglow provides daytime postpartum visits, overnight recovery support, meal prep logistics, light newborn care assistance, sibling help, and recovery planning consults across the Twin Cities Metro.</p>
        <div class="grid-3">
            @foreach([
                ['daytime-postpartum-visit','Daytime Visits','Rest and household pacing at home.','https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-recovery-support','Overnight Support','Shifts with clear morning handoffs.','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
                ['meal-prep-logistics','Meal Logistics','Batch meals that survive newborn weeks.','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities families choose Afterglow</h2>
        <p class="lede">Caregivers who protect sleep and meals — not drop-in chaos that leaves you more tired.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Rest-first scheduling</h3>
                <p>Visits align to feeding windows so support creates sleep, not interruptions.</p>
            </div>
            <div class="panel">
                <h3>Overnight clarity</h3>
                <p>Shift notes hand off cleanly so mornings start with context.</p>
            </div>
            <div class="panel">
                <h3>ERP-run packages</h3>
                <p>Hours, meal kits, and invoices stay visible for families and Afterglow staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Afterglow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Active families</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Overnight shifts</div>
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
