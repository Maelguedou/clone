<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealRequest;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Meal;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index()
    {
        $meals=Meal::all();
        return view('index',compact('meals'));
    }

    public function create(Request $request)
    {
        $ingredients= Ingredient::pluck('name','id');
        $menus=Menu::pluck('name','id');

        if($request->has('from_id'))
        {
            $meal = Meal::with('ingredient')->find($request->from_id);
        }
        return view('create',[
            'ingredients'=>$ingredients,
            'menus'=>$menus,
            'meal'=>$meal ?? null
        ]);
    }

    public function store(StoreMealRequest $request)
    {
        $meal = Meal::create($request->validated());

        $meal->ingredient()->attach($request->validated('ingredients'));

        return redirect()->route('index');
    }
}
