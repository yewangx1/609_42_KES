@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-6">
        <h2>Редактирование счета № {{$account->id}}</h2>
        <form method="post" action="{{ url('account/update/'.$account->id) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Валюта</label>
                <input type="text" class="form-control @error('currency') is-invalid @enderror" 
                       name="currency" value="{{ old('currency', $account->currency) }}">
                @error('currency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Владелец счета</label>
                <select class="form-select @error('user_id') is-invalid @enderror" name="user_id">
                    @foreach ($users as $user)
                        <option value="{{$user->id}}" @if($account->user_id == $user->id) selected @endif>
                            {{$user->name}}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>
@endsection