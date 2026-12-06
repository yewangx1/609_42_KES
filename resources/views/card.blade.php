@extends('layout')

@section('content')
    <h2>Карта № {{$card ? $card->card_number : 'Не найдена'}}</h2>
    
    @if($card)
        <h4 class="mt-4">Тип карты: <span class="badge bg-primary">{{$card->card_type}}</span></h4>
        
        <h4 class="mt-4">Привязанные счета:</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID счета</th>
                    <th>Валюта</th>
                    <th>Владелец</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($card->accounts as $account)
                    <tr>
                        <td><a href="/account/{{$account->id}}">{{$account->id}}</a></td>
                        <td>{{$account->currency}}</td>
                        <td>{{$account->user ? $account->user->name : 'Не указан'}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection