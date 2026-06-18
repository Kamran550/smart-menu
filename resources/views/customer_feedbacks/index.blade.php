@extends('layouts.app')

@section('content')
    <h1>Feedbacks for {{ $restaurant->name }}</h1>

    @if ($feedbacks && $feedbacks->isNotEmpty())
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
