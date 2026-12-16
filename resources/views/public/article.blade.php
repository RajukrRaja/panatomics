@extends('public.layout')
@section('content')
<section class="public-hero"><div class="public-shell"><span class="public-kicker">PATROZEN GUIDE</span><h1>{{ $article['title'] }}</h1><p>{{ $article['intro'] }}</p></div></section><section class="public-section"><div class="public-shell public-prose">@foreach($article['body'] as $part)<h2>{{ $part[0] }}</h2><p>{{ $part[1] }}</p>@endforeach<a class="public-btn" href="{{ route('blog.index') }}">Back to resources</a></div></section>
@endsection