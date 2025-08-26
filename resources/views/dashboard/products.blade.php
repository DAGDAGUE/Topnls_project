@extends('layouts.app')
@section('content')
<main class="about-main pt-90">
    <div class="container">
     <nav class="custom-breadcrumb" style="margin-top: 2rem; display: flex; align-items: center; justify-content: space-between; gap: 2rem;">
       <div>
         <span>Categories</span>
         <span>&gt;</span>
         <a href="#">{{ $category->name }}</a>
       </div>
       <form class="breadcrumb-search-form" action="#" method="get">
         <div class="breadcrumb-search-input-wrapper">
           <input type="text" name="search" class="breadcrumb-search-input" placeholder="Search products..." />
           <button type="submit" class="breadcrumb-search-btn" aria-label="Search">
             <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
               <use href="#icon_search" />
             </svg>
           </button>
         </div>
       </form>
     </nav>
 
     <div class="row-products">
        @foreach($products as $product)
        <div class="modern-product-card">
            <img src="{{ asset('uploads/products/') }}/{{ $product->image }}" alt="{{ $product->name }}" class="modern-product-card__img">
            <div class="modern-product-card__body">
                <h4 class="modern-product-card__title">{{ $product->name }}</h4>
                <a href="{{ route('dashboard.product_details', ['brand_slug' => $brand->slug, 'product_slug' => $product->slug]) }}" class="modern-product-card__desc"> View > </a>
            </div>
        </div>
        @endforeach
     </div>
 
    </div>
  </main>
@endsection