// Cursor
const cur = document.getElementById('cur');
const ring = document.getElementById('cur-ring');
document.addEventListener('mousemove', e => {
  cur.style.left = e.clientX+'px'; cur.style.top = e.clientY+'px';
  setTimeout(()=>{ ring.style.left = e.clientX+'px'; ring.style.top = e.clientY+'px'; }, 80);
});
document.querySelectorAll('a,button').forEach(el=>{
  el.addEventListener('mouseenter',()=>{ cur.style.width='20px'; cur.style.height='20px'; ring.style.opacity='0'; });
  el.addEventListener('mouseleave',()=>{ cur.style.width='10px'; cur.style.height='10px'; ring.style.opacity='.5'; });
});

// Countdown
let secs = 23*60+47;
setInterval(()=>{
  secs = Math.max(0,secs-1);
  const m = String(Math.floor(secs/60)).padStart(2,'0');
  const s = String(secs%60).padStart(2,'0');
  document.getElementById('ctimer').textContent = m+':'+s;
},1000);

// Reveal on scroll
const io = new IntersectionObserver(entries=>{
  entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('visible'); });
},{threshold:.08});
document.querySelectorAll('.reveal').forEach((el,i)=>{
  el.style.transitionDelay = (i%4)*.1+'s';
  io.observe(el);
});

// Budget
function onBudget(v){
  document.getElementById('bnum').textContent = '₹'+parseInt(v).toLocaleString('en-IN');
  updateResult();
}

// Chips
function pickChip(el,grp){
  el.parentElement.querySelectorAll('.chip').forEach(c=>c.classList.remove('on'));
  el.classList.add('on');
  updateResult();
}

const descMap = {
  'Minimal': ['A clean, airy setup with balloon arch, LED string lights, and a personalised name board.', ['Balloon garland arch','LED fairy string lights','Personalised name board','Same-day delivery']],
  'Luxury': ['Full opulence — jumbo organic garlands, floral accents, LED wash and premium draping.', ['Organic balloon garland','Floral & greenery accents','Premium LED wash','Draping & styling']],
  'Cartoon': ['Fun character balloons, bold colours, and themed props — kids will absolutely love it.', ['Character theme balloons','Bold colour arrangement','Themed props & banners','Photo-worthy backdrop']],
  'Floral': ['Soft floral balloon arrangements with pastel tones and delicate ribbon accents.', ['Floral balloon clusters','Pastel ribbon accents','Soft backdrop draping','Table centrepieces']]
};
function updateResult(){
  const ev = document.querySelector('.chip.on[onclick*="\'ev\'"]')?.textContent.trim() || 'Birthday';
  const th = document.querySelector('.chip.on[onclick*="\'th\'"]')?.textContent.trim() || 'Minimal';
  const data = descMap[th] || descMap['Minimal'];
  document.getElementById('rp-title').textContent = ev+' · '+th;
  document.getElementById('rp-desc').textContent = data[0];
  const ul = document.getElementById('rp-list');
  ul.innerHTML = data[1].map(i=>`<li>${i}</li>`).join('');
}

// Popup
function openPop(name,price){
  document.getElementById('pop-h').textContent = 'Book: '+name;
  document.getElementById('pop-s').textContent = 'Starting '+price+' · Same-day setup · Delhi NCR';
  document.getElementById('pop').classList.add('on');
}
function closePop(){ document.getElementById('pop').classList.remove('on'); }
document.getElementById('pop').addEventListener('click',function(e){ if(e.target===this) closePop(); });
function selPkg(el){ document.querySelectorAll('.pop-opt').forEach(p=>p.classList.remove('sel')); el.classList.add('sel'); }

// WA
function waGo(type){ window.open('https://wa.me/919999999999?text=Hi!%20I%20want%20to%20book%20a%20'+encodeURIComponent(type)+'%20decoration%20in%20Delhi%20NCR','_blank'); }

// Category filter
let activeCat = 'all';
function filterCat(el, cat) {
  document.querySelectorAll('.fcat').forEach(b => b.classList.remove('on'));
  el.classList.add('on');
  activeCat = cat;
  applyFilters();
}
function applyFilters() {
  const blocks = document.querySelectorAll('.section-block');
  let total = 0;
  blocks.forEach(block => {
    const blockCats = block.dataset.cats || '';
    const show = activeCat === 'all' || blockCats.includes(activeCat);
    block.style.display = show ? '' : 'none';
    if (show) {
      const cards = block.querySelectorAll('.pcard');
      cards.forEach(card => {
        const c = card.dataset.cat || '';
        const show2 = activeCat === 'all' || c.includes(activeCat);
        card.style.display = show2 ? '' : 'none';
        if (show2) total++;
      });
    }
  });
  document.getElementById('countLabel').innerHTML = `Showing <strong>${total}</strong> setups`;
}

// Sort
function sortProducts(val) {
  document.querySelectorAll('.product-grid').forEach(grid => {
    const cards = Array.from(grid.querySelectorAll('.pcard'));
    cards.sort((a, b) => {
      const pa = parseInt(a.dataset.price);
      const pb = parseInt(b.dataset.price);
      if (val === 'price-asc') return pa - pb;
      if (val === 'price-desc') return pb - pa;
      return 0;
    });
    cards.forEach(c => grid.appendChild(c));
  });
}

