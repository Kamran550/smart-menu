@extends('layouts.app')

@section('content')
    <h1>{{ $restaurant->name }} - Feedbacks</h1>

    @if ($feedbacks->isNotEmpty())
        <ul>
            @foreach ($feedbacks as $feedback)
                <li>
                    <strong>Rating:</strong> {{ $feedback->rating }} / 5
                    <p>{{ $feedback->comment }}</p>
                </li>
            @endforeach
        </ul>
    @else
        <p>No feedbacks available for this restaurant.</p>
    @endif
@endsection
