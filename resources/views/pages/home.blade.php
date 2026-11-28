@extends('layouts.app')

@section('title', 'Hearthbowl Kitchen')
@section('meta_description', 'Denver fast-casual bowls and trays with prep par levels, catering windows, and line throughput in one stack — not a whiteboard above the rice station.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hearthbowl<br>Kitchen</h1>
        <p>Denver fast-casual bowls and trays with prep par levels, catering windows, and line throughput in one stack — not a whiteboard above the rice station.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a catering tray</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See bowl menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthbowl serves build-your-own bowls, protein plates, kids meals, office catering trays, meal-prep packs, and seasonal specials across central Denver.</p>
        <div class="grid-3">
            @foreach([
                ['build-your-own-bowl','Build-Your-Own Bowl','Bases and proteins with honest pars.','https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80'],
                ['office-catering','Office Catering Trays','Cutoffs and delivery windows.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['meal-prep-packs','Meal-Prep Packs','Preorder packs for the work week.','https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver lines up at Hearthbowl</h2>
        <p class="lede">A Platte Street kitchen that publishes protein counts and catering cutoffs before the lunch rush — so offices are not guessing.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Prep honesty</h3>
                <p>Rice, proteins, and greens sit on par sheets managers can trust.</p>
            </div>
            <div class="panel">
                <h3>Catering cutoffs</h3>
                <p>Office trays have written order windows and delivery slots.</p>
            </div>
            <div class="panel">
                <h3>ERP-run line</h3>
                <p>Inventory, invoices, and catering jobs share one Filament record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hearthbowl ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>320</strong> Bowls today</div>
                    <div class="metric"><strong>$86k</strong> Catering pipeline</div>
                    <div class="metric"><strong>11</strong> Trays out</div>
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
