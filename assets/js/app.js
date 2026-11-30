const $ = (s, c=document) => c.querySelector(s);
const $$ = (s, c=document) => Array.from(c.querySelectorAll(s));

// Mobile menu
const menuToggle = $('#menuToggle');
const mainNav = $('#mainNav');
if (menuToggle && mainNav) menuToggle.addEventListener('click', () => mainNav.classList.toggle('open'));

// Cart helpers
const CART_KEY = 'luzdivina_cart';
function getCart(){ try { return JSON.parse(localStorage.getItem(CART_KEY)||'[]'); } catch { return []; } }
function saveCart(cart){ localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateCartCount(); }
function updateCartCount(){ const el = $('#cartCount'); if(!el) return; const n = getCart().reduce((a,i)=>a + (Number(i.qty)||0), 0); el.textContent = String(n); }
function addToCart(item){ const cart = getCart(); const idx = cart.findIndex(i => i.type===item.type && String(i.id)===String(item.id)); if(idx>-1) cart[idx].qty += item.qty||1; else cart.push({...item, qty:item.qty||1}); saveCart(cart); toast((window.APP_I18N?.['btn.add_cart']||'Añadido')+' ✓'); }
function removeFromCart(type,id){ saveCart(getCart().filter(i => !(i.type===type && String(i.id)===String(id)))); renderCart(); }
function setQty(type,id,qty){ const cart=getCart(); const it=cart.find(i=>i.type===type&&String(i.id)===String(id)); if(it){it.qty=Math.max(1,Number(qty)||1); saveCart(cart); renderCart();} }
function cartTotal(){ return getCart().reduce((a,i)=>a + (Number(i.price)||0)*(Number(i.qty)||0), 0); }
function fmt(n){ return new Intl.NumberFormat(window.APP_LANG||'es', {style:'currency',currency:'EUR'}).format(Number(n)||0); }
function moneyOrLabel(n){ return window.APP_HIDE_PRICES ? (window.APP_PRICE_LABEL || 'Consultar precio') : fmt(n); }

function toast(msg){ let t=document.querySelector('.toast'); if(!t){t=document.createElement('div');t.className='toast';document.body.appendChild(t);} t.textContent=msg; t.classList.add('show'); setTimeout(()=>t.classList.remove('show'),2200); }

// Add to cart buttons
$$('[data-add-cart]').forEach(btn => btn.addEventListener('click', () => {
  addToCart({type:btn.dataset.type, id:btn.dataset.id, name:btn.dataset.name, price:parseFloat(btn.dataset.price||'0'), image:btn.dataset.image||'', qty:1});
}));

// Render cart
function renderCart(){
  const wrap = $('#cartItems'); if(!wrap) return;
  const cart = getCart();
  if(!cart.length){ wrap.innerHTML = `<p class="muted">${window.APP_I18N?.['cart.empty']||'Tu carrito está vacío.'}</p>`; const totalEl=$('#cartTotal'); if(totalEl) totalEl.textContent=fmt(0); const inp=$('#orderItemsInput'); if(inp) inp.value='[]'; return; }
  wrap.innerHTML = cart.map(i => `
    <div class="cart-row">
      <img src="${i.image||'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=300&q=80'}" alt="">
      <div><h3>${escapeHtml(i.name)}</h3><p>${i.type}</p><p class="price">${moneyOrLabel(i.price)}</p></div>
      <div style="text-align:right">
        <input class="qty" type="number" min="1" value="${i.qty}" data-qty="${i.type}:${i.id}">
        <div><button class="btn btn-ghost" style="padding:.45rem .7rem;margin-top:.5rem" data-remove="${i.type}:${i.id}">${window.APP_I18N?.['cart.remove']||'Quitar'}</button></div>
      </div>
    </div>`).join('');
  const totalEl = $('#cartTotal'); if(totalEl) totalEl.textContent = fmt(cartTotal());
  const inp=$('#orderItemsInput'); if(inp) inp.value=JSON.stringify(cart);
  $$('[data-remove]').forEach(b=>b.addEventListener('click',()=>{const [t,id]=b.dataset.remove.split(':'); removeFromCart(t,id);}));
  $$('[data-qty]').forEach(inpEl=>inpEl.addEventListener('change',()=>{const [t,id]=inpEl.dataset.qty.split(':'); setQty(t,id,inpEl.value);}));
}
function escapeHtml(s){ return String(s).replace(/[&<>"']/g,m=>({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;"}[m])); }

// Chat
const chatToggle=$('#chatToggle'), chatPanel=$('#chatPanel'), chatClose=$('#chatClose'), chatForm=$('#chatForm'), chatMessages=$('#chatMessages');
if(chatToggle&&chatPanel){ chatToggle.addEventListener('click',()=>chatPanel.classList.toggle('open')); }
if(chatClose&&chatPanel){ chatClose.addEventListener('click',()=>chatPanel.classList.remove('open')); }
if(chatForm){
  chatForm.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const input=$('#chatInput'); const text=input.value.trim(); if(!text) return;
    appendMsg(text,'user'); input.value='';
    appendMsg('...', 'bot', true);
    try{
      const res = await fetch('/api/chat.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({message:text, lang:window.APP_LANG||'es'})});
      const data = await res.json();
      removeTyping();
      appendMsg(data.reply || 'Gracias por tu mensaje. Estoy aquí para acompañarte con luz y claridad.', 'bot');
    }catch(err){ removeTyping(); appendMsg('Ahora mismo no puedo responder, pero puedes escribirnos por WhatsApp y te acompañaremos con amor.', 'bot'); }
  });
}
function appendMsg(text, who, typing=false){ const d=document.createElement('div'); d.className='msg '+who+(typing?' typing':''); d.textContent=text; chatMessages.appendChild(d); chatMessages.scrollTop=chatMessages.scrollHeight; }
function removeTyping(){ const t=chatMessages?.querySelector('.typing'); if(t) t.remove(); }

// Checkout form inject cart
const checkoutForm = $('#checkoutForm');
if(checkoutForm){ checkoutForm.addEventListener('submit', ()=>{ const inp=$('#orderItemsInput'); if(inp) inp.value=JSON.stringify(getCart()); }); }

// Fade-in on scroll
const obs = new IntersectionObserver((entries)=>{ entries.forEach(en=>{ if(en.isIntersecting){ en.target.classList.add('in'); obs.unobserve(en.target); } }); }, {threshold:.12});
$$('.reveal').forEach(el=>obs.observe(el));

updateCartCount();
renderCart();
