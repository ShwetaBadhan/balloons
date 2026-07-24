<!-- CONTACT -->
<section id="contact">
  <div class="contact-layout">
    <div>
      <div class="sec-label">Book in 2 Minutes</div>
      <h2 class="contact-big">No forms. No calls.<br>Just <em>WhatsApp us.</em></h2>
      <ul class="contact-list">
        <li><span class="ic">📍</span>Delhi NCR — Delhi, Gurgaon, Noida, Faridabad</li>
        <li><span class="ic">⏱</span>Same-day setup available</li>
        <li><span class="ic">💰</span>No advance payment required</li>
        <li><span class="ic">⭐</span>4.9 stars across 200+ Google reviews</li>
      </ul>
      <a href="tel:+91{{ $settings->phone ?? '#' }}" class="btn-ghost" style="font-size:.82rem">
        📞 +91 {{ $settings->phone ?? '#' }} →
      </a>
    </div>
    <div class="wa-card reveal">
      <div class="wac-head">
        <div class="wac-ava">🎈</div>
        <div>
          <div class="wac-name">Balloon Team</div>
          <div class="wac-status">● Online · Delhi NCR</div>
        </div>
      </div>
      <div class="wac-msg">Hi! 👋 What are you celebrating today? Tap below to get started.</div>
      <div class="wac-chips">
        <button class="wac-chip" onclick="waGo('Birthday')">🎂 Birthday</button>
        <button class="wac-chip" onclick="waGo('Anniversary')">❤️ Anniversary</button>
        <button class="wac-chip" onclick="waGo('Baby Shower')">👶 Baby Shower</button>
        <button class="wac-chip" onclick="waGo('Corporate Event')">🏢 Corporate</button>
        <button class="wac-chip" onclick="waGo('Surprise Setup')">🎁 Surprise</button>
      </div>
      <a href="https://wa.me/{{ $settings->phone ?? '#' }}?text=Hi!%20I%20want%20to%20book%20a%20balloon%20decoration" target="_blank" class="wac-cta">
        Continue on WhatsApp →
      </a>
    </div>
  </div>
</section>