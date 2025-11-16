@extends('maindesign')

@section('all_products')
        <section class="shop_section layout_padding">
            <div class="container">
        <div class="heading_container heading_center" style="margin-top: -80px; padding-top: 0;">
            <h2>
            All Products
            </h2>
        </div>
        </div>
      <div class="row">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{route('product_details',$product->id)}}">
              <div class="img-box">
                <img src="{{ asset('products/' .$product->product_image)}}" alt="">
              </div>
              <div class="detail-box">
                <h6>
                  {{$product->product_title}}
                </h6>
                  <span>
                    ₱{{$product->product_price}}
                  </span>
                </h6>
              </div>
              <div class="new">
                <span>
                  New
                </span>
              </div>
            </a>
            <!-- Add to Cart Button -->
            <a href="{{ route('add_to_cart', $product->id) }}" style="background: #2a5885; color: white; border: none; padding: 2px 10px; font-size: 16px; border-radius: 4px; cursor: pointer;">
                Add to Cart
                    </a>
          </div>
        </div>
        @endforeach
      </div>
      </div>
    </div>
  </section>
  @endsection
