@extends('layout.teacher_interface') 

@section('pageTitle')
    {{-- You can put a title here --}}
@endsection

@section('rightTitle')
    {{-- You can put right title content here --}}
@endsection

@section('toolbar')
    <h1>Hello, {{ Auth::user()->username }}!</h1>

    <h3>
        @if(Auth::check())
            @if(Auth::user()->UsertypeID == 2)
                Teacher...
            @elseif(Auth::user()->UsertypeID == 1)
                Student...
            @else
                Unknown Role
            @endif
        @endif
    </h3> 
@endsection

@section('content')
    <h1>Welcome</h1>
    <p>We're glad to have you here. Your presence means a lot to us, and we're excited to share this space with you. Whether you're exploring our services, looking for information, or just stopping by, we hope you find everything you need. Enjoy your time here!</p>
@endsection
