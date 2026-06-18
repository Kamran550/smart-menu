
@extends('layouts.app')

@section('content')
    <h1>Feedbacks for {{ $restaurant->name }}</h1>

    @if ($feedbacks->isNotEmpty())
        <ul>
            @foreach ($feedbacks as $feedback)
                <li>
                    <strong>Rating:</strong> {{ $feedback->rating }} / 5<br>
                    {{ $feedback->comment }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No feedbacks available.</p>
    @endif
@endsection
