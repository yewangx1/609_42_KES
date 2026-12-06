<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CardController extends Controller
{
    public function myCard()
    {
        $card = Card::whereHas('accounts', function ($query) {
            $query->where('user_id', Auth::id());
        })->first();

        if (!$card) {
            return redirect('/accounts')->withErrors(['error' => 'У вас еще нет привязанных карт.']);
        }

        return redirect('/card/' . $card->id);
    }

    public function show(string $id)
    {
        return view('card', [
            'card' => Card::where('id', $id)->first()
        ]);
    }
}