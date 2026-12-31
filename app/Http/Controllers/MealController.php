<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MealController extends Controller
{
    // أسماء التصنيفات بالعربي
    private $categories = [
        'grills' => 'مشاوي',
        'sandwiches' => 'ساندويشات',
        'desserts' => 'حلويات',
    ];

    // بيانات الوجبات بدل قاعدة البيانات
    private function getMeals()
    {
        return [
            ['id' => 1, 'name' => 'كباب مشوي', 'category' => 'grills', 'price' => 45, 'time' => 25, 'description' => 'كباب لحم مشوي على الفحم مع خبز وسلطة.'],
            ['id' => 2, 'name' => 'شيش طاووق', 'category' => 'grills', 'price' => 35, 'time' => 20, 'description' => 'قطع دجاج متبلة ومشوية مع بطاطا وثومية.'],
            ['id' => 3, 'name' => 'ساندويش شاورما', 'category' => 'sandwiches', 'price' => 15, 'time' => 10, 'description' => 'شاورما دجاج بخبز الصاج مع مخلل وثومية.'],
            ['id' => 4, 'name' => 'ساندويش فلافل', 'category' => 'sandwiches', 'price' => 5, 'time' => 5, 'description' => 'فلافل ساخنة مع حمص وسلطة وطحينة.'],
            ['id' => 5, 'name' => 'كنافة نابلسية', 'category' => 'desserts', 'price' => 12, 'time' => 10, 'description' => 'كنافة بالجبنة والقطر، تقدم ساخنة.'],
            ['id' => 6, 'name' => 'صينية مشاوي مشكلة', 'category' => 'grills', 'price' => 90, 'time' => 35, 'description' => 'كباب وشيش طاووق وشقف لحم، تكفي شخصين.'],
        ];
    }

    public function index()
    {
        $meals = $this->getMeals();
        $categories = $this->categories;

        return view('meals.index', compact('meals', 'categories'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $meal = null;

        foreach ($this->getMeals() as $item) {
            if ($item['id'] == $id) {
                $meal = $item;
            }
        }

        if (! $meal) {
            abort(404);
        }

        $categories = $this->categories;

        return view('meals.show', compact('meal', 'categories'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function category(string $name)
    {
        $meals = [];

        foreach ($this->getMeals() as $item) {
            if ($item['category'] == $name) {
                $meals[] = $item;
            }
        }

        $categories = $this->categories;

        return view('meals.index', compact('meals', 'categories'));
    }
}
