@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Wholesale Marketplace</h4>
            <p class="text-muted mb-0">Browse products and place wholesale orders</p>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('wholesale.index') }}">
                <div class="form-row">
                    <div class="col-md-6 mb-2">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search products..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Search
                        </button>
                        <a href="{{ route('wholesale.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($products->count() === 0)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fa fa-box fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">No products available yet.</p>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($products as $product)
            <div class="col-md-6 col-lg-4 col-xl-3 mb-3">
                <div class="card h-100">
                    @if($product->image)
                        <img src="{{ $product->image }}"
                             alt="{{ $product->name }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2">{{ $product->name }}</h5>
                        <div class="mb-2 text-muted" style="font-size: 0.875rem;">
                            {{ optional($product->category)->name }} /
                            {{ optional($product->subcategory)->name }}
                        </div>
                        <p class="card-text text-muted" style="font-size: 0.875rem;min-height:40px;">
                            {{ \Illuminate\Support\Str::limit($product->description, 80) }}
                        </p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <strong>${{ number_format($product->price, 2) }}</strong>
                            <form method="POST" action="{{ route('wholesale.order') }}" class="form-inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number"
                                       name="quantity"
                                       class="form-control form-control-sm mr-1"
                                       value="1"
                                       min="1"
                                       style="width:70px;">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Order
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($products->hasPages())
        <div class="mt-3">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
        @endif
    @endif
</div>
@endsection


