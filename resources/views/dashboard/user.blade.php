@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-8 py-10 bg-white rounded-3xl shadow-2xl max-w-4xl">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-900">Tableau de bord</h1>

    <h2 class="text-2xl font-semibold mb-4">Notifications</h2>
    @if($notifications->isEmpty())
        <p>Aucune notification.</p>
    @else
        <ul class="list-disc pl-5 space-y-2">
            @foreach($notifications as $notification)
                <li class="{{ is_null($notification->read_at) ? 'font-bold' : '' }}">
                    {{ $notification->message }} <br>
                    <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
