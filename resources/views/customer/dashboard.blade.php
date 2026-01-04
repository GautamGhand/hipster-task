@extends('customer.layouts.app')

@section('content')
    <div>
        Welcome {{ auth()->user()->name }}
        <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
@endsection
