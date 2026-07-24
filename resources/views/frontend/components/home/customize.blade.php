<!-- CUSTOMIZE -->
<section id="customize">
  <div class="sec-label">Build Your Own</div>
  <h2 class="sec-h2">Customize your<br><em>setup.</em></h2>
  <div class="customize-layout">
    <div>
      <div class="cf-section">
        <span class="cf-label">Event Type</span>
        <div class="chips-row">
          <button class="chip on" onclick="pickChip(this,'ev')">Birthday</button>
          <button class="chip" onclick="pickChip(this,'ev')">Anniversary</button>
          <button class="chip" onclick="pickChip(this,'ev')">Baby Shower</button>
          <button class="chip" onclick="pickChip(this,'ev')">Party</button>
        </div>
      </div>
      <div class="cf-section">
        <span class="cf-label">Your Budget</span>
        <div class="budget-display" id="bnum">₹3,000</div>
        <input type="range" min="1999" max="9999" value="3000" step="500" id="bslide" oninput="onBudget(this.value)">
        <div class="range-meta"><span>₹1,999</span><span>₹9,999</span></div>
      </div>
      <div class="cf-section">
        <span class="cf-label">Theme Style</span>
        <div class="chips-row">
          <button class="chip on" onclick="pickChip(this,'th')">Minimal</button>
          <button class="chip" onclick="pickChip(this,'th')">Luxury</button>
          <button class="chip" onclick="pickChip(this,'th')">Cartoon</button>
          <button class="chip" onclick="pickChip(this,'th')">Floral</button>
        </div>
      </div>
      <button class="btn-primary" onclick="openPop('Custom Setup',document.getElementById(\'bnum\').textContent)" style="border:none;cursor:none">Get My Plan →</button>
    </div>
    <div class="result-panel reveal" id="rcPanel">
      <div class="rp-tag" id="rp-tag">Suggested for You</div>
      <div class="rp-title" id="rp-title">Birthday · Minimal</div>
      <p class="rp-desc" id="rp-desc">A clean, cheerful setup — balloon arch, LED string lights, and a personalised name board. Perfect for birthdays on any budget.</p>
      <ul class="rp-includes" id="rp-list">
        <li>Balloon garland arch</li>
        <li>LED fairy string lights</li>
        <li>Personalised name board</li>
        <li>Same-day delivery</li>
      </ul>
      <a href="https://wa.me/91{{ $settings->phone ?? '#' }}?text=Hi!%20I%20want%20a%20custom%20decoration%20plan" target="_blank" class="rp-wa">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a6.5 6.5 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.555 4.122 1.526 5.855L.057 23.857a.5.5 0 00.612.612l6.002-1.469A11.937 11.937 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.9a9.877 9.877 0 01-5.024-1.37l-.36-.213-3.73.913.93-3.637-.234-.374A9.86 9.86 0 012.1 12c0-5.46 4.44-9.9 9.9-9.9s9.9 4.44 9.9 9.9-4.44 9.9-9.9 9.9z"/></svg>
        WhatsApp for My Custom Plan
      </a>
    </div>
  </div>
</section>