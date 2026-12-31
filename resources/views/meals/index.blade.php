@extends('layouts.app')

@section('title', 'الوجبات - مطعم الزيتونة')

@section('content')
    <h1 class="mb-3">قائمة الوجبات</h1>

    <div class="mb-3">
        <a href="{{ route('meals.index') }}" class="btn btn-sm btn-outline-success">الكل</a>
        @foreach ($categories as $key => $category)
            <a href="{{ route('meals.category', $key) }}" class="btn btn-sm btn-outline-success">{{ $category }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الوجبة</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($meals as $meal)
                    {{-- أول وجبة بلون مختلف --}}
                    <tr @class(['table-warning' => $loop->first])>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $meal['name'] }}
                            @if ($meal['price'] < 15)
                                <span class="badge bg-danger">عرض خاص</span>
                            @endif
                        </td>
                        <td>{{ $categories[$meal['category']] }}</td>
                        <td>{{ $meal['price'] }} شيكل</td>
                        <td>
                            <a href="{{ route('meals.show', $meal['id']) }}" class="btn btn-sm btn-success">التفاصيل</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">لا يوجد عناصر حالياً</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
