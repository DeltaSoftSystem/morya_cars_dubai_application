<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarInventoryController extends Controller
{
    public function getCars()
    {
        // $sql = "SELECT cars.id, brand, model, variant, regdate, usedkm, fueltype, bookflag, images, sellingprice 
        $sql = "SELECT * 
            FROM cars 
            LEFT JOIN car_images ON cars.id = car_images.carid 
            LEFT JOIN pricings ON cars.id = pricings.carid 
            WHERE car_images.main_image = '1' AND bookflag = '1' AND status = '1';";
        $cars = DB::select($sql);
        return response()->json($cars);
    }

    public function getBrand()
    {
        $sql = "SELECT DISTINCT brand FROM cars WHERE bookflag = '1' AND status = '1'";
        $brand = DB::select($sql);
        return response()->json($brand);
    }
    public function getBrandDetail(string $brand)
    {
        $sql = "SELECT DISTINCT model FROM cars WHERE brand = ? AND bookflag = '1' AND status = '1'";
        $model = DB::select($sql,[$brand]);
        return response()->json($model);
    }

    public function getDetails(string $id)
    {
        $sql = "SELECT *
            FROM cars
            LEFT JOIN car_images ON cars.id = car_images.carid
            WHERE cars.id = ? AND car_images.main_image = '1' AND cars.bookflag = '1' AND cars.status = '1';";
        $cars = DB::select($sql, [$id]);
        return response()->json($cars);
    }


    public function filterCars(Request $request)
{
    // Initialize the query
    $query = DB::table('cars')
        ->leftJoin('car_images', 'cars.id', '=', 'car_images.carid')
        ->leftJoin('pricings', 'cars.id', '=', 'pricings.carid')
        ->where('car_images.main_image', '=', '1')
        ->where('cars.bookflag', '=', '1')
        ->where('cars.status', '=', '1');

    // Apply filters if they are provided
    if ($request->has('brand') && $request->input('brand') != '') {
        $query->where('cars.brand', '=', $request->input('brand'));
    }

    if ($request->has('model') && $request->input('model') != '') {
        $query->where('cars.model', '=', $request->input('model'));
    }

    if ($request->has('fuelType') && $request->input('fuelType') != '') {
        $query->where('cars.fuelType', '=', $request->input('fuelType'));
    }

    if ($request->has('year') && $request->input('year') != '') {
        $yearRange = explode('-', $request->input('year'));
        if (count($yearRange) == 2) {
            $startYear = trim($yearRange[0]);
            $endYear = trim($yearRange[1]);
            $endYear = $endYear === 'current' ? date('Y') : $endYear;
            $query->whereBetween(DB::raw('YEAR(cars.regDate)'), [$startYear, $endYear]);
        } else {
            // For single year filter
            $query->whereYear('cars.regDate', $request->input('year'));
        }
    }

    if ($request->has('kilometers') && $request->input('kilometers') != '') {
        $kmRange = explode('-', $request->input('kilometers'));
        if (count($kmRange) == 2) {
            $minKm = trim($kmRange[0]);
            $maxKm = trim($kmRange[1]);
            $maxKm = $maxKm === 'above' ? 1000000 : $maxKm; // Adjust 'above' with a large number
            $query->whereBetween('cars.usedKm', [$minKm, $maxKm]);
        } else {
            // Handle invalid kilometers filter or single value
            // For example, if it's an invalid range, you could return an error or handle it as needed
            return response()->json(['error' => 'Invalid kilometers filter values'], 400);
        }
    }

    // Get pagination parameters
    $page = $request->input('page', 1);
    $limit = $request->input('limit', 21);
    $offset = ($page - 1) * $limit;

    // Get the total count of filtered results
    $totalCars = $query->count();

    // Get the paginated results
    $cars = $query->skip($offset)->take($limit)->get();

    // Return the response with pagination data
    return response()->json([
        'success' => true,
        'data' => $cars,
        'totalCars' => $totalCars,
        'totalPages' => ceil($totalCars / $limit),
        'currentPage' => $page,
    ]);
}

}