// Sidebar price filter
function filterPrice(el, range) {
  document.querySelectorAll('.sb-item').forEach(i => i.classList.remove('on'));
  el.classList.add('on');
  document.querySelectorAll('.pcard').forEach(card => {
    const p = parseInt(card.dataset.price);
    let show = true;
    if (range === 'under2000') show = p < 2000;
    else if (range === '2000-4000') show = p >= 2000 && p <= 4000;
    else if (range === '4000-7000') show = p > 4000 && p <= 7000;
    else if (range === '7000+') show = p > 7000;
    card.style.display = show ? '' : 'none';
  });
}
// Store search results globally so navigateToProduct can access them
window.currentSearchResults = [];

// Wait for the HTML to fully load before attaching events
document.addEventListener('DOMContentLoaded', function() {
  
  // 1. Handle Search Input
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const query = e.target.value.trim().toLowerCase();
      const resultsContainer = document.getElementById('searchResults');
      
      if (query.length < 2) {
        if(resultsContainer) resultsContainer.innerHTML = '';
        window.currentSearchResults = [];
        return;
      }
      
      // Get all product cards from the DOM
      const allCards = document.querySelectorAll('.pcard');
      window.currentSearchResults = [];
      
      allCards.forEach(card => {
        const nameEl = card.querySelector('.pcard-name');
        const includesEl = card.querySelector('.pcard-includes');
        const sectionBlock = card.closest('.section-block');
        const sectionNameEl = sectionBlock ? sectionBlock.querySelector('.sec-name') : null;
        
        const name = nameEl ? nameEl.textContent.trim() : '';
        const includes = includesEl ? includesEl.textContent.trim() : '';
        const category = sectionNameEl ? sectionNameEl.textContent.trim() : (card.dataset.cat || 'Package');
        
        // Check if query matches name, included items, or category
        if (name.toLowerCase().includes(query) || 
            includes.toLowerCase().includes(query) || 
            category.toLowerCase().includes(query)) {
          
          window.currentSearchResults.push({
            element: card,
            title: name,
            category: category
          });
        }
      });
      
      if (window.currentSearchResults.length > 0) {
        const displayResults = window.currentSearchResults.slice(0, 8);
        
        if(resultsContainer) {
          resultsContainer.innerHTML = displayResults.map((item, idx) => `
            <div class="search-result-item" onclick="navigateToProduct(${idx})">
              <div class="search-result-title">${highlightMatch(item.title, e.target.value.trim())}</div>
              <div class="search-result-category">${item.category}</div>
            </div>
          `).join('');
        }
      } else {
        if(resultsContainer) {
          resultsContainer.innerHTML = `
            <div style="padding: 24px 0; color: var(--stone); text-align: center;">
              No results found for "${e.target.value.trim()}"
            </div>
          `;
        }
      }
    });
  }

  // 2. Close search on Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      const overlay = document.getElementById('searchOverlay');
      if (overlay && overlay.classList.contains('active')) {
        window.toggleSearch();
      }
    }
  });

});

// Highlight matching text in results
function highlightMatch(text, query) {
  if (!query) return text;
  const regex = new RegExp(`(${query})`, 'gi');
  return text.replace(regex, '<strong style="color: var(--terracotta);">$1</strong>');
}

// Navigate to the selected product
function navigateToProduct(index) {
  if (window.currentSearchResults[index] && window.currentSearchResults[index].element) {
    const targetElement = window.currentSearchResults[index].element;
    
    // Grab elements safely
    const overlay = document.getElementById('searchOverlay');
    const input = document.getElementById('searchInput');
    const results = document.getElementById('searchResults');

    // Close search overlay
    if(overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
    
    // Clear search state safely (Prevents "Cannot set properties of null" errors)
    if(input) input.value = '';
    if(results) results.innerHTML = '';
    window.currentSearchResults = [];
    
    // Scroll to the product after a short delay for the overlay to close
    setTimeout(() => {
      targetElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
      
      // Add a temporary highlight effect
      targetElement.classList.add('search-highlight');
      setTimeout(() => {
        targetElement.classList.remove('search-highlight');
      }, 2500);
    }, 300);
  }
}

// Make toggleSearch globally accessible
window.toggleSearch = function() {
  const overlay = document.getElementById('searchOverlay');
  const input = document.getElementById('searchInput');
  const results = document.getElementById('searchResults');
  
  if (!overlay) return;
  
  overlay.classList.toggle('active');
  
  if (overlay.classList.contains('active')) {
    setTimeout(() => { if(input) input.focus(); }, 100);
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = '';
    if (input) input.value = '';
    if (results) results.innerHTML = '';
    window.currentSearchResults = [];
  }
};

// Also make closeSearchOnOverlay global
window.closeSearchOnOverlay = function(event) {
  if (event.target === document.getElementById('searchOverlay')) {
    window.toggleSearch();
  }
};