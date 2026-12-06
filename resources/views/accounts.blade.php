@extends('layout')

@section('content')
<h2>Список всех счетов</h2>
<a href="{{ url('account/create') }}" class="btn btn-success mb-3">Добавить новый счет</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Владелец</th>
            <th>Валюта</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($accounts as $account)
            <tr>
                <td><a href="/account/{{$account->id}}">{{$account->id}}</a></td>
                <td>{{$account->user ? $account->user->name : 'Нет владельца'}}</td>
                <td>{{$account->currency}}</td>
                <td>
                    <a href="{{url('account/edit/'.$account->id)}}" class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i></a>
                    <a href="{{url('account/destroy/'.$account->id)}}" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $accounts->links('pagination::bootstrap-5') }}
@endsection