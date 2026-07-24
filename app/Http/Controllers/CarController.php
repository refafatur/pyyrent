<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Models\Car;
use App\Models\Category;
use App\Services\CarService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    protected CarService $carService;

    public function __construct(CarService $carService)
    {
        $this->carService = $carService;
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $cars = $this->carService->getFilteredCars($search);
        $categories = Category::all();
        $stats = $this->carService->getStats();

        return view('admin.cars.index', compact('cars', 'categories', 'stats', 'search'));
    }

    public function show(Car $car)
    {
        $car->load('category', 'rentals');
        return view('cars.show', compact('car'));
    }

    public function store(StoreCarRequest $request)
    {
        $this->carService->createCar($request->validated(), $request->file('image'));

        return redirect()->route('admin.cars.index')
            ->with('success', 'Data armada mobil berhasil ditambahkan ke folder lokal!');
    }

    public function update(StoreCarRequest $request, Car $car)
    {
        $this->carService->updateCar($car, $request->validated(), $request->file('image'));

        return redirect()->route('admin.cars.index')
            ->with('success', 'Data armada mobil berhasil diperbarui!');
    }

    public function destroy(Car $car)
    {
        $this->carService->deleteCar($car);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Armada mobil berhasil dihapus.');
    }
}
