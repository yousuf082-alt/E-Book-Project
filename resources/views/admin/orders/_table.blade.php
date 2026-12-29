<div class="table-responsive mt-3">
    <table class="table table-mg align-middle">
        <thead>
            <tr><th>Order</th><th>Tracking ID</th><th>Customer</th><th>Type</th><th>Items</th><th>Total</th><th>Status</th><th>Placed</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td class="mono">{{ $order->order_no }}</td>
                <td class="mono small">{{ $order->tracking_id }}</td>
                <td>
                    @if ($order->user)
                        <a href="{{ route('admin.users.show', $order->user) }}" class="text-reset"><strong>{{ $order->user->name }}</strong></a>
                        <div class="small dim">{{ $order->user->email }}</div>
                    @else
                        <span class="dim">Deleted user</span>
                    @endif
                </td>
                <td><span class="bdg bdg-{{ $order->type === 'digital' ? 'pdf' : 'hard' }}">{{ ucfirst($order->type) }}</span></td>
                <td class="small">{{ $order->items->sum('qty') }}</td>
                <td class="mono">${{ $order->total }}</td>
                <td><span class="bdg {{ $order->status === 'pending' ? 'bdg-pending' : 'bdg-paid' }}">{{ ucfirst($order->status) }}</span></td>
                <td class="small dim">{{ $order->created_at->format('j M Y, H:i') }}</td>
                <td class="text-end"><a class="btn btn-line" href="{{ route('admin.orders.show', $order) }}">Details</a></td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center dim py-4">No orders found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
