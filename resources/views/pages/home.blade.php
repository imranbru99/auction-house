@extends('layouts.app')

@section('title', 'Podiumcroft Auction')
@section('meta_description', 'North Texas catalog auctions with lot photos, bidder registration, and ERP-tracked settlements — so consignors know when the hammer becomes a payout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Podiumcroft<br>Auction</h1>
        <p>North Texas catalog auctions with lot photos, bidder registration, and ERP-tracked settlements — so consignors know when the hammer becomes a payout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Consign a collection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View auction services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Podiumcroft runs estate, collection, and commercial surplus auctions across Dallas–Fort Worth with catalog marketing and settlement reporting.</p>
        <div class="grid-3">
            @foreach([
                ['estate-auction','Estate Auction','Catalog preview with hybrid bidding.','https://images.unsplash.com/photo-1578321272176-b7bbc0679853?auto=format&fit=crop&w=1600&q=80'],
                ['lot-cataloging','Lot Cataloging','Photos and condition notes that sell.','https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=1600&q=80'],
                ['settlement-payout','Settlement & Payout','Buyer invoices and seller proceeds tracked.','https://images.unsplash.com/photo-1563213126-a4273aed2016?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why North Texas consigns with Podiumcroft</h2>
        <p class="lede">Auction ops who treat catalog quality, bidder access, and settlement speed as the product.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Catalog-grade lot photos</h3>
                <p>Each lot gets clean images and condition notes before marketing.</p>
            </div>
            <div class="panel">
                <h3>Hybrid bidder access</h3>
                <p>Floor and online registration tracked against the same sale calendar.</p>
            </div>
            <div class="panel">
                <h3>Settlement on the job</h3>
                <p>Buyer premiums, seller proceeds, and unsold lots live in one ERP record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Podiumcroft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>7</strong> Upcoming sales</div>
                    <div class="metric"><strong>$210k</strong> Consignment pipeline</div>
                    <div class="metric"><strong>1.4k</strong> Lots cataloged</div>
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
