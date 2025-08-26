@extends('layouts.app')
@section('content')
    
<main>  
    <section class="swiper-container js-swiper-slider swiper-number-pagination slideshow" data-settings='{
        "autoplay": {
          "delay": 5000
        },
        "slidesPerView": 1,
        "effect": "fade",
        "loop": true
      }'>
      <div class="swiper-wrapper">
        @foreach($slides as $slide)
          <div class="swiper-slide">
            <img loading="lazy" src="{{ asset('uploads/slides/' . $slide->image) }}"
                 alt="Slide Image"
                 class="slideshow-character__img" />
          </div>
        @endforeach
      </div>

    </section>


      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

      @if(isset($brand) && isset($categories) && isset($products))
      <section class="hot-deals container py-5" style="background:#fff;  margin-top:3rem; margin-bottom:3rem; ">
        <style>
          .hot-deals-product-img {
            max-width: 150px;
            max-height: 150px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto 10px auto;
          }
        </style>
        @foreach($categories as $category)
        <div class="hot-deals-header text-center mb-4">
          <h1 class="hot-deals-title">{{ $category->name }}</h1>
          <div class="hot-deals-subtitle">{{ $category->tagline }}</div>
        </div>
        <div class="hot-deals-main mb-5">
          <div class="hot-deals-image-box">
            <div class="hot-deals-image-wrapper">
              <img src="{{ asset('uploads/categories') }}/{{ $category->image }}" alt="Patch Panel" class="hot-deals-image">
            </div>
            <div class="hot-deals-gradient"></div>
          </div>
          <div class="hot-deals-info-box">
            <h2 class="hot-deals-headline">{{ $category->name }}</h2>
            <p class="hot-deals-desc">{{ $category->description }}</p>
            <a href="{{ route('dashboard.products', ['brand_slug' => $brand->slug, 'category_slug' => $category->slug]) }}" class="hot-deals-btn">VIEW ALL <span class="hot-deals-btn-arrow">&#8594;</span></a>
          </div>
        </div>
        <div class="hot-deals-slider-row">
          @foreach($products->where('category_id', $category->id) as $product)
          <div class="hot-deals-product-card ">
            <img src="{{ asset('uploads/products')}}/{{$product->image}}" alt="{{ $product->name }}" class="hot-deals-product-img">
            <div class="hot-deals-product-name">{{ $product->name }}</div>
            <div class="hot-deals-product-model">{{ $product->slug }}</div>
            <a href="{{ route('dashboard.product_details', ['brand_slug' => $brand->slug, 'product_slug' => $product->slug]) }}" class="hot-deals-product-btn"><span>&#8594;</span></a>
          </div>
          @endforeach
        </div>
        <div class="hot-deals-slider-nav">
          <button class="hot-deals-arrow" id="hot-deals-prev">&#8592;</button>
          <button class="hot-deals-arrow" id="hot-deals-next">&#8594;</button>
        </div>
        <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>
        @endforeach

      </section>
    @endif

      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

       
      <section class="contact-us container">
        <div class="contact-modern-row">
          <div class="contact-map-col">
            <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d2621.033728490201!2d-9.5709722!3d30.40925000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzDCsDI0JzMzLjMiTiA5wrAzNCcxNS41Ilc!5e1!3m2!1sfr!2sma!4v1751812343853!5m2!1sfr!2sma" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <div class="contact-form-col">
            <form name="contact-us-form" class="contact-us__form needs-validation" novalidate method="POST">
              <h3 class="section-title text-center mb-3 pb-xl-2 mb-xl-4">Get In Touch</h3>
              <div class="form-floating my-4">
                <input type="text" class="form-control" name="name" placeholder="Name *" required>
                <label for="contact_us_name">Name *</label>
                <span class="text-danger"></span>
              </div>
              <div class="form-floating my-4">
                <input type="text" class="form-control" name="phone" placeholder="Phone *" required>
                <label for="contact_us_phone">Phone *</label>
                <span class="text-danger"></span>
              </div>
              <div class="form-floating my-4">
                <input type="email" class="form-control" name="email" placeholder="Email address *" required>
                <label for="contact_us_email">Email address *</label>
                <span class="text-danger"></span>
              </div>
              <div class="my-4">
                <textarea class="form-control form-control_gray" name="comment" placeholder="Your Message" cols="30" rows="8" required></textarea>
                <span class="text-danger"></span>
              </div>
              <div class="my-4">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </section>

    <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

    <div class="faq-container">
      <div class="faq-title">Frequently Asked Questions</div>
  
      <div class="faq">
        <div class="faq-question">What is your return policy?</div>
        <div class="faq-answer">
          We offer a 30-day return policy on all products. Simply contact our support team and we'll guide you through the process.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">Do you offer international shipping?</div>
        <div class="faq-answer">
          Yes! We ship worldwide with fast and tracked delivery. Shipping times vary depending on your location.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">Can I change or cancel my order?</div>
        <div class="faq-answer">
          Orders can be modified or canceled within 12 hours of purchase. Please reach out to our support team as soon as possible.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">How can I contact customer support?</div>
        <div class="faq-answer">
          You can contact us via email, chat, or our support ticket system available on the Contact Us page.
        </div>
      </div>
    </div>
    
  </main>
@endsection 