<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use DB;

class ProductOrderReportExport implements FromArray, WithEvents {
    protected $start; protected $end;
    public function __construct($start,$end){ $this->start=$start; $this->end=$end; }

    public function array(): array {
        $totalOrders = DB::table('orders')->whereBetween('order_date', [$this->start, $this->end])->count();
        $totalRevenue = DB::table('orders')->whereBetween('order_date', [$this->start, $this->end])->sum('total_amount');
        $avgOrderValue = $totalOrders ? round($totalRevenue / $totalOrders, 2) : 0;

        $topProducts = DB::table('order_items')
            ->join('orders','orders.id','order_items.order_id')
            ->join('products','products.id','order_items.product_id')
            ->whereBetween('orders.order_date', [$this->start, $this->end])
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('products.name')
            ->orderByDesc('total_qty')
            ->limit(3)->get();

        $rows=[];
        $rows[]=['Product Order Summary Report'];
        $rows[]=["Date Range:", "{$this->start} to {$this->end}"];
        $rows[]=["Total Orders",$totalOrders];
        $rows[]=["Total Revenue",$totalRevenue];
        $rows[]=["Average Order Value",$avgOrderValue];
        $rows[]=[];
        $rows[]=['Top 3 Products','Quantity'];
        foreach($topProducts as $p) $rows[] = [$p->name, $p->total_qty];
        $rows[]=[];
        $rows[]=['Order Date','Customer','State','Category','Product','Quantity','Unit Price','Subtotal'];

        $detailRows = DB::table('order_items')
            ->join('orders','order_items.order_id','=','orders.id')
            ->join('products','order_items.product_id','=','products.id')
            ->join('categories','products.category_id','=','categories.id')
            ->join('customers','orders.customer_id','=','customers.id')
            ->whereBetween('orders.order_date', [$this->start, $this->end])
            ->select('orders.order_date','customers.name as customer','customers.state','categories.name as category','products.name as product','order_items.quantity','order_items.unit_price', DB::raw('order_items.quantity * order_items.unit_price as subtotal'))
            ->orderBy('orders.order_date','desc')->get();

        foreach($detailRows as $dr){
            $rows[] = [$dr->order_date,$dr->customer,$dr->state,$dr->category,$dr->product,$dr->quantity,$dr->unit_price,$dr->subtotal];
        }
        return $rows;
    }

    public function registerEvents(): array {
        return [
            AfterSheet::class => function(AfterSheet $event){
                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:H1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A3:A5')->getFont()->setBold(true);
                $headerRow = 11;
                $sheet->getStyle("A{$headerRow}:H{$headerRow}")->getFont()->setBold(true);
                foreach(range('A','H') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A{$headerRow}:H{$highestRow}")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            }
        ];
    }
}
