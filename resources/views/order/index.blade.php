@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Order Page</h1>
    <p>Your order has been processed successfully!</p>

    @if ($order->status === 'pending')
        <td>
            <form action="{{ route('order.item.remove', ['orderId' => $order->id, 'itemId' => $item->id]) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
            </form>
        </td>
    @endif
</div>
@endsection