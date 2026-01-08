@extends('admin.layouts.app')
{{-- <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    const pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
        cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
        authEndpoint: '/broadcasting/auth',
    });

    const channel = pusher.subscribe('presence-presence.status');
    channel.bind('pusher:subscription_succeeded', function(members) {
        members.each(function(member) {
            setOnline(member.id);
        });
    });

    channel.bind('presence.online', function(data) {
        console.log('online');
        setOnline(data.id);
    });

    channel.bind('presence.offline', function(data) {
        console.log('offline');
        setOffline(data.id);
    });

    channel.bind('pusher:member_added', function(member) {
        console.log('gfgg');
        setOnline(member.id);
    });

    channel.bind('pusher:member_removed', function(member) {
        setOffline(member.id);
    });

    function setOnline(userId) {
        const el = document.getElementById('user-' + userId);
        if (el) {
            el.innerHTML = 'Online';
            el.classList.remove('bg-secondary');
            el.classList.add('bg-success');
        }
    }

    function setOffline(userId) {
        const el = document.getElementById('user-' + userId);
        if (el) {
            el.innerHTML = 'Offline';
            el.classList.remove('bg-success');
            el.classList.add('bg-secondary');
        }
    }
</script> --}}

{{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    const pusher = new Pusher('35e368b4075077d0b15b', {
        cluster: 'ap2'
    });
    const channel = pusher.subscribe(`presence.customers`);
    channel.bind('customer.online', function(data) {
        $('#user-' + data.customer.id + ' span')
            .text('Online')
            .removeClass('bg-secondary')
            .addClass('bg-success');
    });

    channel.bind('customer.offline', function(data) {
        $('#user-' + data.customer.id + ' span')
            .text('Offline')
            .removeClass('bg-success')
            .addClass('bg-secondary');
    });
    channel.bind('pusher:member_removed', function(member) {
        $('#user-' + member.customer.id + ' span')
            .text('Offline')
            .removeClass('bg-success')
            .addClass('bg-secondary');
    });
</script> --}}
@section('content')
    <div class="col-md-10">

        <h4 class="mb-4">Dashboard Overview</h4>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6>Total Products</h6>
                        <h3>{{ $totalProducts ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6>Total Categories</h6>
                        <h3>{{ $totalCategories ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6>Total Orders</h6>
                        <h3>{{ $totalOrders ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6>Total Revenue</h6>
                        <h3>₹ {{ $totalRevenue ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Welcome Card -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Hello {{ Auth::guard('admin')->user()->name }} 👋</h5>
                <p class="mb-0">
                    You are logged in as <strong>Admin</strong>.
                    Use the sidebar to manage products, categories, and orders.
                </p>
            </div>
        </div>

    </div>
    <div class="container">
        <h2 class="mb-3">Customers</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer->name }}</td>
                        <td id="user-{{ $customer->id }}">
                            @if ($customer->is_online)
                                <span class="bg-success">Online</span>
                            @else
                                <span class="bg-secondary">
                                    Offline
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No customers found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- {{ $products->links() }} --}}
    </div>
@endsection
