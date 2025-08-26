@extends('layouts.app')
@section('content')

<main class="pt-90">
    <div class="custom-product-detail-wrapper">
      <nav class="custom-breadcrumb" style="margin-top: 1rem;">
        <span>Categories</span>
        <span>&gt;</span>
        <a href="#">{{ $product->category->name }}</a>
        <span>&gt;</span>
        <a href="#">{{ $product->name }}</a>
        <span>&gt;</span>
        <a href="#">{{ $product->reference }}</a>
      </nav>
    <section class="custom-product-detail-section">
        <div class="custom-product-detail">
          <div class="custom-product-image">
            <img src="{{ asset('uploads/products') }}/{{ $product->image }}" alt="{{ $product->name }}" />
       </div>
          <div class="custom-product-info">
            <h2 class="custom-product-title">{{ $product->name }}</h2>
            <div class="custom-product-ref">Référence : <b>{{ $product->reference }}</b></div>
            <div class="custom-product-desc">{{ $product->short_description }}</div>
            <div class="custom-product-features">
              <b>Highlight Features</b>
              <ul>
                {!! $product->description !!}
              </ul>
            </div>
            <div class="custom-product-buttons">
              <button class="custom-btn-outline">Fish Technique</button>
              <button class="custom-btn-solid">Demande Devis</button>
            </div>
          </div>
        </div>
        <div class="custom-product-thumbnails-wrapper" style="display: flex; align-items: center;">
          <button class="custom-thumb-arrow custom-thumb-arrow-left" aria-label="Previous thumbnails" type="button" style="background: none; border: none; cursor: pointer;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <div class="custom-product-thumbnails" style="overflow-x: auto; display: flex; flex-wrap: nowrap; gap: 10px; margin-top: 16px; scroll-behavior: smooth; max-width: 80vw;">
            @foreach(explode(',', $product->images) as $img)
              @if(trim($img) !== '')
                <div class="custom-thumb">
                  <img src="{{ asset('uploads/products/gallery') }}/{{ trim($img) }}" alt="{{ $product->name }}">
                </div>
              @endif
            @endforeach
          </div>
          <button class="custom-thumb-arrow custom-thumb-arrow-right" aria-label="Next thumbnails" type="button" style="background: none; border: none; cursor: pointer;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
    </section>

    <div style="background: #F7F9FA; width: 100%; height: 32px;"></div>

    <div class="custom-tabs-section">
      <nav class="custom-tabs-navbar">
        <ul class="custom-tabs-list">
          <li class="custom-tab-item active" data-target="specification">Key Specification</li>
          <li class="custom-tab-item" data-target="features">Features</li>
          <li class="custom-tab-item" data-target="resources">Resources</li>
          <li class="custom-tab-item" data-target="faq">FAQ</li>
        </ul>
        <button class="custom-tabs-btn">Demande Devis</button>
      </nav>
      <section id="specification" class="custom-tabs-content">
        <h3 class="custom-tabs-title">Key Specification</h3>
        <hr class="custom-tabs-divider" />
        @php
          $specifications = $product->getSpecificationsArray();
          // If no parsed specifications, try to read and parse the file directly

          if (empty($specifications) && $product->specifications_file) {
            $filePath = public_path('uploads/products/specifications/' . $product->specifications_file);
            if (file_exists($filePath)) {
              $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
              $specifications = [];
              foreach ($lines as $line) {
                $line = trim($line);
                if (strpos($line, ':') !== false) {
                  [$property, $value] = explode(':', $line, 2);
                  $specifications[] = ['property' => trim($property), 'value' => trim($value)];
                } elseif (strpos($line, '=') !== false) {
                  [$property, $value] = explode('=', $line, 2);
                  $specifications[] = ['property' => trim($property), 'value' => trim($value)];
                }
              }
            }
          }
        @endphp

        @php
            // Try to parse ASCII table if present
            $asciiTable = [];
            $headers = [];
            if (isset($lines) && count($lines) > 2 && strpos($lines[0], '+') === 0 && strpos($lines[1], '|') === 0) {
                // Find header row (first | ... | line)
                $headerLine = null;
                foreach ($lines as $line) {
                    if (strpos($line, '|') === 0) {
                        $headerLine = $line;
                        break;
                    }
                }
                if ($headerLine) {
                    $headers = array_map('trim', array_filter(explode('|', $headerLine)));
                    // Find data rows (skip header and +---+ lines)
                    foreach ($lines as $line) {
                        if (strpos($line, '|') === 0 && $line !== $headerLine) {
                            $row = array_map('trim', array_filter(explode('|', $line)));
                            if (count($row) === count($headers)) {
                                $asciiTable[] = $row;
                            }
                        }
                    }
                }
            }
        @endphp

        @if(!empty($asciiTable))
            <table class="custom-tabs-table">
                <thead>
                    <tr>
                        @foreach($headers as $header)
                            <th class="custom-tabs-cell custom-tabs-cell-bold">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($asciiTable as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td class="custom-tabs-cell">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif(!empty($specifications))
            <table class="custom-tabs-table">
                <thead>
                    <tr class="custom-tabs-row custom-tabs-row-header">
                        <th class="custom-tabs-cell custom-tabs-cell-bold">Property</th>
                        <th class="custom-tabs-cell custom-tabs-cell-center custom-tabs-cell-bold">Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($specifications as $spec)
                        <tr class="custom-tabs-row">
                            <td class="custom-tabs-cell">{{ $spec['property'] }}</td>
                            <td class="custom-tabs-cell custom-tabs-cell-center">{{ $spec['value'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="custom-tabs-no-specs">
                <p>No specifications available for this product.</p>
                @if($product->specifications_file)
                    <p><small>Specifications file: {{ $product->specifications_file }}</small></p>
                @endif
            </div>
        @endif
      </section>

      <section id="features" class="custom-tabs-features">
        <h3 class="custom-tabs-title">Features</h3>
        <hr class="custom-tabs-divider" />
        @if($product->features_images)
          @foreach(explode(',', $product->features_images) as $img)
            @if(trim($img) !== '')
              <img src="{{ asset('uploads/products/features') }}/{{ trim($img) }}" alt="Feature {{ $loop->iteration }}">
            @endif
          @endforeach
        @else
          <p>No features images available for this product.</p>
        @endif
      </section>

      <div class="custom-tabs-title-wrapper" style=" padding: 0 16px;">
        <h3 class="custom-tabs-title">Resources</h3>
        <hr class="custom-tabs-divider" />
      </div>
      <section id="resources" class="custom-tabs-resources">
        <div class="custom-resource-row">
          <span class="custom-resource-label">Datasheet</span>
          @if($product->datasheet_file)
            <a href="{{ route('products.download', ['product' => $product->id, 'type' => 'datasheet']) }}" class="custom-resource-btn">Download</a>
          @else
            <button class="custom-resource-btn" disabled>No file</button>
          @endif
        </div>
        <div class="custom-resource-row">
          <span class="custom-resource-label">Manual</span>
          @if($product->manual_file)
            <a href="{{ route('products.download', ['product' => $product->id, 'type' => 'manual']) }}" class="custom-resource-btn">Download</a>
          @else
            <button class="custom-resource-btn" disabled>No file</button>
          @endif
        </div>
        <div class="custom-resource-row">
          <span class="custom-resource-label">Certificates</span>
          @if($product->certificates_file)
            <a href="{{ route('products.download', ['product' => $product->id, 'type' => 'certificates']) }}" class="custom-resource-btn">Download</a>
          @else
            <button class="custom-resource-btn" disabled>No file</button>
          @endif
        </div>
        <div class="custom-resource-row">
          <span class="custom-resource-label">Images</span>
          @if($product->images_zip_file)
            <a href="{{ route('products.download', ['product' => $product->id, 'type' => 'images']) }}" class="custom-resource-btn">Download</a>
          @else
            <button class="custom-resource-btn" disabled>No file</button>
          @endif
        </div>
      </section>

      <div class="custom-tabs-title-wrapper" style=" padding: 0 16px;">
        <h3 class="custom-tabs-title">FAQs</h3>
        <hr class="custom-tabs-divider" />
      </div>

      <section id="faq" class="custom-tabs-faq" style="  padding: 0 16px;">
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
      </section>


    </div>
    </div>
  </main>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
      const thumbs = Array.from(document.querySelectorAll('.custom-thumb'));
      const leftArrow = document.querySelector('.custom-thumb-arrow-left');
      const rightArrow = document.querySelector('.custom-thumb-arrow-right');
      const visibleCount = 7;
      let currentIndex = 0;

      function updateSlider() {
        thumbs.forEach((thumb, idx) => {
          if (idx >= currentIndex && idx < currentIndex + visibleCount) {
            thumb.style.display = '';
          } else {
            thumb.style.display = 'none';
          }
        });
        leftArrow.style.visibility = currentIndex === 0 ? 'hidden' : 'visible';
        rightArrow.style.visibility = (currentIndex + visibleCount >= thumbs.length) ? 'hidden' : 'visible';
      }

      leftArrow.addEventListener('click', function () {
        if (currentIndex > 0) {
          currentIndex -= 1;
          if (currentIndex < 0) currentIndex = 0;
          updateSlider();
        }
      });

      rightArrow.addEventListener('click', function () {
        if (currentIndex + visibleCount < thumbs.length) {
          currentIndex += 1;
          updateSlider();
        }
      });

      // Initialize
      updateSlider();
    });



    
// Scrollspy and smooth scroll for custom tabs
(function() {
  const tabItems = document.querySelectorAll('.custom-tab-item');
  const sections = {
    specification: document.getElementById('specification'),
    features: document.getElementById('features'),
    resources: document.getElementById('resources'),
    faq: document.getElementById('faq')
  };

  // Click: smooth scroll to section
  tabItems.forEach(tab => {
    tab.addEventListener('click', function (e) {
      e.preventDefault();
      const targetId = tab.getAttribute('data-target');
      const section = sections[targetId];
      if (section) {
        window.scrollTo({
          top: section.getBoundingClientRect().top + window.scrollY - 100, // adjust offset for sticky nav
          behavior: 'smooth'
        });
      }
    });
  });

  // Scrollspy: highlight tab for section in view
  function onScroll() {
    let current = null;
    const scrollPos = window.scrollY + 120; // adjust for sticky nav
    for (const [id, section] of Object.entries(sections)) {
      if (section.offsetTop <= scrollPos) {
        current = id;
      }
    }
    tabItems.forEach(tab => {
      if (tab.getAttribute('data-target') === current) {
        tab.classList.add('active');
      } else {
        tab.classList.remove('active');
      }
    });
  }

  window.addEventListener('scroll', onScroll);
  onScroll(); // initialize
})();

document.addEventListener('DOMContentLoaded', function() {
  const thumbnails = document.querySelector('.custom-product-thumbnails');
  const leftArrow = document.querySelector('.custom-thumb-arrow-left');
  const rightArrow = document.querySelector('.custom-thumb-arrow-right');
  if (thumbnails && leftArrow && rightArrow) {
    leftArrow.addEventListener('click', function() {
      thumbnails.scrollBy({ left: -120, behavior: 'smooth' });
    });
    rightArrow.addEventListener('click', function() {
      thumbnails.scrollBy({ left: 120, behavior: 'smooth' });
    });
  }
});


  </script>
  @endpush