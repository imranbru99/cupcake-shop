@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Swirlfinch bakes daily counters, custom dozens, mini flight boxes, event towers, corporate gift sets, and Eastside pickup windows.</p>
        <div class="grid-3">
            @foreach([
                ['daily-counter','Daily Counter Cupcakes','https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=1600&q=80'],
                ['custom-dozen','Custom Dozen Box','https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=1600&q=80'],
                ['mini-flight-box','Mini Flight Box','https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=1600&q=80'],
                ['event-tower','Event Cupcake Tower','https://images.unsplash.com/photo-1426869981800-95ebf51cefd7?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-gift-set','Corporate Gift Set','https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=1600&q=80'],
                ['eastside-pickup','Eastside Pickup Window','https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80'],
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
