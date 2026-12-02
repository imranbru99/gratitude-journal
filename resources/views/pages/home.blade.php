@extends('layouts.app')

@section('title', 'Thankline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Thankline</h1>
        <p>Thankline is three things from a date, kept short on purpose.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Thanks</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Gratitude Journal record.</li><li><strong>One</strong> — stored on each Gratitude Journal record.</li><li><strong>Two</strong> — stored on each Gratitude Journal record.</li><li><strong>Three</strong> — stored on each Gratitude Journal record.</li></ul>
    </div>
</section>
@endsection
