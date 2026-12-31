@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1 text-success">404</h1>
        <h2>الصفحة غير موجودة</h2>
        <p>الرابط الذي طلبته غير صحيح.</p>
        <a href="{{ route('home') }}" class="btn btn-success">العودة للرئيسية</a>
    </div>
@endsection
