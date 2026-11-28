@extends('layouts.app')

@section('title', 'Swirlfinch Cupcakes')
@section('meta_description', 'Pike Place swirl counters, custom dozen boxes, and event towers for Seattle celebrations — flavors, frosting colors, and pickup slots tracked from mix to handoff.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Swirlfinch<br>Cupcakes</h1>
        <p>Pike Place swirl counters, custom dozen boxes, and event towers for Seattle celebrations — flavors, frosting colors, and pickup slots tracked from mix to handoff.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a dozen</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See cupcake menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Swirlfinch bakes daily counters, custom dozens, mini flight boxes, event towers, corporate gift sets, and Eastside pickup windows.</p>
        <div class="grid-3">
            @foreach([
                ['daily-counter','Daily Counter','Morning board flavors at Pike Place.','https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=1600&q=80'],
                ['custom-dozen','Custom Dozens','Colors and fillings with pickup windows.','https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=1600&q=80'],
                ['event-tower','Event Towers','Stacked towers with setup notes.','https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle chooses Swirlfinch</h2>
        <p class="lede">A Pike Place cupcake shop that treats flavor calendars and event towers as operations — not last-minute frosting panic.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Daily flavor honesty</h3>
                <p>Counter boards match what is actually baked that morning.</p>
            </div>
            <div class="panel">
                <h3>Dozen boxes that arrive right</h3>
                <p>Custom colors and fillings get confirmed windows, not vague someday.</p>
            </div>
            <div class="panel">
                <h3>ERP-run towers</h3>
                <p>Event towers, inventory, and invoices stay synced for bakers and counter staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Swirlfinch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Open dozens</div>
                    <div class="metric"><strong>$52k</strong> Pipeline</div>
                    <div class="metric"><strong>60</strong> Box trays</div>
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
