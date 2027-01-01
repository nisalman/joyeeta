<?php

namespace App\Http\Controllers;

use App\Card;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    public function index()
    {
        return view('setting.card_setting', ['cards' => Card::orderBy('id')->get()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'cards' => 'required|array',
            'cards.*.charge' => 'required|numeric|min:0|max:100',
            'cards.*.paid_person' => ['required', Rule::in(array_keys(Card::CARRIERS))],
        ], [], [
            'cards.*.charge' => 'charge',
            'cards.*.paid_person' => 'carrier',
        ]);

        foreach (Card::findMany(array_keys($data['cards'])) as $card) {
            $card->charge = $data['cards'][$card->id]['charge'];
            $card->paid_person = $data['cards'][$card->id]['paid_person'];
            $card->save();
        }

        return redirect()->route('card.index')->with('successMsg', 'Card Settings Successfully Updated');
    }
}
