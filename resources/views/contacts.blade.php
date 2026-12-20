
@extends('layout')

@section('title', 'Контакти')

@section('content')
<section class="page-heading">
    <div class="container">
        <h1>Контакти</h1>
        <p>Маєте запитання? Зв'яжіться з нами.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="card">
            <h2>Наші контакти</h2>
            <p><strong>Адреса:</strong> м. Івано-Франківськ, Тисменицька 248</p>
            <p><strong>Телефон:</strong> +380 99 372 88 45</p>
            <p><strong>Email:</strong> titovskyi_iurii_22@vpu21.if.ua</p>
            <p class="note">Контактні дані наведені для демонстрації.</p>
        </div>

        <div class="card">
            <h2>Напишіть нам</h2>

            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('contacts.send') }}" method="POST">
                @csrf

                <label for="name">Ваше ім'я</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}" required>
                @error('name') <p class="error">{{ $message }}</p> @enderror

                <label for="email">Електронна пошта</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" required>
                @error('email') <p class="error">{{ $message }}</p> @enderror

                <label for="message">Повідомлення</label>
                <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                @error('message') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Надіслати</button>
            </form>
        </div>
    </div>
</section>
@endsection
