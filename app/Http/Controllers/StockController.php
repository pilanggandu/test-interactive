<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function report() {
        $stocks = Stock::selectRaw('p."name", s.sku, count(*) as total_duplicate, sum(s.quantity) as total_quantity')
            ->from('stocks as s')
            ->join('products as p', 'p.sku', '=', 's.sku')
            ->groupBy('p.name', 's.sku')
            ->havingRaw('count(*) > 1');

        return view('stock_report', compact('stocks'));
    }

    public function report2() {
        $stocks = Stock::selectRaw('p."name", s.sku, s.quantity')
            ->from('stocks as s')
            ->join('products as p', 'p.sku', '=', 's.sku');

        return view('stock_report2', compact('stocks'));
    }

    public function create() {
        return view('create_stock');
    }

    public function store(Request $request) {
        $request->validate([
            'sku' => 'required',
            'quantity' => 'required|integer',
        ]);

        $exist = Stock::where('sku', $request->sku)->get();

        DB::beginTransaction();
        try {
            if ($exist->isNotEmpty()) {
                if(count($exist) > 1) {
                    $product_id = $exist->first()->product->id ?? 1;
                    $totalQuantity = $exist->sum('quantity') + $request->quantity;
                    Stock::where('sku', $request->sku)->delete();
                    Stock::create([
                        'sku' => $request->sku,
                        'quantity' => $totalQuantity,
                        'product_id' => $product_id,
                    ]);
                } else {
                    $stock = $exist->first();
                    $stock->quantity += $request->quantity;
                    $stock->save();
                }
            } else {
                $product = Product::where('sku', $request->sku)->first();
                $product_id = $product->id ?? 1;
                Stock::create([
                    'product_id' => $product_id,
                    'sku' => $request->sku,
                    'quantity' => $request->quantity,
                ]);
            }
            DB::commit();
            return redirect()->route('stock.report2');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


}
