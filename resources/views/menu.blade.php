<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Банк</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Счета</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ url('accounts') }}">Все счета</a></li>
                            <li><a class="dropdown-item" href="{{ url('account/create') }}">Добавить счет</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('users') }}">Клиенты</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('my-card') }}">Карты</a>
                    </li>
                </ul>

                @if(!Auth::user())
                    <form class="d-flex" method="post" action="{{ url('auth') }}">
                        @csrf
                        <input class="form-control me-2" type="text" placeholder="E-mail" name="email" value="{{ old('email') }}"/>
                        <input class="form-control me-2" type="password" placeholder="Пароль" name="password"/>
                        <button class="btn btn-outline-success" type="submit">Войти</button>
                    </form>
                @else
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <span class="nav-link text-white"><i class="fa fa-user"></i> {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger" href="{{ url('logout') }}">Выйти</a>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </nav>
</header>
<div style="margin-top: 80px;"></div>