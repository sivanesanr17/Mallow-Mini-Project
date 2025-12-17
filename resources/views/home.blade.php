@extends('layouts.app')

@section('title', 'Home | BusTraveller')

@section('content')

<!-- ================= HEADER / HERO ================= -->
<header id="home">
    <div class="header__container">
        <div class="header__content">
            <p>BUS YOUR TRAVEL JOURNEY</p>
            <h1>Where Every Bus Ride Feels Magical!</h1>

            <div class="header__btns">
                <a href="{{ route('buses.index') }}">
                    <button class="btn">Book A Trip Now</button>
                </a>
                <a href="#">
                    <span><i class="ri-play-circle-fill"></i></span>
                </a>
            </div>
        </div>

        <div class="header__image">
            <img src="{{ asset('img/bus.png') }}" alt="Bus">
        </div>
    </div>
</header>
<!-- ================= END HEADER ================= -->


<!-- ================= DESTINATIONS ================= -->
<section class="section__container destination__container" id="about">
    <h2 class="section__header">Popular Destinations</h2>
    <p class="section__description">
        Discover the Most Loved Destinations Around the Globe
    </p>

    <div class="destination__grid">
        {{-- Destination Card --}}
        <div class="destination__card">
            <img src="{{ asset('img/card.jpg') }}" alt="destination">
            <div class="destination__card__details">
                <div>
                    <h4>Sacred Calm at Badrinath Temple</h4>
                    <p>Badrinath, Uttarakhand</p>
                </div>
                <div class="destination__ratings">
                    <span><i class="ri-star-fill"></i></span> 4.7
                </div>
            </div>
        </div>

        <div class="destination__card">
            <img src="{{ asset('img/card2.jpg') }}" alt="destination">
            <div class="destination__card__details">
                <div>
                    <h4>Divine Majesty at Jagannath Temple</h4>
                    <p>Puri, Odisha</p>
                </div>
                <div class="destination__ratings">
                    <span><i class="ri-star-fill"></i></span> 4.8
                </div>
            </div>
        </div>

        <div class="destination__card">
            <img src="{{ asset('img/card3.webp') }}" alt="destination">
            <div class="destination__card__details">
                <div>
                    <h4>Spiritual Serenity at Neem Karoli Temple</h4>
                    <p>Dehradun, India</p>
                </div>
                <div class="destination__ratings">
                    <span><i class="ri-star-fill"></i></span> 4.5
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================= END DESTINATIONS ================= -->

@endsection
