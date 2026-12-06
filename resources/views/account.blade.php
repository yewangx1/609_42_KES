@extends('layout')

@section('content')
    <h2>Счет № {{$account ? $account->id : ''}} ({{$account ? $account->currency : ''}})</h2>
    
    @if($account)
        <h4 class="mt-4">Владелец: {{$account->user ? $account->user->name : 'Не указан'}}</h4>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <h5>Приходные операции:</h5>
                <table class="table table-bordered table-sm">
                    <thead class="table-success">
                        <tr><th>ID</th><th>Сумма</th><th>Дата</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($account->incomes as $income)
                            <tr>
                                <td>{{$income->id}}</td>
                                <td class="text-success">+{{$income->amount}}</td>
                                <td>{{$income->operation_datetime}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Расходные операции:</h5>
                <table class="table table-bordered table-sm">
                    <thead class="table-danger">
                        <tr><th>ID</th><th>Сумма</th><th>Дата</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($account->expenses as $expense)
                            <tr>
                                <td>{{$expense->id}}</td>
                                <td class="text-danger">-{{$expense->amount}}</td>
                                <td>{{$expense->operation_datetime}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <h5 class="mt-4">Привязанные карты:</h5>
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr><th>ID карты</th><th>Номер</th><th>Тип</th></tr>
            </thead>
            <tbody>
                @foreach ($account->cards as $card)
                    <tr>
                        <td><a href="/card/{{$card->id}}">{{$card->id}}</a></td>
                        <td>{{$card->card_number}}</td>
                        <td>{{$card->card_type}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <a href="{{ url('accounts') }}" class="btn btn-secondary mt-3">Назад к счетам</a>
    @endif
@endsection