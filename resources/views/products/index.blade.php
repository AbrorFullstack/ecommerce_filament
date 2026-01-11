@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <h3 class="mb-4">Daftar Produk</h3>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-3">
                <div class="card h-100">

                    {{-- IMAGE --}}
                    @if ($product->image)
                        <img 
                            src="{{ asset('storage/' . $product->image) }}" 
                            class="card-img-top"
                            alt="{{ $product->name }}"
                            style="height: 200px; object-fit: cover;"
                        >
                    @else
                        <img 
                            src="https://via.placeholder.com/300x200?text=No+Image"
                            class="card-img-top"
                            alt="No Image"
                        >
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">
                            {{ $product->name }}
                        </h5>

                        <p class="card-text">
                            Harga: Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <small class="text-muted">
                            Kategori: {{ $product->category->name ?? '-' }}
                        </small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
