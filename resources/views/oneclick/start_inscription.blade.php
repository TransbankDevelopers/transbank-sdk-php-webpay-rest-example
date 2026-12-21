@extends('layout')
@section('content')
    @include('oneclick.partials.start_inscription', [
        'title' => ($productTitle ?? 'Oneclick Mall') . ': inscripción',
        'action' => ($basePath ?? '/oneclick') . '/startInscription',
        'responseUrl' => url('/') . ($basePath ?? '/oneclick') . '/responseUrl',
    ])
@endsection
