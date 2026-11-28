<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();

        $heroBannerSetting = Setting::where('key', 'hero_banner')->first();
        $heroBanner = $heroBannerSetting ? $heroBannerSetting->value : null;
        $productionSteps = Order::PRODUCTION_STEPS;

        return view('welcome', compact('products', 'heroBanner', 'productionSteps'));
    }

    public function tracking(Request $request)
    {
        $searchKey = trim((string) ($request->query('resi') ?? $request->query('order_number') ?? ''));
        $order = null;
        $notFoundError = null;

        if ($searchKey !== '') {
            $order = Order::where('order_number', $searchKey)->first();

            if (!$order) {
                $notFoundError = 'Nomor Pesanan / Resi "' . $searchKey . '" tidak ditemukan.';
            }
        }

        $productionSteps = Order::PRODUCTION_STEPS;

        return view('tracking', compact('order', 'searchKey', 'notFoundError', 'productionSteps'));
    }

    public function cekTracking(Request $request)
    {
        $searchKey = trim((string) ($request->input('order_number') ?? $request->input('resi') ?? ''));

        if ($searchKey === '') {
            return redirect()
                ->route('tracking')
                ->with('error', 'Masukkan nomor pesanan atau resi terlebih dahulu.');
        }

        return redirect()->route('tracking', ['resi' => $searchKey]);
    }
}
