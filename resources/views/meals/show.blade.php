@extends('layouts.app')

@section('title', $meal['name'] . ' - مطعم الزيتونة')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="h3 mb-0">{{ $meal['name'] }}</h1>
        </div>
        <div class="card-body">
            <p><strong>رقم الوجبة:</strong> {{ $meal['id'] }}</p>
            <p><strong>التصنيف:</strong> {{ $categories[$meal['category']] }}</p>
            <p><strong>السعر:</strong> {{ $meal['price'] }} شيكل</p>
            <p><strong>وقت التحضير:</strong> {{ $meal['time'] }} دقيقة</p>
            <p><strong>الوصف:</strong> {{ $meal['description'] }}</p>
            <a href="{{ route('meals.index') }}" class="btn btn-secondary">رجوع إلى القائمة</a>
        </div>
    </div>
@endsection
