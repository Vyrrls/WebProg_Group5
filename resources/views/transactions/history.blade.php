@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Transaction History</h2>

    @if ($transactions->isEmpty())
        <div class="alert alert-info">No transaction found.</div>
    @else
        <table class="table align-middle">
            <thead><tr><th>Transaction ID</th><th>Date</th><th>Total</th><th></th></tr></thead>
            <tbody>
                @foreach ($transactions as $t)
                    <tr>
                        <td>{{ $t->code }}</td>
                        <td>{{ $t->created_at->format('d M Y H:i') }}</td>
                        <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                        <td><a href="{{ route('transactions.show', $t) }}" class="btn btn-blue btn-sm">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $transactions->links() }}
    @endif
@endsection
