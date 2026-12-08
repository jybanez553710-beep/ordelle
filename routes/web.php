<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;

// ========== AUTHENTICATION ==========
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    
    Route::get('/', function () { 
        return auth()->user()->role === 'admin' ? redirect('/dashboard') : redirect('/orders'); 
    });

    Route::get('/settings', function () { 
        return view('settings'); 
    });
    
    Route::post('/settings', function (Illuminate\Http\Request $request) {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255', 
            'email' => 'required|email|max:255|unique:users,email,' . $user->id, 
            'password' => 'nullable|string|min:6'
        ]);
        $updateData = ['name' => $request->name, 'email' => $request->email, 'updated_at' => now()];
        if ($request->filled('password')) { 
            $updateData['password'] = Hash::make($request->password); 
        }
        DB::table('users')->where('id', $user->id)->update($updateData);
        return redirect('/settings')->with('success', 'Profile updated successfully!');
    });

    // ========== ADMIN ONLY ==========
    Route::middleware(['role:admin'])->group(function () {
        
        Route::get('/dashboard', function (Illuminate\Http\Request $request) {
            $totalSales = DB::table('orders')->where('status', '!=', 'cancelled')->sum('total_amount') ?? 0;
            $totalOrders = DB::table('orders')->count();
            $totalCustomers = DB::table('customers')->count();
            $lowStock = DB::table('products')->where('stock_quantity', '<', 15)->whereNull('deleted_at')->count();
            $topCustomerData = DB::table('orders')->join('customers', 'orders.customer_id', '=', 'customers.id')->where('orders.status', '!=', 'cancelled')->select('customers.name', DB::raw('SUM(orders.total_amount) as total_spent'))->groupBy('customers.id', 'customers.name')->orderByDesc('total_spent')->first();
            $topCustomer = $topCustomerData ? $topCustomerData->name : 'No sales yet';

            $hour = now()->format('H');
            if ($hour < 12) { $greeting = 'Good morning'; }
            elseif ($hour < 18) { $greeting = 'Good afternoon'; }
            else { $greeting = 'Good evening'; }
            
            $currentDate = now()->format('l, F j');
            $filter = $request->query('filter', 'year');
            
            if ($filter === 'month') {
                $rawData = DB::table('orders')->selectRaw('DAY(order_date) as period, SUM(total_amount) as total')->where('status', '!=', 'cancelled')->whereMonth('order_date', date('m'))->whereYear('order_date', date('Y'))->groupBy('period')->get();
                $chartLabels = range(1, 31);
                $chartData = array_fill(0, 31, 0);
                foreach ($rawData as $sale) { $chartData[$sale->period - 1] = (float) $sale->total; }
            } else {
                $rawData = DB::table('orders')->selectRaw('MONTH(order_date) as period, SUM(total_amount) as total')->where('status', '!=', 'cancelled')->whereYear('order_date', date('Y'))->groupBy('period')->get();
                $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $chartData = array_fill(0, 12, 0);
                foreach ($rawData as $sale) { $chartData[$sale->period - 1] = (float) $sale->total; }
            }

            $statusCounts = DB::table('orders')->select('status', DB::raw('COUNT(*) as count'))->groupBy('status')->pluck('count', 'status')->toArray();
            $statusPercentages = [];
            if ($totalOrders > 0) {
                foreach ($statusCounts as $status => $count) {
                    $statusPercentages[$status] = round(($count / $totalOrders) * 100);
                }
            }

            return view('dashboard', compact('totalSales', 'totalOrders', 'totalCustomers', 'lowStock', 'topCustomer', 'greeting', 'currentDate', 'chartLabels', 'chartData', 'filter', 'statusCounts', 'statusPercentages'));
        });
        
        Route::get('/reports', function (Illuminate\Http\Request $request) {
            $page = $request->query('page', 1);
            $perPage = 10;
            $offset = ($page - 1) * $perPage;

            $query = DB::table('products as p')
                ->join('order_items as oi', 'p.id', '=', 'oi.product_id')
                ->join('orders as o', 'oi.order_id', '=', 'o.id')
                ->select('p.id as product_id', 'p.name as product_name', DB::raw('SUM(oi.quantity) as total_sold'), DB::raw('SUM(oi.quantity * p.price) as total_revenue'));

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereDate('o.order_date', '>=', $request->start_date)->whereDate('o.order_date', '<=', $request->end_date);
            }

            $topProductsRaw = $query->groupBy('p.id', 'p.name')->orderByDesc('total_sold')->get();
            $totalProducts = $topProductsRaw->count();
            
            $topProducts = new \Illuminate\Pagination\LengthAwarePaginator(
                $topProductsRaw->slice($offset, $perPage)->values(), 
                $totalProducts, $perPage, $page, 
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('reports', compact('topProducts'));
        });

        Route::get('/sales', function (Illuminate\Http\Request $request) {
            $query = DB::table('vw_sales_summary')->where('status', 'delivered');
            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('customer_name', 'like', '%' . $request->search . '%')->orWhere('order_id', 'like', '%' . $request->search . '%');
                });
            }
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereDate('order_date', '>=', $request->start_date)->whereDate('order_date', '<=', $request->end_date);
            }
            $sales = $query->orderBy('order_date', 'desc')->paginate(10)->appends($request->all()); 
            return view('sales', compact('sales'));
        });

        // --- FIXED ROUTE: Searching by Name instead of ID ---
        Route::get('/customers/history/{name}', function ($name) {
            $customer = DB::table('customers')->where('name', $name)->first();
            if (!$customer) { abort(404, 'Customer not found'); }

            $orders = DB::table('vw_sales_summary')
                ->where('customer_name', $customer->name)
                ->orderBy('order_date', 'desc')
                ->paginate(15);

            return view('customer_history', compact('customer', 'orders'));
        })->name('customers.history');
        // ----------------------------------------------------

        Route::get('/inventory', function (Illuminate\Http\Request $request) {
            $query = DB::table('products')->whereNull('deleted_at');
            if ($request->filled('search')) { $query->where('name', 'like', '%' . $request->search . '%'); }
            $products = $query->orderBy('stock_quantity', 'asc')->paginate(15)->appends($request->all());
            return view('inventory', compact('products'));
        });
        
        Route::get('/products/create', [ProductController::class, 'create']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::post('/products/{id}/archive', [ProductController::class, 'archive']);
        Route::post('/products/{id}/restore', [ProductController::class, 'restore']);

        Route::get('/users', function () { $users = DB::table('users')->paginate(10); return view('users', compact('users')); }); 
        Route::get('/users/create', function () { return view('users.create'); });
        Route::post('/users', function (Illuminate\Http\Request $request) {
            $request->validate(['name' => 'required|string|max:255', 'email' => 'required|string|email|max:255|unique:users', 'password' => 'required|string|min:6']);
            DB::table('users')->insert(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => 'clerk', 'created_at' => now(), 'updated_at' => now()]);
            return redirect('/users')->with('success', 'New staff account created successfully!');
        });

        Route::post('/notifications/read', function () {
            DB::table('user_notifications')->update(['is_read' => true]);
            return back();
        });
    });

    // ========== SHARED (ADMIN & CLERK) ==========
    Route::get('/products', [ProductController::class, 'index']);
    
    Route::get('/orders', function (Illuminate\Http\Request $request) {
        $query = DB::table('vw_sales_summary');
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('order_id', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status); 
        }
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('order_date', '>=', $request->start_date)
                  ->whereDate('order_date', '<=', $request->end_date);
        }

        $orders = $query->orderBy('order_date', 'desc')->paginate(10)->appends($request->all());
        return view('orders', compact('orders'));
    });

    Route::get('/orders/create', [OrderController::class, 'pos']); 
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    
    Route::get('/payments', function (Illuminate\Http\Request $request) {
        $query = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->select('payments.*', 'orders.id as order_id', 'customers.name as customer_name');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('customers.name', 'like', '%' . $request->search . '%')
                  ->orWhere('orders.id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('payments.payment_date', '>=', $request->start_date)
                  ->whereDate('payments.payment_date', '<=', $request->end_date);
        }

        $payments = $query->orderBy('payments.payment_date', 'desc')->paginate(10)->appends($request->all()); 
        return view('payments', compact('payments'));
    });

    Route::get('/returns', function (Illuminate\Http\Request $request) {
        $query = DB::table('vw_sales_summary')->where('status', 'cancelled');
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('order_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('order_date', '>=', $request->start_date)
                  ->whereDate('order_date', '<=', $request->end_date);
        }

        $returns = $query->orderBy('order_date', 'desc')->paginate(10)->appends($request->all()); 
        return view('returns', compact('returns'));
    });

    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/create', [CustomerController::class, 'create']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit']);
    Route::put('/customers/{id}', [CustomerController::class, 'update']);

    // ========== CLERK ONLY ==========
    Route::middleware(['role:clerk'])->group(function () {
        Route::post('/pos/checkout', [OrderController::class, 'posCheckout']);
        Route::post('/orders/{id}/pay', [OrderController::class, 'pay']);
        Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
    });
});