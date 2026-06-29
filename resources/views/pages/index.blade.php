@extends('layouts.master')
@section('title','Home Page')
@section('content')

{{-- @include('components.home.urgency') --}}
@include('components.home.banner')
@include('components.home.marquee')
@include('components.home.services')
@include('components.home.hero-strip')
@include('components.home.products')
{{-- @include('components.home.process') --}}
@include('components.home.gallery')
@include('components.home.testimonials')
@include('components.home.customize')
@include('components.home.contact')
@include('components.home.cta')


@endsection