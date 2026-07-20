@php
    // Safely default to empty collection and 0 if variables are missing
    $categories = $categories ?? collect();
    $totalProducts = $totalProducts ?? 0;
@endphp

<!-- FILTER BAR -->
<div class="filter-bar">
    <button class="fcat on" onclick="filterCat(this,'all')">All</button>
    @foreach($categories as $category)
        <button class="fcat" onclick="filterCat(this,'{{ $category->data_cats }}')">{{ $category->name }}</button>
    @endforeach
</div>

<!-- BODY -->
<div class="shop-body">
    <div class="products-area" id="productsArea">
        
        <!-- Area Top: Count & Sort -->
        <div class="area-top">
            <div class="area-count" id="countLabel">Showing <strong>{{ $totalProducts }}</strong> setups</div>
            <select class="sort-select" onchange="sortProducts(this.value)">
                <option value="default">Sort: Featured</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
            </select>
        </div>

        <!-- Dynamic Categories & Products Loop -->
        @foreach($categories as $category)
            @if($category->products->count() > 0)
            <div class="section-block reveal" data-cats="{{ $category->data_cats }}">
                <div class="section-heading">
                    <span class="sec-name">{{ $category->name }}</span>
                    <a href="javascript:void(0)" class="sec-link">View All →</a>
                </div>
                
                <div class="product-grid">
                    @foreach($category->products as $product)
                        <div class="pcard reveal" data-cat="{{ $category->data_cats }}" data-price="{{ $product->price }}">
                            <div class="pcard-img">
                                <img loading="lazy" src="{{ $product->image_url ?? asset('assets/images/placeholder.jpg') }}" alt="{{ $product->name }}">
                                
                                @if($product->badge)
                                    <span class="pbadge {{ $product->badge }}">
                                        {{ $product->badge_text ?? ucfirst($product->badge) }}
                                    </span>
                                @endif

                                <div class="pcard-actions">
                                    <button class="pact-btn" title="Wishlist">♡</button>
                                    <button class="pact-btn" onclick="waProduct('{{ addslashes($product->name) }}')" title="WhatsApp">💬</button>
                                </div>
                            </div>
                            
                            <div class="pcard-body">
                                <div class="pcard-name">{{ $product->name }}</div>
                                
                                @if($product->description)
                                    <ul class="pcard-includes">
                                        @foreach(explode("\n", $product->description) as $line)
                                            @if(trim($line))
                                                <li>{{ trim($line) }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="pcard-footer">
                                    <div class="pcard-price">₹{{ number_format($product->price, 0) }}</div>
                                    <button class="pcard-wa" onclick="waProduct('{{ addslashes($product->name) }}')">Book Now</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

    </div>
</div>