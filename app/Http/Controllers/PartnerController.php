<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
  use ApiResponse;

  public function index()
  {
    $partners = Partner::all();
    return $this->responseSuccess('Data retrieved', $partners);
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string',
      'type' => 'required|in:c,s',
      'contact' => 'nullable|string|max:20',
      'description' => 'nullable|string',
    ]);

    $validated['user_id'] = $request->user()->id;
    $partner = Partner::create($validated);
    return $this->responseSuccess('Data has saved successfully', $partner, code: 201);
  }

  public function show(int $id)
  {
    $partner = Partner::find($id);
    return $this->responseSuccess('Data retrieved', $partner);
  }

  public function update(Request $request, int $id)
  {
    $partner = Partner::find($id);
    if (!$partner) return $this->responseError('Data nor found', $id, code: 404);

    $validated = $request->validate([
      'name' => 'sometimes|required|string',
      'type' => 'sometimes|required|in:c,s',
      'contact' => 'sometimes|nullable|string|max:20',
      'description' => 'sometimes|nullable|string',
    ]);

    $partner->update($validated);

    return $this->responseSuccess('Data successfully updated', $partner);
  }

  public function destroy($id)
  {
    $partner = Partner::find($id);
    if (!$partner) return $this->responseError('Data nor found', $id, code: 404);
    $partner->delete();
    return $this->responseSuccess('Data successfully deleted', $partner);
  }
}
