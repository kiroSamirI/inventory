<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockRequest;
use App\Http\Resources\StockResource;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function store(StockRequest $request)
    {
        $stock = Stock::create($request->validated());
        return StockResource::make($stock);
    }

    public function index(Request $request)
    {
        $stocks = Stock::paginate(10);
        return StockResource::collection($stocks);
    }

    public function show(Stock $stock)
    {
        return StockResource::make($stock);
    }

    public function update(StockRequest $request, Stock $stock)
    {
        $stock->update($request->validated());
        return StockResource::make($stock);
    }
    
    public function destroy(Stock $stock)
    {
        $stock->delete();
        return response()->noContent();
    }
    
}
