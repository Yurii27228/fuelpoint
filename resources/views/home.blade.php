
@extends('layout')

@section('title', 'Головна')

@section('content')
<section class="hero">
    <div class="container hero-content">
        <p class="eyebrow">FUELPOINT — ЗАВЖДИ НА ШЛЯХУ</p>
        <h1>Якісне пальне.<br><span>Впевненість у дорозі.</span></h1>
        <p>Сучасна автозаправна станція для комфортних і безпечних подорожей.</p>
        <a href="{{ route('fuel') }}" class="btn">Переглянути пальне</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Чому обирають FuelPoint?</h2>
        <div class="cards">
            <div class="card">
                <div class="card-icon">⛽</div>
                <h3>Якісне пальне</h3>
                <p>Асортимент пального для різних типів автомобілів.</p>
            </div>
            <div class="card">
                <div class="card-icon">☕</div>
                <h3>Комфорт</h3>
                <p>Зручна зона відпочинку та магазин для водіїв.</p>
            </div>
            <div class="card">
                <div class="card-icon">🚗</div>
                <h3>Додаткові послуги</h3>
                <p>Корисні послуги, що роблять кожну зупинку зручнішою.</p>
            </div>
        </div>
    </div>
</section>

<section class="promo">
    <div class="container">
        <h2>Плануєте поїздку?</h2>
        <p>Завітайте до FuelPoint перед наступною дорогою.</p>
        <a href="{{ route('contacts') }}" class="btn btn-light">Зв'язатися з нами</a>
    </div>
</section>
@endsection
