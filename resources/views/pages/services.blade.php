@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Podiumcroft runs estate, collection, and commercial surplus auctions across Dallas–Fort Worth with catalog marketing and settlement reporting.</p>
        <div class="grid-3">
            @foreach([
                ['consignment-intake','Consignment Intake','https://images.unsplash.com/photo-1578321272176-b7bbc0679853?auto=format&fit=crop&w=1600&q=80'],
                ['lot-cataloging','Lot Cataloging','https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=1600&q=80'],
                ['estate-auction','Estate Auction','https://images.unsplash.com/photo-1563213126-a4273aed2016?auto=format&fit=crop&w=1600&q=80'],
                ['collection-auction','Collection Auction','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-surplus','Commercial Surplus','https://images.unsplash.com/photo-1604871000636-074fa5117948?auto=format&fit=crop&w=1600&q=80'],
                ['settlement-payout','Settlement & Payout','https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=1600&q=80'],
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
