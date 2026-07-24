<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
       <img src="{{ $settings->logo_url ?? asset('images/logo-dummy.png') }}" alt="" height="60" /></a>

      <p class="footer-tagline">Delhi NCR's trusted celebration design studio. Creating magical moments since 2019.</p>
    <div class="footer-social">
  <!-- Instagram -->
  <a href="{{ $settings->instagram_url ?? '#' }}" class="soc-link" title="Instagram" aria-label="Instagram">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
  </a>
  
  <!-- Facebook -->
  <a href="{{ $settings->facebook_url ?? '#' }}" class="soc-link" title="Facebook" aria-label="Facebook">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
  </a>
  
  <!-- YouTube -->
  <a href="{{ $settings->youtube_url ?? '#' }}" class="soc-link" title="YouTube" aria-label="YouTube">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
  </a>
  
  <!-- WhatsApp (Using the same filled icon from your popup for consistency) -->
  <a href="https://wa.me/{{ $settings->phone }}" target="_blank" class="soc-link" title="WhatsApp" aria-label="WhatsApp">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a6.5 6.5 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.555 4.122 1.526 5.855L.057 23.857a.5.5 0 00.612.612l6.002-1.469A11.937 11.937 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.9a9.877 9.877 0 01-5.024-1.37l-.36-.213-3.73.913.93-3.637-.234-.374A9.86 9.86 0 012.1 12c0-5.46 4.44-9.9 9.9-9.9s9.9 4.44 9.9 9.9-4.44 9.9-9.9 9.9z"/></svg>
  </a>
</div>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <ul>
        <li><a href="#services">Romantic Surprise</a></li>
        <li><a href="#services">Kids Birthday</a></li>
        <li><a href="#services">Baby Shower</a></li>
        <li><a href="#services">Corporate Event</a></li>
        <li><a href="#services">Luxury Grand</a></li>
        <li><a href="#services">Surprise Room</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Areas Served</h4>
      <ul>
        <li><span>South Delhi</span></li>
        <li><span>North Delhi</span></li>
        <li><span>Gurgaon</span></li>
        <li><span>Noida & Greater Noida</span></li>
        <li><span>Faridabad</span></li>
        <li><span>Dwarka & Rohini</span></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#gallery">Our Gallery</a></li>
        <li><a href="#customize">Build Custom</a></li>
        <li><a href="#testi">Reviews</a></li>
        <li><a href="https://wa.me/{{ $settings->phone }}" target="_blank">WhatsApp Us</a></li>
        <li><a href="tel:+91{{ $settings->phone }}">Call: +91 {{ $settings->phone }}</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-copy">© <?php date('Y')?> Balloon | Developed by The Boss Media</div>
    <div class="footer-legal">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Service</a>
    </div>
  </div>
</footer>




<!-- FLOAT WA -->
<a href="https://wa.me/{{ $settings->phone }}" target="_blank" class="float-wa">
  <img src="{{ url ('assets/img/whatsapp.png')}}" alt="">
</a>

<!-- STICKY BAR -->
<div class="sbar">
  <a href="tel:+91{{ $settings->phone }}" class="s-call">📞 Call</a>
  <a href="https://wa.me/91{{ $settings->phone }}" target="_blank" class="s-wa">💬 WhatsApp</a>
  <button class="s-bk" onclick="openPop('Quick Book','₹1,999+')">Book Now</button>
</div>

<!-- POPUP OVERLAY -->
<div class="pop-ov" id="pop">
  <div class="pop-box">
    <!-- Close Button with SVG -->
    <button type="button" class="pop-x" onclick="closePop()" aria-label="Close popup">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    
    <div class="pop-label">Reserve Your Setup</div>
    <div class="pop-title" id="pop-h">Book Your Package</div>
    <div class="pop-sub" id="pop-s">Same-day setup · No advance · Delhi NCR</div>

    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
      @csrf
      
      <!-- Hidden input to store the selected package -->
      <input type="hidden" name="package" id="selectedPackage" value="Starter Setup">
      
       <!-- Dynamic Service Dropdown -->
      <div class="form-group">
        <label for="category_id">Service</label>
        <select id="category_id" name="category_id" required class="form-select">
          <option value="" disabled selected>Select a Service</option>
          @forelse($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @empty
            <option value="" disabled>No active services available</option>
          @endforelse
        </select>
      </div>

      <!-- User Details Form Fields -->
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required placeholder="Enter your full name">
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required placeholder="e.g., 9876543210" pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
      </div>

      <div class="form-group">
  <label for="event_date">Event Date</label>
  
  <input type="date" id="event_date" name="event_date" required min="{{ date('Y-m-d') }}">
</div>

      <div class="form-group">
        <label for="address">Delivery Address (Delhi NCR)</label>
        <textarea id="address" name="address" rows="2" required placeholder="Enter your complete address"></textarea>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="pop-cta">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
          <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        Confirm Booking
      </button>
      
      <div class="pop-note">No advance required · Same-day available · Delhi NCR only</div>
    </form>
  </div>
</div>  
<!-- SweetAlert2 Success Trigger (Only loads if success session exists) -->
@if(session('success'))
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        icon: 'success',
        title: 'Booking Confirmed!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#0f172a',
        confirmButtonText: 'Great!',
        customClass: {
          popup: 'swal-minimal-popup'
        }
      });
      
      // Optional: Close the popup automatically after successful submission
      closePop();
    });
  </script>
@endif