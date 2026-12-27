/* ---- Scroll reveal ---- */
const io=new IntersectionObserver(es=>{
  es.forEach(e=>{if(e.isIntersecting){e.target.style.opacity=1;e.target.style.transform='none';io.unobserve(e.target)}});
},{threshold:.12});
document.querySelectorAll('.svc-card,.why-tile,.step,.rev,.faq,.act,.loc,.chip,.gal-item').forEach((el,i)=>{
  el.style.opacity=0;el.style.transform='translateY(22px)';
  el.style.transition=`opacity .6s ${(i%8)*60}ms ease, transform .6s ${(i%8)*60}ms cubic-bezier(.2,.8,.2,1)`;
  io.observe(el);
});

/* ---- Floating action buttons: safety + back-to-top behaviour ---- */
(function(){
  var stack = document.getElementById('fabStack');
  if(!stack) return;

  if(stack.parentNode !== document.body){
    document.body.appendChild(stack);
  }

  var top = document.getElementById('fabTop');
  if(top){
    window.addEventListener('scroll', function(){
      top.classList.toggle('show', window.pageYOffset > 400);
    }, {passive:true});

    top.addEventListener('click', function(){
      window.scrollTo({top:0, behavior:'smooth'});
    });
  }
})();
