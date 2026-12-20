<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductStock;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
  use ApiResponse;

  public function index()
  {
    $inventories = Inventory::with(['partner:id,name', 'user:id,name'])->get();
    return $this->responseSuccess('Data retrieved', $inventories);
  }

  private function _generateNumber($date)
  {
    $prefix = 'IVN-' . Carbon::parse($date)->format('Y');

    $last = Inventory::where('txn_number', 'like', $prefix . '%')
      ->orderByDesc('txn_number')
      ->lockForUpdate()
      ->value('txn_number');

    $next = $last ? ((int) substr($last, -5)) + 1 : 1;
    return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'txn_date' => 'required|date',
      'partner_id' => 'required|exists:partners,id',
      'txn_type' => 'required|in:i,o',
      'description' => 'nullable|string',
      'items' => 'required|array|min:1',
      'items.*.product_id' => 'required|integer|min:1',
      'items.*.qty' => 'required|integer|min:1',
    ]);

    $validated['user_id'] = $request->user()->id;
    $validated['txn_number'] = $this->_generateNumber($validated['txn_date']);
    $qtySign = $validated['txn_type'] == 'i' ? 1 : -1;

    $validatedItems = array_map(fn($item) => [
      ...$item,
      'qty_sign' => $qtySign,
    ], $validated['items']);

    unset($validated['items']);

    $inventory = DB::transaction(function () use ($validated, $validatedItems, $qtySign) {
      $totals = collect($validatedItems)->groupBy('product_id')->map(fn($rows) => $rows->sum('qty'));
      $productIds = $totals->keys()->all();

      $products = Product::whereIn('id', $productIds)
        ->orderBy('id')
        ->lockForUpdate()
        ->pluck('name', 'id');

      if ($products->count() !== count($productIds)) {
        $missingProducts = [];

        foreach ($validatedItems as $i => $item) {
          if (!$products->has($item['product_id'])) {
            $missingProducts["items.$i.product_id"] = "Produk dengan ID {$item['product_id']} tidak ditemukan.";
          }
        }

        throw ValidationException::withMessages($missingProducts);
      }

      ProductStock::insertOrIgnore(
        array_map(fn($id) => [
          'product_id' => $id,
          'balance' => 0,
          'created_at' => now(),
          'updated_at' => now(),
        ], $productIds)
      );

      $stocks = ProductStock::whereIn('product_id', $productIds)
        ->orderBy('product_id')
        ->lockForUpdate()
        ->get()
        ->keyBy('product_id');

      // Validasi barang keluar tidak melebihi saldo
      if ($qtySign === -1) {
        $errors = [];

        foreach ($validatedItems as $i => $item) {
          $productId = $item['product_id'];
          $balance = $stocks[$productId]->balance;
          $totalQty = $totals[$productId];

          if ($totalQty > $balance) {
            $errors["items.$i.qty"] = "Stok produk {$products[$productId]} tidak mencukupi. Saldo: {$balance}, jumlah diminta: {$totalQty}.";
          }
        }

        if ($errors) throw ValidationException::withMessages($errors);
      }

      $inventory = Inventory::create($validated);
      $inventory->items()->createMany($validatedItems);

      // Update saldo
      foreach ($totals as $productId => $totalQty) {
        $stocks[$productId]->increment('balance', $qtySign * $totalQty);
      }

      return $inventory;
    }, 3);

    $inventory->load('items');
    return $this->responseSuccess('Data has saved successfully', $inventory, code: 201);
  }

  public function show(int $id)
  {
    $inventory = Inventory::withExists('correction as has_correction')->with(['partner:id,name', 'user:id,name', 'items.product:id,name'])->find($id);
    return $this->responseSuccess('Data retrieved', $inventory);
  }

  public function storeCorrection(Request $request, int $id)
  {
    $validated = $request->validate([
      'txn_date' => 'required|date',
      'description' => 'required|string|max:500', // alasan koreksi wajib
    ]);

    $data = DB::transaction(function () use ($validated, $id, $request) {
      $original = Inventory::lockForUpdate()->findOrFail($id);
      $original->load('items');

      if ($original->txn_type === 'c') {
        throw ValidationException::withMessages([
          'id' => ['Transaksi koreksi tidak dapat dikoreksi lagi.'],
        ]);
      }

      if (Inventory::where('inventory_id', $original->id)->exists()) {
        throw ValidationException::withMessages([
          'id' => ["Transaksi {$original->txn_number} sudah pernah dikoreksi."],
        ]);
      }

      $deltas = $original->items->groupBy('product_id')
        ->map(fn($rows) => -$rows->sum(fn($r) => $r->qty * $r->qty_sign));

      $productIds = $deltas->keys()->all();

      $products = Product::whereIn('id', $productIds)->orderBy('id')
        ->lockForUpdate()->pluck('name', 'id');

      ProductStock::insertOrIgnore(
        array_map(fn($pid) => [
          'product_id' => $pid,
          'balance' => 0,
          'created_at' => now(),
          'updated_at' => now(),
        ], $productIds)
      );

      $stocks = ProductStock::whereIn('product_id', $productIds)->orderBy('product_id')
        ->lockForUpdate()
        ->get()->keyBy('product_id');

      $data = Inventory::create([
        'txn_number' => $this->_generateNumber($validated['txn_date']),
        'txn_date' => $validated['txn_date'],
        'partner_id' => $original->partner_id,
        'txn_type' => 'c',
        'description' => $validated['description'],
        'user_id' => $request->user()->id,
        'inventory_id' => $original->id,
      ]);

      $data->items()->createMany(
        $original->items->map(fn($item) => [
          'product_id' => $item->product_id,
          'qty' => $item->qty,
          'qty_sign' => -$item->qty_sign,
        ])->all()
      );

      foreach ($deltas as $productId => $delta) {
        if ($delta !== 0) {
          $stocks[$productId]->increment('balance', $delta);
        }
      }

      return $data;
    }, 3);

    $data->load('items');
    return $this->responseSuccess('Correction has saved successfully', $data, code: 201);
  }

  public function storeAdjustment(Request $request)
  {
    $validated = $request->validate([
      'txn_date' => 'required|date',
      'partner_id' => 'nullable|exists:partners,id',
      'description' => 'nullable|string|max:500',
      'items' => 'required|array|min:1|max:200',
      'items.*.product_id' => 'required|integer|min:1|distinct',
      'items.*.actual_qty' => 'required|integer|min:0|max:1000000',
    ]);

    $validated['user_id'] = $request->user()->id;
    $validated['txn_type'] = 'a';

    $items = $validated['items'];
    unset($validated['items']);

    $inventory = DB::transaction(function () use ($validated, $items) {
      $productIds = collect($items)->pluck('product_id')->all();
      $actuals = collect($items)->pluck('actual_qty', 'product_id');

      $products = Product::whereIn('id', $productIds)
        ->orderBy('id')
        ->lockForUpdate()
        ->pluck('name', 'id');

      if ($products->count() !== count($productIds)) {
        $errors = [];
        foreach ($items as $i => $item) {
          if (!$products->has($item['product_id'])) {
            $errors["items.$i.product_id"] = "Produk dengan ID {$item['product_id']} tidak ditemukan.";
          }
        }
        throw ValidationException::withMessages($errors);
      }

      ProductStock::insertOrIgnore(
        array_map(fn($id) => [
          'product_id' => $id,
          'balance' => 0,
          'created_at' => now(),
          'updated_at' => now(),
        ], $productIds)
      );

      $stocks = ProductStock::whereIn('product_id', $productIds)
        ->orderBy('product_id')
        ->lockForUpdate()
        ->get()
        ->keyBy('product_id');

      $adjustItems = [];
      foreach ($items as $item) {
        $diff = $item['actual_qty'] - $stocks[$item['product_id']]->balance;

        // tidak ada selisih
        if ($diff === 0) continue;

        $adjustItems[] = [
          'product_id' => $item['product_id'],
          'qty' => abs($diff),
          'qty_sign' => $diff > 0 ? 1 : -1,
        ];
      }

      if (!$adjustItems) {
        throw ValidationException::withMessages([
          'items' => ['Tidak ada selisih antara saldo sistem dan jumlah fisik, adjustment tidak dibuat'],
        ]);
      }

      $validated['txn_number'] = $this->_generateNumber($validated['txn_date']);

      $inventory = Inventory::create($validated);
      $inventory->items()->createMany($adjustItems);

      foreach ($adjustItems as $row) {
        $stocks[$row['product_id']]->update([
          'balance' => $actuals[$row['product_id']],
        ]);
      }

      return $inventory;
    }, 3);

    $inventory->load('items');
    return $this->responseSuccess('Adjustment has saved successfully', $inventory, code: 201);
  }
  public function recap(Request $request)
  {
    $validated = $request->validate([
      'start_date' => 'required|date_format:Y-m-d',
      'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
      'product_id' => 'nullable|integer|min:1',
    ]);

    $startDate = $validated['start_date'];
    $endDate = $validated['end_date'];

    $rows = DB::table('inventory_items as ii')
      ->join('inventories as i', 'i.id', '=', 'ii.inventory_id')
      ->join('products as p', 'p.id', '=', 'ii.product_id')
      ->where('i.txn_date', '<=', $endDate)
      ->when($validated['product_id'] ?? null, fn($q, $id) => $q->where('p.id', $id))
      ->groupBy('p.id', 'p.name')
      ->selectRaw(
        "p.id AS product_id,
       p.name,
       COALESCE(SUM(CASE WHEN i.txn_date < ? THEN ii.qty * ii.qty_sign ELSE 0 END), 0) AS opening_balance,
       COALESCE(SUM(CASE WHEN i.txn_date >= ? AND ii.qty_sign > 0 THEN ii.qty ELSE 0 END), 0) AS total_in,
       COALESCE(SUM(CASE WHEN i.txn_date >= ? AND ii.qty_sign < 0 THEN ii.qty ELSE 0 END), 0) AS total_out",
        [$startDate, $startDate, $startDate]
      )
      ->havingRaw('opening_balance <> 0 OR total_in <> 0 OR total_out <> 0')
      ->orderBy('p.name')
      ->get()
      ->map(function ($row) {
        $opening = (int) $row->opening_balance;
        $in = (int) $row->total_in;
        $out = (int) $row->total_out;

        return [
          'product_id' => (int) $row->product_id,
          'name' => $row->name,
          'opening_balance' => $opening,
          'total_in' => $in,
          'total_out' => $out,
          'closing_balance' => $opening + $in - $out,
        ];
      });

    return $this->responseSuccess('Stock recap', [
      'period_start' => $startDate,
      'period_end' => $endDate,
      'items' => $rows,
    ]);
  }

  public function update(Request $request, int $id)
  {
    $inventory = Inventory::find($id);
    if (!$inventory) return $this->responseError('Data not found', $id, code: 404);

    $validated = $request->validate([
      'name' => 'sometimes|required|string',
      'type' => 'sometimes|required|in:c,s',
      'contact' => 'sometimes|nullable|string|max:20',
      'description' => 'sometimes|nullable|string',
    ]);

    $inventory->update($validated);

    return $this->responseSuccess('Data successfully updated', $inventory);
  }

  public function destroy($id)
  {
    $inventory = Inventory::find($id);
    if (!$inventory) return $this->responseError('Data not found', $id, code: 404);
    $inventory->delete();
    return $this->responseSuccess('Data successfully deleted', $inventory);
  }
}
