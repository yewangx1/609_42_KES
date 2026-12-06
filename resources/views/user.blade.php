@extends('layout')

@section('content')
    <h2>Клиент: {{$user ? $user->name : 'Не найден'}}</h2>
    
    @if($user)
        <h4 class="mt-4">Счета клиента:</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID счета</th>
                    <th>Валюта</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($user->accounts as $account)
                    <tr>
                        <td><a href="/account/{{$account->id}}">{{$account->id}}</a></td>
                        <td>{{$account->currency}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ url('users') }}" class="btn btn-secondary mt-3">Назад к списку</a>
    @endif
@endsection