<!-- NAV -->
<nav>
  <a href="{{ route('home') }}" class="nav-logo">
  
 <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="60" /></a>
  
  <ul class="nav-links">
    <li><a href="{{ route('home') }}#services">Packages</a></li>
    <li><a href="{{ route('home') }}#shop">Shop</a></li>
    <li><a href="{{ route('home') }}#gallery">Gallery</a></li>
    <li><a href="{{ route('home') }}#customize">Customize</a></li>
    <li><a href="{{ route('home') }}#contact">Contact</a></li>
  </ul>

<!-- Mobile Search Button -->
<button class="nav-search" aria-label="Search" onclick="toggleSearch()">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="11" cy="11" r="8"></circle>
    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
  </svg>
</button>

  <a href="#services" class="nav-cta" onclick="openPop('Packages','₹1,999+')">Book Setup</a>
</nav>

<!-- Search Overlay -->
<div class="search-overlay" id="searchOverlay" onclick="closeSearchOnOverlay(event)">
  <div class="search-container">
    <div class="search-input-wrapper">
      <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
      <input type="text" class="search-input" id="searchInput" placeholder="Search balloons, themes, occasions..." autocomplete="off">
      <button class="search-close" onclick="toggleSearch()" aria-label="Close search">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
    <div class="search-results" id="searchResults"></div>
  </div>
</div>