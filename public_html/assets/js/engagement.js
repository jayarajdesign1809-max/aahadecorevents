

/* ---------- Enquiry form ---------- */
(function(){
  var form=document.getElementById('enqForm'), ok=document.getElementById('formOk');
  if(!form) return;
  form.addEventListener('submit',function(e){
    e.preventDefault();
    var n=form.name.value.trim(), p=form.phone.value.trim(), ev=form.event.value;
    if(!n||!p||!ev){alert('Please fill Name, Mobile Number and Event Type.');return;}
    if(!/^[0-9+\s-]{10,16}$/.test(p)){alert('Please enter a valid mobile number.');return;}
    /* ▶ Send to your backend here:
       fetch('send-enquiry.php',{method:'POST',body:new FormData(form)}); */
    form.style.display='none'; ok.classList.add('show');
  });
})();

/* ---------- Gallery filter ---------- */
document.querySelectorAll('.gal-filter button').forEach(function(b){
  b.addEventListener('click',function(){
    document.querySelectorAll('.gal-filter button').forEach(function(x){x.classList.remove('on')});
    b.classList.add('on');
    var f=b.dataset.f;
    document.querySelectorAll('.gal-item').forEach(function(it){
      it.classList.toggle('hide', f!=='all' && it.dataset.c!==f);
    });
  });
});

/* ---------- Lightbox ---------- */
(function(){
  var lb=document.getElementById('lightbox'), img=document.getElementById('lbImg'), x=document.getElementById('lbX');
  if(!lb) return;
  document.querySelectorAll('.gal-item img').forEach(function(i){
    i.addEventListener('click',function(){img.src=i.src;img.alt=i.alt;lb.classList.add('open');
      document.body.style.overflow='hidden';});
  });
  function close(){lb.classList.remove('open');document.body.style.overflow='';}
  if(x) x.addEventListener('click',close);
  lb.addEventListener('click',function(e){if(e.target===lb)close()});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});
})();

/* ---------- Floating buttons ---------- */
(function(){
  var stack=document.getElementById('fabStack'); if(!stack) return;
  if(stack.parentNode!==document.body) document.body.appendChild(stack);
  var top=document.getElementById('fabTop'); if(!top) return;
  window.addEventListener('scroll',function(){
    top.classList.toggle('show', window.pageYOffset>400);
  },{passive:true});
  top.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})});
})();

/* ---------- Scroll reveal ---------- */
(function(){
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){if(e.isIntersecting){e.target.style.opacity=1;e.target.style.transform='none';io.unobserve(e.target)}});
  },{threshold:.12});
  document.querySelectorAll('.svc-card,.why-tile,.step,.act,.loc,.chip,.gal-item,.mini').forEach(function(el,i){
    el.style.opacity=0;el.style.transform='translateY(22px)';
    el.style.transition='opacity .6s '+((i%8)*60)+'ms ease, transform .6s '+((i%8)*60)+'ms cubic-bezier(.2,.8,.2,1)';
    io.observe(el);
  });
})();
