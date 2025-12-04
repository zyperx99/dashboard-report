@extends('layouts.app')

@section('title', 'Product Order Summary')

@section('content')
<div class="row mb-3">
  <div class="col">
    <h4 class="mb-0">Product Order Summary</h4>
  </div>
  <div class="col-auto">
    <form class="form-inline" method="get" action="{{ route('report.index') }}">
      <div class="form-group mr-2">
        <input type="date" name="start" class="form-control form-control-sm" value="{{ $start->toDateString() }}">
      </div>
      <div class="form-group mr-2">
        <input type="date" name="end" class="form-control form-control-sm" value="{{ $end->toDateString() }}">
      </div>
      <br>
      <button class="btn btn-primary btn-sm mr-2">Filter</button>
      <a class="btn btn-success btn-sm" href="{{ route('report.index', ['start'=>$start->toDateString(),'end'=>$end->toDateString(),'export'=>'excel']) }}">Download Excel</a>
    </form>
  </div>
</div>

<div class="row top-cards mb-3">
  <div class="col-md-3">
    <div class="card card-stats">
      <div class="card-body">
        <small class="text-muted">Total Orders</small>
        <div class="h5 mb-0">{{ $totalOrders }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-stats">
      <div class="card-body">
        <small class="text-muted">Total Revenue</small>
        <div class="h5 mb-0">RM {{ number_format($totalRevenue,2) }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-stats">
      <div class="card-body">
        <small class="text-muted">Avg Order Value</small>
        <div class="h5 mb-0">RM {{ number_format($avgOrderValue,2) }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-stats">
      <div class="card-body">
        <small class="text-muted">Top Products</small>
        <ul class="mb-0 pl-3">
          @foreach($topProducts as $tp)
            <li class="small">{{ $tp->product->name ?? '-' }} ({{ $tp->total_qty }})</li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
        <table id="reportTable" class="table table-striped table-hover table-bordered" style="width:100%">
            <thead class="thead-light">
            <tr>
                <th>Order Date</th>
                <th>Customer</th>
                <th>State</th>
                <th>Category</th>
                <th>Product</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit</th>
                <th class="text-right">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @foreach($detailed as $row)
            <tr>
                <td>{{ \Carbon\Carbon::parse($row->order_date)->format('Y-m-d') }}</td>
                <td>{{ $row->customer_name }}</td>
                <td>{{ $row->customer_state }}</td>
                <td>{{ $row->category_name }}</td>
                <td class="truncate" title="{{ $row->product_name }}">{{ $row->product_name }}</td>
                <td class="text-right">{{ $row->quantity }}</td>
                <td class="text-right">RM {{ number_format($row->unit_price,2) }}</td>
                <td class="text-right">RM {{ number_format($row->subtotal,2) }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
  </div>

  <div class="card-footer">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        {{ $detailed->appends(request()->query())->links() }}
      </div>
      <div class="text-muted small">
        Showing {{ $detailed->firstItem() }} to {{ $detailed->lastItem() }} of {{ $detailed->total() }} results
      </div>
    </div>
  </div>
</div>
@endsection
