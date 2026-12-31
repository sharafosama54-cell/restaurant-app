@extends('layouts.app')

@section('title', 'الرئيسية - مطعم الزيتونة')

@section('content')
    <div class="bg-white border rounded p-5 text-center">
        <h1>أهلاً بكم في مطعم الزيتونة</h1>
        <p class="lead">مشاوي وساندويشات وحلويات تحضر يومياً.</p>
        <a href="{{ route('meals.index') }}" class="btn btn-success">شاهد الوجبات</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-success">تواصل معنا</a>
    </div>
@endsection
