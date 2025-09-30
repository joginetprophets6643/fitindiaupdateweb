@extends('layouts.app')

@section('title', 'Fit India - Be fit ')
@section('content')
     <!-- Banner -->
      @include('home_section.banner')
      <!-- Section 1 -->
        @include('home_section.section1')
      <!-- Section 2 -->
        @include('home_section.section2')
      <!-- Section 3 -->
        @include('home_section.section3')
      <!-- Section 4 -->
        @include('home_section.section4')
@endsection
