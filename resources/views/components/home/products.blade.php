<!-- FILTER BAR -->
<div class="filter-bar" >
  <button class="fcat on" onclick="filterCat(this,'all')">All</button>
  <button class="fcat" onclick="filterCat(this,'birthday')">Activities</button>
  <button class="fcat" onclick="filterCat(this,'anniversary')">Anniversary</button>
  <button class="fcat" onclick="filterCat(this,'baby-shower')">Baby Shower</button>
  <button class="fcat" onclick="filterCat(this,'birthday-decor')">Birthday Decor</button>
  <button class="fcat" onclick="filterCat(this,'haldi-mehndi')">Haldi & Mehndi</button>
  <button class="fcat" onclick="filterCat(this,'home-decor')">Home Decor</button>
  <button class="fcat" onclick="filterCat(this,'character')">Character</button>
  <button class="fcat" onclick="filterCat(this,'tattoo')">Tattoo Artist</button>
</div>

<!-- BODY -->
<div class="shop-body">

 

  <!-- PRODUCTS -->
  <div class="products-area" id="productsArea">
    <div class="area-top">
      <div class="area-count" id="countLabel">Showing <strong>40</strong> setups</div>
      <select class="sort-select" onchange="sortProducts(this.value)">
        <option value="default">Sort: Featured</option>
        <option value="price-asc">Price: Low to High</option>
        <option value="price-desc">Price: High to Low</option>
      </select>
    </div>

    <!-- KID'S BIRTHDAY -->
    <div class="section-block reveal" data-cats="birthday kids">
      <div class="section-heading">
        <span class="sec-name">Activities</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="birthday kids" data-price="2100">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-1.jpeg') }}" alt="Colorful Balloon Room Decoration">
            <span class="pbadge popular">Popular</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Colorful Balloon Room Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Colorful Balloon Room Decoration for Birthday</div>
            <ul class="pcard-includes">
              <li>Balloon Arch</li>
              <li>Happy Birthday Foil &amp; Age Number</li>
              <li>Two Curtain &amp; Name Letter Foil</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,100</div>
              <button class="pcard-wa" onclick="waProduct('Colorful Balloon Room Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="2799">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-2.jpeg') }}" alt="Elegant Pink Balloon Theme">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Elegant Pink Balloon Theme Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Pink Balloon Theme Birthday Decoration</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Pixel Light</li>
              <li>HBD Foil, Name Letter &amp; 2 Curtains</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,799</div>
              <button class="pcard-wa" onclick="waProduct('Elegant Pink Balloon Theme Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="1350">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-3.jpeg') }}" alt="Stylish Birthday Balloon Decoration">
            <span class="pbadge new">Best Value</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Stylish Birthday Balloon Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Stylish Birthday Balloon Decoration in Room</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Age Number</li>
              <li>Customizable balloon colors</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,350</div>
              <button class="pcard-wa" onclick="waProduct('Stylish Birthday Balloon Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="2450">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-4.jpeg') }}" alt="Purple Theme Birthday Decor">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Purple Theme Balloon Birthday Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Purple Theme Balloon Birthday Decor – Elegant &amp; Magical</div>
            <ul class="pcard-includes">
              <li>Balloon Arch, Fine Net &amp; 2 Curtains</li>
              <li>8 Photos, 3 Big Balloons &amp; 1 4D Balloon</li>
              <li>HBD + Name Letter Foils</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,450</div>
              <button class="pcard-wa" onclick="waProduct('Purple Theme Balloon Birthday Decor')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="3900">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-5.jpeg') }}" alt="Butterfly Theme Backdrop">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Butterfly Theme Backdrop Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Premium Butterfly Theme Backdrop Decoration</div>
            <ul class="pcard-includes">
              <li>Premium Butterfly Backdrop</li>
              <li>Name letter printing &amp; HBD Neon sign</li>
              <li>Props, Pumpkin, Mushroom</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,900</div>
              <button class="pcard-wa" onclick="waProduct('Butterfly Theme Backdrop Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="1499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-6.jpeg') }}" alt="6th Month Birthday Decoration">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('6th Month Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Happy 6th Month Birthday Decoration</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Fringe Foil Curtain</li>
              <li>Moon, 4 Star Foil &amp; Baby Foil</li>
              <li>Half-to-one Year Banner Tag</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,499</div>
              <button class="pcard-wa" onclick="waProduct('6th Month Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids" data-price="2250">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-7.jpeg') }}" alt="Minnie Mouse Theme">
            <span class="pbadge popular">Fan Favourite</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Minnie Mouse Theme Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Minnie Mouse Theme Birthday Decor for Kids</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Curtain</li>
              <li>Minnie Mouse Face Foil &amp; Digit Foil</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,250</div>
              <button class="pcard-wa" onclick="waProduct('Minnie Mouse Theme Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-8.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-9.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-10.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-11.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-12.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-13.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-14.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-15.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-16.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-17.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Activity/Activity-18.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- BIRTHDAY 18+ -->
    {{-- <div class="section-block reveal" data-cats="birthday premium">
      <div class="section-heading">
        <span class="sec-name">Birthday Decor For 18+</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="birthday premium" data-price="6500">
          <div class="pcard-img">
            <img loading="lazy" src="https://balloonexhibit.com/wp-content/uploads/2023/10/Golden-Happy-Birthday-Bouquet-500x500.webp" alt="Elegance Backdrop Adult Birthday">
            <span class="pbadge premium">Luxury</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Elegance Backdrop Adult Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegance Backdrop for Adult Birthday</div>
            <ul class="pcard-includes">
              <li>Classy &amp; luxury design</li>
              <li>Subtle colour combinations</li>
              <li>Instagram &amp; reel-friendly</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹6,500</div>
              <button class="pcard-wa" onclick="waProduct('Elegance Backdrop Adult Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday premium" data-price="3499">
          <div class="pcard-img">
            <img loading="lazy" src="https://balloonexhibit.com/wp-content/uploads/2025/01/Romantic-Room-decoration-for-love-Birthday--scaled-500x500.webp" alt="Romantic Room Decoration">
            <span class="pbadge popular">Romantic</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Romantic Room Decoration Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Romantic Room Decoration for Love Birthday</div>
            <ul class="pcard-includes">
              <li>Romantic ambiance setup</li>
              <li>Balloon &amp; light arrangement</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,499</div>
              <button class="pcard-wa" onclick="waProduct('Romantic Room Decoration Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday ring premium" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="https://balloonexhibit.com/wp-content/uploads/2025/01/Golden-Balloon-theme-Ring-Decoration-for-Birthday-Celebration--500x500.webp" alt="Golden Balloon Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Golden Balloon Theme Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Golden Balloon Theme Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Arch &amp; HBD Neon</li>
              <li>Number Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Golden Balloon Theme Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday ring premium" data-price="4499">
          <div class="pcard-img">
            <img loading="lazy" src="https://balloonexhibit.com/wp-content/uploads/2025/01/Premium-Balloon-Ring-Decoration-for-Birthday-Celebration--500x500.webp" alt="Premium Balloon Ring">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Premium Balloon Ring Decoration Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Premium Balloon Ring Decoration for Birthday</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; HBD Neon Sign</li>
              <li>Customizable balloon colors</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,499</div>
              <button class="pcard-wa" onclick="waProduct('Premium Balloon Ring Decoration Birthday')">Book Now</button>
            </div>
          </div>
        </div>
      </div>
    </div> --}}

    <!--Anniversary -->
    <div class="section-block reveal" data-cats="anniversary">
      <div class="section-heading">
        <span class="sec-name">Anniversary</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="anniversary" data-price="2800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-1.jpeg') }}" alt="Best Baby Shower Decoration">
            <span class="pbadge popular">Best Seller</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Best Baby Shower Decoration at Home')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Best Baby Shower Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Fine Net</li>
              <li>Baby Shower Foil &amp; Pixel Lights</li>
              <li>Printed Baby Shower Image</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,800</div>
              <button class="pcard-wa" onclick="waProduct('Best Baby Shower Decoration at Home')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary ring" data-price="4999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-2.jpeg') }}" alt="Baby Shower Teddy Ring Decor">
            <span class="pbadge new">Unique</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Baby Shower Teddy Theme Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Baby Shower Teddy Theme Balloon Ring Decor</div>
            <ul class="pcard-includes">
              <li>Round Ring &amp; a Teddy</li>
              <li>Oh Baby Neon Sign (On Rent)</li>
              <li>LED Light Age Letter</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,999</div>
              <button class="pcard-wa" onclick="waProduct('Baby Shower Teddy Theme Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary ring" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-3.jpeg') }}" alt="Baby Shower Balloon Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Baby Shower Balloon Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Baby Shower Balloon Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; Oh Baby Neon</li>
              <li>Customizable balloon colors</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Baby Shower Balloon Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary" data-price="2900">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-4.jpeg') }}" alt="Premium Baby Shower Balloon">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Premium Baby Shower Balloon Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Premium Baby Shower Balloon Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Fully customizable setup</li>
              <li>Collected after event</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,900</div>
              <button class="pcard-wa" onclick="waProduct('Premium Baby Shower Balloon Decoration')">Book Now</button>
            </div>
          </div>
        </div>
          <div class="pcard reveal" data-cat="anniversary" data-price="7000">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-5.jpeg') }}" alt="Black Sequin Panel Birthday">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Black Sequin Panel Birthday Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Black Sequin Panel Happy Birthday Decor</div>
            <ul class="pcard-includes">
              <li>Black Sequin Backdrop 7×4 ft</li>
              <li>Chrome, Latex &amp; 4D Balloons</li>
              <li>Balloon Arch + HBD Neon + Acrylic Cake Table</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,000</div>
              <button class="pcard-wa" onclick="waProduct('Black Sequin Panel Birthday Decor')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary" data-price="5999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-6.jpeg') }}" alt="Elegant Black Sequin Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Elegant Black Sequin Panel Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Black Sequin Panel Birthday Home Decor</div>
            <ul class="pcard-includes">
              <li>Gold Sequin Backdrop 7×4 ft</li>
              <li>Chrome + Latex + 4D Balloons</li>
              <li>Balloon Arch &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,999</div>
              <button class="pcard-wa" onclick="waProduct('Elegant Black Sequin Panel Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary" data-price="6999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-7.jpeg') }}" alt="Rose Gold Sequin Panel">
            <span class="pbadge popular">Trending</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('30th Birthday Rose Gold Sequin Panel')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Glamorous 30th Birthday Rose Gold Sequin Panel</div>
            <ul class="pcard-includes">
              <li>Rose Gold Sequin Backdrop 7×4 ft</li>
              <li>HBD Neon, Age Foil + Champagne Foil</li>
              <li>Acrylic Cake Table with Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹6,999</div>
              <button class="pcard-wa" onclick="waProduct('30th Birthday Rose Gold Sequin Panel')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="anniversary" data-price="8500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Anniversary/anniversary-8.jpeg') }}" alt="Gold Sequin Panel 27th Birthday">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('27th Birthday Gold Sequin Panel Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">27th Birthday Gold Sequin Panel Decor – Luxury</div>
            <ul class="pcard-includes">
              <li>Gold Sequin Backdrop 7×4 ft</li>
              <li>Chrome + 4D Balloons + Arch</li>
              <li>Light Digit Number &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹8,500</div>
              <button class="pcard-wa" onclick="waProduct('27th Birthday Gold Sequin Panel Decor')">Book Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- BALLOON RING -->
    <div class="section-block reveal" data-cats="baby-shower">
      <div class="section-heading">
        <span class="sec-name">Baby Shower</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="baby-shower" data-price="5499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-1.jpeg') }}" alt="White Golden Anniversary Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('White Golden Anniversary Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant White &amp; Golden Anniversary Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; Balloon Arch</li>
              <li>Happy Anniversary Neon</li>
              <li>Digit Number &amp; Cake Table</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,499</div>
              <button class="pcard-wa" onclick="waProduct('White Golden Anniversary Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower" data-price="3499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-2.jpeg') }}" alt="Red Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Red Balloon Ring Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Red Balloon Theme Birthday Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>2 Balloon Stands, Heart Foil &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,499</div>
              <button class="pcard-wa" onclick="waProduct('Red Balloon Ring Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower premium" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-3.jpeg') }}" alt="Birthday Balloon Ring Decor">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Birthday Balloon Ring Decor at Home')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Birthday Balloon Ring Decor at Home – Elegant</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>Light Age Number + Artificial Flower</li>
              <li>HBD Neon Sign</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Birthday Balloon Ring Decor at Home')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower" data-price="4800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-4.jpeg') }}" alt="Blue Theme Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Blue Theme Balloon Ring Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Blue Theme Balloon Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>HBD Neon Sign &amp; Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,800</div>
              <button class="pcard-wa" onclick="waProduct('Blue Theme Balloon Ring Birthday')">Book Now</button>
            </div>
          </div>
        </div>
         <div class="pcard reveal" data-cat="baby-shower" data-price="2800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-5.jpeg') }}" alt="Welcome Home Balloon Bouquet">
            <span class="pbadge popular">Warm &amp; Cheerful</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Home Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Home Balloon Bouquet | Homecoming Surprise</div>
            <ul class="pcard-includes">
              <li>Warm &amp; cheerful welcome setup</li>
              <li>Beautiful photo &amp; video moments</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,800</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Home Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower ring" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-6.jpeg') }}" alt="Welcome Baby Girl Ring Decoration">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Ring Balloon Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Neon Sign &amp; Baby Girl Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower" data-price="1899">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-7.jpeg') }}" alt="Welcome Baby Girl Bouquet">
            <span class="pbadge new">Sweet &amp; Simple</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Balloon Bouquet</div>
            <ul class="pcard-includes">
              <li>Customized Balloon Bouquet</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,899</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-8.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="baby-shower ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-9.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="baby-shower ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Baby-Shower/baby-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  

    <!-- birthday-decor -->
    <div class="section-block reveal" data-cats="birthday-decor">
      <div class="section-heading">
        <span class="sec-name">Birthday Decor</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="birthday-decor" data-price="6500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-1.jpeg') }}" alt="Gorilla birthday-decor Delhi NCR">
            <span class="pbadge sale">₹1,000 Off</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Gorilla birthday-decor Delhi NCR')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Gorilla birthday-decor for Wedding / Party – Delhi NCR</div>
            <ul class="pcard-includes">
              <li>Surprise furry entry + dance</li>
              <li>3-hour fun interaction</li>
              <li>Balloon burst, Hide &amp; Seek games</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price"><s>₹7,500</s>₹6,500</div>
              <button class="pcard-wa" onclick="waProduct('Gorilla birthday-decor Delhi NCR')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday-decor" data-price="6000">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-2.jpeg') }}" alt="Stunt Spiderman Performer">
            <span class="pbadge popular">Kids Favourite</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Professional Stunt Spiderman Performer')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Professional Stunt Spiderman Performer</div>
            <ul class="pcard-includes">
              <li>Live stunts, flips &amp; action</li>
              <li>Grand Superhero Entry</li>
              <li>Duration: 2.5 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹6,000</div>
              <button class="pcard-wa" onclick="waProduct('Professional Stunt Spiderman Performer')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday-decor" data-price="5000">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-3.jpeg') }}" alt="Wolverine Entertainer">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Wolverine Entertainer Character')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Wolverine Entertainer Character for Birthday Party</div>
            <ul class="pcard-includes">
              <li>Premium realistic costume</li>
              <li>Kid-friendly interaction &amp; stunts</li>
              <li>Duration: 1.5 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,000</div>
              <button class="pcard-wa" onclick="waProduct('Wolverine Entertainer Character')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday-decor" data-price="4500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-4.jpeg') }}" alt="Venom Entertainer">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Venom Entertainer Character')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Venom Entertainer Character for Birthday Party</div>
            <ul class="pcard-includes">
              <li>Premium Venom costume</li>
              <li>Stunt performance included</li>
              <li>Duration: 1.5 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,500</div>
              <button class="pcard-wa" onclick="waProduct('Venom Entertainer Character')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-5.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-6.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-7.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-8.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-9.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-10.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-11.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-12.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-13.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-14.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-15.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-16.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-17.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-18.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-19.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-20.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-21.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-22.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-23.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-24.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-25.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-26.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-27.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-28.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="birthday-decor" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Birthday-Decor/birthday-29.jpeg') }}" alt="Inflatable Olaf Christmas Party">
            <span class="pbadge premium">Special</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Inflatable Olaf Party')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Inflatable Olaf for Christmas / Special Occasions</div>
            <ul class="pcard-includes">
              <li>High-quality detailed costume</li>
              <li>Dance &amp; stunt performance</li>
              <li>Duration: 3 Hours</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Inflatable Olaf Party')">Book Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  <!-- BALLOON RING -->
    <div class="section-block reveal" data-cats="haldi-mehndi">
      <div class="section-heading">
        <span class="sec-name">Haldi & Mehndi</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="haldi-mehndi" data-price="5499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-1.jpeg') }}" alt="White Golden Anniversary Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('White Golden Anniversary Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant White &amp; Golden Anniversary Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; Balloon Arch</li>
              <li>Happy Anniversary Neon</li>
              <li>Digit Number &amp; Cake Table</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,499</div>
              <button class="pcard-wa" onclick="waProduct('White Golden Anniversary Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="baby-shower" data-price="3499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-2.jpeg') }}" alt="Red Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Red Balloon Ring Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Red Balloon Theme Birthday Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>2 Balloon Stands, Heart Foil &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,499</div>
              <button class="pcard-wa" onclick="waProduct('Red Balloon Ring Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="haldi-mehndi premium" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-3.jpeg') }}" alt="Birthday Balloon Ring Decor">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Birthday Balloon Ring Decor at Home')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Birthday Balloon Ring Decor at Home – Elegant</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>Light Age Number + Artificial Flower</li>
              <li>HBD Neon Sign</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Birthday Balloon Ring Decor at Home')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="haldi-mehndi" data-price="4800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-4.jpeg') }}" alt="Blue Theme Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Blue Theme Balloon Ring Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Blue Theme Balloon Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>HBD Neon Sign &amp; Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,800</div>
              <button class="pcard-wa" onclick="waProduct('Blue Theme Balloon Ring Birthday')">Book Now</button>
            </div>
          </div>
        </div>
         <div class="pcard reveal" data-cat="haldi-mehndi" data-price="2800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-5.jpeg') }}" alt="Welcome Home Balloon Bouquet">
            <span class="pbadge popular">Warm &amp; Cheerful</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Home Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Home Balloon Bouquet | Homecoming Surprise</div>
            <ul class="pcard-includes">
              <li>Warm &amp; cheerful welcome setup</li>
              <li>Beautiful photo &amp; video moments</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,800</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Home Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="haldi-mehndi ring" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-6.jpeg') }}" alt="Welcome Baby Girl Ring Decoration">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Ring Balloon Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Neon Sign &amp; Baby Girl Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="haldi-mehndi" data-price="1899">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-7.jpeg') }}" alt="Welcome Baby Girl Bouquet">
            <span class="pbadge new">Sweet &amp; Simple</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Balloon Bouquet</div>
            <ul class="pcard-includes">
              <li>Customized Balloon Bouquet</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,899</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-8.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-9.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-11.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-12.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="haldi-mehndi ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/haldi-mehndi/haldi-13.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
       
      </div>
    </div>
  <!-- BALLOON RING -->
    <div class="section-block reveal" data-cats="home-decor">
      <div class="section-heading">
        <span class="sec-name">Haldi & Mehndi</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="home-decor" data-price="5499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-1.jpeg') }}" alt="White Golden Anniversary Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('White Golden Anniversary Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant White &amp; Golden Anniversary Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; Balloon Arch</li>
              <li>Happy Anniversary Neon</li>
              <li>Digit Number &amp; Cake Table</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,499</div>
              <button class="pcard-wa" onclick="waProduct('White Golden Anniversary Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor" data-price="3499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-2.jpeg') }}" alt="Red Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Red Balloon Ring Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Red Balloon Theme Birthday Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>2 Balloon Stands, Heart Foil &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,499</div>
              <button class="pcard-wa" onclick="waProduct('Red Balloon Ring Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor premium" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-3.jpeg') }}" alt="Birthday Balloon Ring Decor">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Birthday Balloon Ring Decor at Home')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Birthday Balloon Ring Decor at Home – Elegant</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>Light Age Number + Artificial Flower</li>
              <li>HBD Neon Sign</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Birthday Balloon Ring Decor at Home')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor" data-price="4800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-4.jpeg') }}" alt="Blue Theme Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Blue Theme Balloon Ring Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Blue Theme Balloon Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>HBD Neon Sign &amp; Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,800</div>
              <button class="pcard-wa" onclick="waProduct('Blue Theme Balloon Ring Birthday')">Book Now</button>
            </div>
          </div>
        </div>
         <div class="pcard reveal" data-cat="home-decor" data-price="2800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-5.jpeg') }}" alt="Welcome Home Balloon Bouquet">
            <span class="pbadge popular">Warm &amp; Cheerful</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Home Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Home Balloon Bouquet | Homecoming Surprise</div>
            <ul class="pcard-includes">
              <li>Warm &amp; cheerful welcome setup</li>
              <li>Beautiful photo &amp; video moments</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,800</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Home Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor ring" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-6.jpeg') }}" alt="Welcome Baby Girl Ring Decoration">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Ring Balloon Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Neon Sign &amp; Baby Girl Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor" data-price="1899">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-7.jpeg') }}" alt="Welcome Baby Girl Bouquet">
            <span class="pbadge new">Sweet &amp; Simple</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Balloon Bouquet</div>
            <ul class="pcard-includes">
              <li>Customized Balloon Bouquet</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,899</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="home-decor ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-8.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="home-decor ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-9.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="home-decor ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/home-decor/homedecor-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
       
       
      </div>
    </div>
  <!-- BALLOON RING -->
    <div class="section-block reveal" data-cats="character">
      <div class="section-heading">
        <span class="sec-name">Character</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="character" data-price="5499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-1.jpeg') }}" alt="White Golden Anniversary Ring">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('White Golden Anniversary Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant White &amp; Golden Anniversary Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring &amp; Balloon Arch</li>
              <li>Happy Anniversary Neon</li>
              <li>Digit Number &amp; Cake Table</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,499</div>
              <button class="pcard-wa" onclick="waProduct('White Golden Anniversary Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character" data-price="3499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-2.jpeg') }}" alt="Red Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Red Balloon Ring Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Red Balloon Theme Birthday Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>2 Balloon Stands, Heart Foil &amp; HBD Neon</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,499</div>
              <button class="pcard-wa" onclick="waProduct('Red Balloon Ring Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character premium" data-price="7500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-3.jpeg') }}" alt="Birthday Balloon Ring Decor">
            <span class="pbadge premium">Luxury</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Birthday Balloon Ring Decor at Home')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Birthday Balloon Ring Decor at Home – Elegant</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>Light Age Number + Artificial Flower</li>
              <li>HBD Neon Sign</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹7,500</div>
              <button class="pcard-wa" onclick="waProduct('Birthday Balloon Ring Decor at Home')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character" data-price="4800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-4.jpeg') }}" alt="Blue Theme Balloon Ring Birthday">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Blue Theme Balloon Ring Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Blue Theme Balloon Ring Decoration</div>
            <ul class="pcard-includes">
              <li>Circular Ring with Balloon Arch</li>
              <li>HBD Neon Sign &amp; Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹4,800</div>
              <button class="pcard-wa" onclick="waProduct('Blue Theme Balloon Ring Birthday')">Book Now</button>
            </div>
          </div>
        </div>
         <div class="pcard reveal" data-cat="character" data-price="2800">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-5.jpeg') }}" alt="Welcome Home Balloon Bouquet">
            <span class="pbadge popular">Warm &amp; Cheerful</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Home Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Home Balloon Bouquet | Homecoming Surprise</div>
            <ul class="pcard-includes">
              <li>Warm &amp; cheerful welcome setup</li>
              <li>Beautiful photo &amp; video moments</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,800</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Home Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character ring" data-price="3999">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-6.jpeg') }}" alt="Welcome Baby Girl Ring Decoration">
            <span class="pbadge rent">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Ring Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Ring Balloon Decoration at Home</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Neon Sign &amp; Baby Girl Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,999</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Ring Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character" data-price="1899">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-7.jpeg') }}" alt="Welcome Baby Girl Bouquet">
            <span class="pbadge new">Sweet &amp; Simple</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Girl Balloon Bouquet</div>
            <ul class="pcard-includes">
              <li>Customized Balloon Bouquet</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,899</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Girl Balloon Bouquet')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-8.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-9.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-11.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-12.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-13.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-14.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-15.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-16.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-10.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-17.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-18.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-19.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹14,000</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-20.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-21.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-22.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-23.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-24.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-25.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-26.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-27.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-28.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-29.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-30.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-31.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-32.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-33.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹6,000</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-34.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹5,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-35.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-36.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-37.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-38.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-39.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-40.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-41.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-42.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-43.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-44.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-45.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-46.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-47.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-48.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-49.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="character ring premium" data-price="9500">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/character/character-50.jpeg') }}" alt="Welcome Baby Boy Teddy Bear Theme">
            <span class="pbadge premium">Adorable</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Welcome Baby Boy Teddy Bear Theme – Adorable Setup</div>
            <ul class="pcard-includes">
              <li>Round Ring with Balloon Arch</li>
              <li>Customizable Printing</li>
              <li>Baby Foil Balloons</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹9,500</div>
              <button class="pcard-wa" onclick="waProduct('Welcome Baby Boy Teddy Bear Theme')">Book Now</button>
            </div>
          </div>
        </div>
       
       
      </div>
    </div>




    <!-- KID'S BIRTHDAY -->
    <div class="section-block reveal" data-cats="tattoo">
      <div class="section-heading">
        <span class="sec-name">Tattoo Artist</span>
        <a href="javascript:void(0)" target="_blank" class="sec-link">View All →</a>
      </div>
      <div class="product-grid">

        <div class="pcard reveal" data-cat="tattoo" data-price="2100">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist.jpeg') }}" alt="Colorful Balloon Room Decoration">
            <span class="pbadge popular">Popular</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Colorful Balloon Room Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Colorful Balloon Room Decoration for Birthday</div>
            <ul class="pcard-includes">
              <li>Balloon Arch</li>
              <li>Happy Birthday Foil &amp; Age Number</li>
              <li>Two Curtain &amp; Name Letter Foil</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,100</div>
              <button class="pcard-wa" onclick="waProduct('Colorful Balloon Room Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="2799">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-2.jpeg') }}" alt="Elegant Pink Balloon Theme">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Elegant Pink Balloon Theme Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Elegant Pink Balloon Theme Birthday Decoration</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Pixel Light</li>
              <li>HBD Foil, Name Letter &amp; 2 Curtains</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,799</div>
              <button class="pcard-wa" onclick="waProduct('Elegant Pink Balloon Theme Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="1350">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-3.jpeg') }}" alt="Stylish Birthday Balloon Decoration">
            <span class="pbadge new">Best Value</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Stylish Birthday Balloon Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Stylish Birthday Balloon Decoration in Room</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Age Number</li>
              <li>Customizable balloon colors</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,350</div>
              <button class="pcard-wa" onclick="waProduct('Stylish Birthday Balloon Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="2450">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-4.jpeg') }}" alt="Purple Theme Birthday Decor">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Purple Theme Balloon Birthday Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Purple Theme Balloon Birthday Decor – Elegant &amp; Magical</div>
            <ul class="pcard-includes">
              <li>Balloon Arch, Fine Net &amp; 2 Curtains</li>
              <li>8 Photos, 3 Big Balloons &amp; 1 4D Balloon</li>
              <li>HBD + Name Letter Foils</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,450</div>
              <button class="pcard-wa" onclick="waProduct('Purple Theme Balloon Birthday Decor')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="3900">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-5.jpeg') }}" alt="Butterfly Theme Backdrop">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Butterfly Theme Backdrop Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Premium Butterfly Theme Backdrop Decoration</div>
            <ul class="pcard-includes">
              <li>Premium Butterfly Backdrop</li>
              <li>Name letter printing &amp; HBD Neon sign</li>
              <li>Props, Pumpkin, Mushroom</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹3,900</div>
              <button class="pcard-wa" onclick="waProduct('Butterfly Theme Backdrop Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="1499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-6.jpeg') }}" alt="6th Month Birthday Decoration">
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('6th Month Birthday Decoration')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Happy 6th Month Birthday Decoration</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Fringe Foil Curtain</li>
              <li>Moon, 4 Star Foil &amp; Baby Foil</li>
              <li>Half-to-one Year Banner Tag</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹1,499</div>
              <button class="pcard-wa" onclick="waProduct('6th Month Birthday Decoration')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids" data-price="2250">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-7.jpeg') }}" alt="Minnie Mouse Theme">
            <span class="pbadge popular">Fan Favourite</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Minnie Mouse Theme Birthday')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Minnie Mouse Theme Birthday Decor for Kids</div>
            <ul class="pcard-includes">
              <li>Balloon Arch &amp; Curtain</li>
              <li>Minnie Mouse Face Foil &amp; Digit Foil</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹2,250</div>
              <button class="pcard-wa" onclick="waProduct('Minnie Mouse Theme Birthday')">Book Now</button>
            </div>
          </div>
        </div>

        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-8.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-9.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/Atattoo/tattoo-artist-10.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-11.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-12.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-13.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-14.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
        <div class="pcard reveal" data-cat="tattoo kids ring premium" data-price="10499">
          <div class="pcard-img">
            <img loading="lazy" src="{{ url('assets/img/tattoo/tattoo-artist-15.jpeg') }}" alt="Mermaid Theme Ring Decor">
            <span class="pbadge premium">Premium</span>
            <span class="pbadge rent" style="top:36px">On Rent</span>
            <div class="pcard-actions">
              <button class="pact-btn" title="Wishlist">♡</button>
              <button class="pact-btn" onclick="waProduct('Mermaid Theme Balloon Ring Decor')" title="WhatsApp">💬</button>
            </div>
          </div>
          <div class="pcard-body">
            <div class="pcard-name">Mermaid Theme Balloon Mesh Ring Decor</div>
            <ul class="pcard-includes">
              <li>Circular Mesh Ring &amp; Balloon Arch</li>
              <li>HBD Neon, Age Digit &amp; Pixel Light</li>
            </ul>
            <div class="pcard-footer">
              <div class="pcard-price">₹10,499</div>
              <button class="pcard-wa" onclick="waProduct('Mermaid Theme Balloon Ring Decor')">Book Now</button>
            </div>
          </div>
        </div>
      
      </div>
    </div>


  </div><!-- /products-area -->
</div><!-- /shop-body -->