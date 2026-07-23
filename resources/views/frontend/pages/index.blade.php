@extends('frontend.layouts.master')
@section('title','Home Page')
@section('content')

{{-- @include('frontend.components.home.urgency') --}}
@include('frontend.components.home.banner')
@include('frontend.components.home.marquee')
@include('frontend.components.home.services')
@include('frontend.components.home.hero-strip')
@include('frontend.components.home.products')
{{-- @include('frontend.components.home.process') --}}
@include('frontend.components.home.gallery')
@include('frontend.components.home.testimonials')
@include('frontend.components.home.customize')
@include('frontend.components.blogs')
@include('frontend.components.home.contact')
@include('frontend.components.home.cta')


@endsection