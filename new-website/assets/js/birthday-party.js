

/* ---------- Theme tabs ---------- */
document.querySelectorAll('#themeTabs button').forEach(function(b){
  b.addEventListener('click',function(){
    document.querySelectorAll('#themeTabs button').forEach(function(x){x.classList.remove('on')});
    b.classList.add('on');
    var t=b.dataset.t;
    document.querySelectorAll('.tab-panel').forEach(function(p){
      p.classList.toggle('on', p.dataset.p===t);
    });
  });
});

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

/* ---------- FAQ accordion ---------- */
document.querySelectorAll('.faq-q').forEach(function(q){
  q.addEventListener('click',function(){