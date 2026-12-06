<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $perpage = $request->perpage ?? 2; 
        return view('accounts', [
            'accounts' => Account::paginate($perpage)->withQueryString()
        ]);
    }

    public function create()
    {
        $users = \Illuminate\Support\Facades\Auth::user()->is_admin ? User::all() : [\Illuminate\Support\Facades\Auth::user()];
        return view('account_create', [
            'users' => $users
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'required|max:3',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        Account::create($validated);

        return redirect('/accounts');
    }

    public function show(string $id)
    {
        return view('account', [
            'account' => Account::where('id', $id)->first()
        ]);
    }

    public function edit(string $id)
    {
        if (!Gate::allows('edit-account')) {
            return redirect('/error')->with('message', 'У вас нет прав на редактирование счета!');
        }

        return view('account_edit', [
            'account' => Account::where('id', $id)->first(),
            'users' => User::all()
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'currency' => 'required|max:3',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $account = Account::where('id', $id)->first();
        $account->update($validated);

        return redirect('/accounts');
    }

    public function destroy(string $id)
    {
        if (!Gate::allows('destroy-account')) {
            return redirect('/error')->with('message', 'У вас нет прав на удаление счета!');
        }

        Account::destroy($id);
        return redirect('/accounts')->withErrors(['success' => 'Счет успешно удален!']);
    }
}