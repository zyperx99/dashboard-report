<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\ProductOrderReportExport;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class ReportController extends Controller {

    public function index(Request $request) 
    {
        $end = $request->query('end') ? Carbon::parse($request->query('end'))->endOfDay() : Carbon::now()->endOfDay();
        $start = $request->query('start') ? Carbon::parse($request->query('start'))->startOfDay() : Carbon::now()->subDays(29)->startOfDay();

        $totalOrders = Order::whereBetween('order_date', [$start->toDateString(), $end->toDateString()])->count();
        $totalRevenue = Order::whereBetween('order_date', [$start->toDateString(), $end->toDateString()])->sum('total_amount');
        $avgOrderValue = $totalOrders ? round($totalRevenue / $totalOrders, 2) : 0;

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function($q) use ($start,$end){
                $q->whereBetween('order_date', [$start->toDateString(), $end->toDateString()]);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->limit(3)
            ->get();

        $detailed = DB::table('order_items')
            ->join('orders','order_items.order_id','=','orders.id')
            ->join('products','order_items.product_id','=','products.id')
            ->join('categories','products.category_id','=','categories.id')
            ->join('customers','orders.customer_id','=','customers.id')
            ->whereBetween('orders.order_date', [$start->toDateString(), $end->toDateString()])
            ->select(
                'orders.order_date',
                'customers.name as customer_name',
                'customers.state as customer_state',
                'categories.name as category_name',
                'products.name as product_name',
                'order_items.quantity',
                'order_items.unit_price',
                DB::raw('(order_items.quantity * order_items.unit_price) as subtotal'),
                'orders.id as order_id'
            )
            ->orderBy('orders.order_date','desc')
            ->paginate(25);

        if ($request->query('export') === 'excel') {
            return Excel::download(new ProductOrderReportExport($start->toDateString(), $end->toDateString()), 'product_order_report_'.$start->toDateString().'_'.$end->toDateString().'.xlsx');
        }

        return view('report.index', compact('totalOrders','totalRevenue','topProducts','avgOrderValue','detailed','start','end'));
    }
}