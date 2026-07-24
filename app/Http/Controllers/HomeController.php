<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CarService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected CarService $carService;

    public function __construct(CarService $carService)
    {
        $this->carService = $carService;
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $transmission = $request->query('transmission');

        $cars = $this->carService->getFilteredCars($search, $categoryId ? (int)$categoryId : null, $transmission);
        $categories = Category::withCount('cars')->get();
        $stats = $this->carService->getStats();

        return view('home', compact('cars', 'categories', 'stats', 'search', 'categoryId', 'transmission'));
    }
}
