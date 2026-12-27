/* ---- Gallery filter ---- */
document.querySelectorAll('.gal-filter button').forEach(b=>{
  b.addEventListener('click',()=>{
    document.querySelectorAll('.gal-filter button').forEach(x=>x.classList.remove('on'));
    b.classList.add('on');
    const f=b.dataset.f;
    document.querySelectorAll('.gal-item').forEach(it=>{
      it.classList.toggle('hide', f!=='all' && it.dataset.c!==f);
    });
  });
});

/* ---- Lightbox ---- */
const lb=document.getElementById('lightbox'), lbImg=document.getElementById('lbImg');
document.querySelectorAll('.gal-item img').forEach(img=>{
  img.addEventListener('click',()=>{lbImg.src=img.src;lbImg.alt=img.alt;lb.classList.add('open');
    document.body.style.overflow='hidden';});
});
function closeLB(){lb.classList.remove('open');document.body.style.overflow='';}
document.getElementById('lbX').addEventListener('click',closeLB);
lb.addEventListener('click',e=>{if(e.target===lb)closeLB()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeLB()});

/* ---- FAQ accordion (one open at a time) ---- */
document.querySelectorAll('.faq-q').forEach(q=>{
  q.addEventListener('click',()=>{
    const item=q.parentElement, panel=q.nextElementSibling, isOpen=item.classList.contains('open');
    document.querySelectorAll('.faq').forEach(f=>{f.classList.remove('open');f.querySelector('.faq-a').style.maxHeight=null;});
    if(!isOpen){item.classList.add('open');panel.style.maxHeight=panel.scrollHeight+'px';}
  });
});




