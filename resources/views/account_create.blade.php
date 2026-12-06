@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-6">
        <h2>Добавление счета</h2>
        <form method="post" action="{{ url('account') }}">
            @csrf
            <div class="mb-3">
                <label for="currency" class="form-label">Валюта (например, RUB)</label>
                <input type="text" class="form-control @error('currency') is-invalid @enderror" 
                       id="currency" name="currency" value="{{ old('currency') }}">
                <div class="form-text">Введите 3-значный код валюты</div>
                @error('currency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="user_id" class="form-label">Владелец счета</label>
                <select class="form-select @error('user_id') is-invalid @enderror" name="user_id">
                    <option style="display:none"></option>
                    @foreach ($users as $user)
                        <option value="{{$user->id}}" @if(old('user_id') == $user->id) selected @endif>
                            {{$user->name}}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Отправить</button>
        </form>
    </div>
</div>
@endsection