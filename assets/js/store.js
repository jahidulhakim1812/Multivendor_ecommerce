(function(){
  var csrf=(document.querySelector('meta[name=csrf]')||{}).content||'';
  function api(action,data){
    var fd=new FormData(); fd.append('action',action); fd.append('csrf',csrf);
    for(var k in (data||{})) fd.append(k,data[k]);
    return fetch(MS.base+'/api.php',{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest','X-CSRF':csrf}}).then(function(r){return r.json();});
  }
  function toast(msg,ok){
    var el=document.getElementById('msToast'); if(!el||!window.bootstrap){alert(msg);return;}
    el.className='toast align-items-center border-0 '+(ok===false?'text-bg-danger':'text-bg-dark');
    document.getElementById('msToastBody').textContent=msg;
    bootstrap.Toast.getOrCreateInstance(el,{delay:2600}).show();
  }
  function setCount(k,n){var el=document.querySelector('[data-count="'+k+'"]'); if(!el)return; el.textContent=n; el.hidden=!n;}
  window.msApi=api; window.msToast=toast;

  var cartDrawer=document.getElementById('cartDrawer');
  var cartDrawerItems=document.getElementById('cartDrawerItems');
  function node(tag,cls,text){
    var el=document.createElement(tag); if(cls)el.className=cls; if(text!==undefined)el.textContent=text; return el;
  }
  function renderCart(r){
    if(r.cart!==undefined)setCount('cart',r.cart);
    if(!cartDrawerItems)return;
    var count=document.querySelector('[data-cart-count]');
    if(count)count.textContent=r.cart||0;
    cartDrawerItems.replaceChildren();
    if(!r.ok){cartDrawerItems.appendChild(node('p','cart-drawer-message',r.message||'Unable to load your cart.'));return;}
    if(!r.items.length){
      var empty=node('div','cart-drawer-empty');
      empty.appendChild(node('i','bi bi-cart-x'));
      empty.appendChild(node('p','mb-3','Your cart is empty.'));
      var shop=node('a','btn btn-primary','Start shopping'); shop.href=MS.base+'/shop.php'; empty.appendChild(shop);
      cartDrawerItems.appendChild(empty);
    }else{
      r.items.forEach(function(item){
        var row=node('article','cart-drawer-item');
        if(item.image){var image=node('img','cart-drawer-image');image.src=item.image;image.alt='';image.loading='lazy';row.appendChild(image);}
        else{var placeholder=node('div','cart-drawer-image cart-drawer-placeholder');placeholder.appendChild(node('i','bi bi-bag'));row.appendChild(placeholder);}
        var details=node('div','cart-drawer-details');
        var link=node('a','cart-drawer-name',item.name);link.href=item.url;details.appendChild(link);
        details.appendChild(node('div','cart-drawer-store','Sold by '+item.store));
        details.appendChild(node('div','cart-drawer-line',item.line));
        var actions=node('div','cart-drawer-actions');
        var qty=node('div','cart-drawer-qty');
        var minus=node('button','cart-qty-btn','−');minus.type='button';minus.dataset.cartStep='-1';minus.dataset.cartId=item.id;minus.disabled=item.qty<=1;minus.setAttribute('aria-label','Decrease quantity');qty.appendChild(minus);
        qty.appendChild(node('span','',String(item.qty)));
        var plus=node('button','cart-qty-btn','+');plus.type='button';plus.dataset.cartStep='1';plus.dataset.cartId=item.id;plus.disabled=item.qty>=Math.min(item.stock,20);plus.setAttribute('aria-label','Increase quantity');qty.appendChild(plus);
        actions.appendChild(qty);
        var remove=node('button','cart-remove','Remove');remove.type='button';remove.dataset.cartRemove=item.id;actions.appendChild(remove);
        details.appendChild(actions);row.appendChild(details);cartDrawerItems.appendChild(row);
      });
    }
    var subtotal=document.querySelector('[data-cart-subtotal]');
    var discount=document.querySelector('[data-cart-discount]');
    var discountRow=document.querySelector('[data-cart-discount-row]');
    var total=document.querySelector('[data-cart-total]');
    var checkout=document.querySelector('[data-cart-checkout]');
    if(subtotal)subtotal.textContent=r.subtotal;
    if(discount)discount.textContent='−'+r.discount;
    if(discountRow)discountRow.hidden=!r.hasDiscount;
    if(total)total.textContent=r.total;
    if(checkout){checkout.classList.toggle('disabled',!r.items.length);checkout.setAttribute('aria-disabled',r.items.length?'false':'true');}
  }
  function refreshCartDrawer(){
    if(!cartDrawerItems)return;
    cartDrawerItems.replaceChildren(node('p','cart-drawer-message','Loading your cart…'));
    api('cart_summary',{}).then(renderCart).catch(function(){
      cartDrawerItems.replaceChildren(node('p','cart-drawer-message','Could not load your cart.'));
      var retry=node('button','btn btn-outline-primary btn-sm','Try again');retry.type='button';retry.dataset.cartRefresh='1';cartDrawerItems.appendChild(retry);
    });
  }
  function updateCartItem(id,qty){
    api('cart_set',{id:id,qty:qty}).then(function(r){
      if(r.ok)renderCart(r);else toast(r.message,false);
    }).catch(function(){toast('Could not update your cart. Please try again.',false);});
  }
  if(cartDrawer)cartDrawer.addEventListener('show.bs.offcanvas',refreshCartDrawer);

  document.addEventListener('click',function(ev){
    var b=ev.target.closest('[data-add]');
    if(b){ev.preventDefault();
      var qty=b.dataset.qty?document.querySelector(b.dataset.qty):null;
      api('cart_add',{id:b.dataset.add,qty:qty?qty.value:1}).then(function(r){
        if(r.cart!==undefined)setCount('cart',r.cart); toast(r.message,r.ok);
        if(r.ok&&b.dataset.buy){location.href=MS.base+'/cart.php';}
        else if(r.ok&&cartDrawer&&window.bootstrap){
          if(cartDrawer.classList.contains('show'))refreshCartDrawer();
          else bootstrap.Offcanvas.getOrCreateInstance(cartDrawer).show();
        }
        else if(r.ok){refreshCartDrawer();}
      });return;}
    b=ev.target.closest('[data-cart-step]');
    if(b){ev.preventDefault();updateCartItem(b.dataset.cartId,parseInt(b.parentElement.querySelector('span').textContent,10)+parseInt(b.dataset.cartStep,10));return;}
    b=ev.target.closest('[data-cart-remove]');
    if(b){ev.preventDefault();updateCartItem(b.dataset.cartRemove,0);return;}
    b=ev.target.closest('[data-cart-refresh]');
    if(b){ev.preventDefault();refreshCartDrawer();return;}
    b=ev.target.closest('[data-wish]');
    if(b){ev.preventDefault();
      api('wish_toggle',{id:b.dataset.wish}).then(function(r){
        if(r.login){location.href=MS.base+'/login.php?next='+encodeURIComponent(location.pathname+location.search);return;}
        if(r.wish!==undefined)setCount('wish',r.wish);
        if(r.ok){var on=r.on;b.classList.toggle('on',on);var i=b.querySelector('i');if(i)i.className='bi bi-heart'+(on?'-fill':'');
          if(b.dataset.remove&&!on){var c=b.closest('.pcard');if(c)c.remove();}}
        toast(r.message,r.ok);
      });return;}
    b=ev.target.closest('[data-compare]');
    if(b){ev.preventDefault();
      api('compare_toggle',{id:b.dataset.compare}).then(function(r){if(r.compare!==undefined)setCount('compare',r.compare);toast(r.message,r.ok);});return;}
    b=ev.target.closest('[data-thumb]');
    if(b){var m=document.getElementById('mainImg');if(m){m.innerHTML=b.dataset.html;} document.querySelectorAll('[data-thumb]').forEach(function(x){x.classList.remove('on')});b.classList.add('on');}
    b=ev.target.closest('[data-step]');
    if(b){var inp=b.parentElement.querySelector('input');var v=parseInt(inp.value||1)+parseInt(b.dataset.step);var mx=parseInt(inp.max||99);inp.value=Math.min(mx,Math.max(parseInt(inp.min||1),v));inp.dispatchEvent(new Event('change',{bubbles:true}));}
  });

  // countdown
  document.querySelectorAll('[data-countdown]').forEach(function(box){
    var end=new Date(box.dataset.countdown.replace(' ','T')).getTime();
    var h=box.querySelector('[data-h]'),m=box.querySelector('[data-m]'),s=box.querySelector('[data-s]');
    function p(n){return String(n).padStart(2,'0');}
    function tick(){var d=Math.max(0,Math.floor((end-Date.now())/1000));
      h.textContent=p(Math.floor(d/3600));m.textContent=p(Math.floor(d%3600/60));s.textContent=p(d%60);
      if(d<=0)clearInterval(t);}
    tick();var t=setInterval(tick,1000);
  });

})();
