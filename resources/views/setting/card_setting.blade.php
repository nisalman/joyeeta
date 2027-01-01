@extends('layouts.app')
@section('title', 'Card charges')
@section('subtitle', 'Used for new sales. Saved sales keep the charge they were made with.')
@section('content')
<form method="POST" action="{{ route('card.update') }}" class="form-narrow">
    @csrf
    @method('PUT')
    <section class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Card</th><th>Charge</th><th>Carried by</th></tr></thead>
                <tbody>
                    @foreach($cards as $card)
                        @php($key = "cards.{$card->id}")
                        <tr>
                            <td class="fw-semibold">{{ $card->name }}</td>
                            <td>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" max="100" required class="form-control @error("$key.charge") is-invalid @enderror" name="cards[{{ $card->id }}][charge]" value="{{ old("$key.charge", $card->charge) }}" aria-label="{{ $card->name }} charge">
                                    <span class="input-group-text">%</span>
                                </div>
                            </td>
                            <td>
                                <select class="form-select" name="cards[{{ $card->id }}][paid_person]" aria-label="{{ $card->name }} charge carried by">
                                    @foreach(\App\Card::CARRIERS as $id => $name)<option value="{{ $id }}" @selected(old("$key.paid_person", $card->paid_person) == $id)>{{ $name }}</option>@endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Save charges</button></div>
</form>
@endsection
