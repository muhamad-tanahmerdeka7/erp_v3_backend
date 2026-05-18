<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;

class WebDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Re-use logic dari DashboardController API[cite: 2]
        $apiDashboard = new DashboardController();
        $response = $apiDashboard->getStats($request);
        $stats = $response->getData()->data;

        return view('dashboard', ['stats' => (array) $stats]);
    }

    public function products()
    {
        $products = Product::all(); // Sesuai migration[cite: 10]
        return view('products.index', compact('products'));
    }
}