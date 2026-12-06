@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 text-center mt-5">
            @if(Auth::user())
                <h2 class="display-5">Здравствуйте, {{ Auth::user()->name }}</h2>
                <p class="lead">Вы вошли в систему как {{ Auth::user()->is_admin ? 'Администратор' : 'Пользователь' }}</p>
                <a href="{{ url('accounts') }}" class="btn btn-primary btn-lg mt-3">Перейти к счетам</a>
            @else
                <h2 class="display-5">Добро пожаловать в банк</h2>
                <p class="lead">Пожалуйста, авторизуйтесь в меню сверху, чтобы просматривать счета.</p>
            @endif
        </div>
    </div>
@endsection