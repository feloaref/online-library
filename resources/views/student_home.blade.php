@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center">مرحباً يا {{ auth()->guard('student')->user()->name }}</h1>
    <p class="text-center">أهلاً بك في لوحة الطالب</p>
</div>
@endsection
