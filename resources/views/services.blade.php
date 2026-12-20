
@extends('layout')

@section('title', 'Послуги')

@section('content')
<section class="page-heading">
    <div class="container">
        <h1>Наші послуги</h1>
        <p>Більше, ніж просто заправка автомобіля.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards">
            <div class="card">
                <div class="card-icon">⛽</div>
                <h3>Заправка автомобіля</h3>
                <p>Заправка бензином і дизельним пальним.</p>
            </div>
            <div class="card">
                <div class="card-icon">☕</div>
                <h3>Кава та напої</h3>
                <p>Гарячі напої для комфортної подорожі.</p>
            </div>
            <div class="card">
                <div class="card-icon">🛒</div>
                <h3>Магазин</h3>
                <p>Товари першої необхідності та продукція для водіїв.</p>
            </div>
            <div class="card">
                <div class="card-icon">🚿</div>
                <h3>Мийка автомобілів</h3>
                <p>Можливість подбати про чистоту автомобіля.</p>
            </div>
            <div class="card">
                <div class="card-icon">🅿️</div>
                <h3>Паркування</h3>
                <p>Зручне місце для короткочасної зупинки.</p>
            </div>
            <div class="card">
                <div class="card-icon">🚻</div>
                <h3>Зручності</h3>
                <p>Санітарні приміщення для відвідувачів.</p>
            </div>
        </div>
    </div>
</section>
@endsection
