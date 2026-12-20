
@extends('layout')

@section('title', 'Пальне')

@section('content')
<section class="page-heading">
    <div class="container">
        <h1>Наше пальне</h1>
        <p>Оберіть пальне відповідно до потреб вашого автомобіля.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards">
            <div class="card fuel-card">
                <div class="card-icon">⛽</div>
                <h3>Бензин А-95</h3>
                <p>Для більшості сучасних бензинових двигунів.</p>
                <div class="price">56,99 <small>грн / л</small></div>
            </div>
            <div class="card fuel-card">
                <div class="card-icon">⚡</div>
                <h3>А-95 Premium</h3>
                <p>Преміальний бензин для вимогливих двигунів.</p>
                <div class="price">60,99 <small>грн / л</small></div>
            </div>
            <div class="card fuel-card">
                <div class="card-icon">🚛</div>
                <h3>Дизель</h3>
                <p>Пальне для дизельних легкових і вантажних автомобілів.</p>
                <div class="price">55,49 <small>грн / л</small></div>
            </div>
        </div>
        <p class="note">* Ціни наведені як демонстраційні дані навчального проєкту.</p>
    </div>
</section>
@endsection
