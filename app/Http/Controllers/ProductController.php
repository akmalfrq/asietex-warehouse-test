<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  use ApiResponse;

  public function index()
  {
    $products = Product::all();
    return $this->responseSuccess('Data retrieved', $products);
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string',
      'min_stock' => 'required|integer|min:0',
    ]);

    $validated['user_id'] = $request->user()->id;;
    $product = Product::create($validated);
    return $this->responseSuccess('Data has saved successfully', $product, code: 201);
  }

  public function show(int $id)
  {
    $product = Product::find($id);
    return $this->responseSuccess('Data retrieved', $product);
  }

  public function update(Request $request, int $id)
  {
    $validated = $request->validate([
      'name' => 'sometimes|required|string',
      'min_stock' => 'sometimes|required|integer|min:0',
    ]);

    $product = Product::find($id);
    $product->update($validated);

    return $this->responseSuccess('Data successfully updated', $product);
  }

  public function destroy($id)
  {
    $product = Product::find($id);
    if (!$product) return $this->responseError('Data nor found', $id, code: 404);
    $product->delete();
    return $this->responseSuccess('Data successfully deleted', $product);
  }
}
