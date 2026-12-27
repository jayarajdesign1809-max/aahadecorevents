
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.hero-dot');
let currentSlide = 0;
let slideTimer;

function showSlide(index){
  currentSlide = (index + slides.length) % slides.length;
  slides.forEach((slide,i)=>slide.classList.toggle('active',i===currentSlide));
  dots.forEach((dot,i)=>dot.classList.toggle('active',i===currentSlide));
}
function startSlider(){
  clearInterval(slideTimer);
  slideTimer = setInterval(()=>showSlide(currentSlide+1),5000);
}
dots.forEach((dot,index)=>{
  dot.addEventListener('click',()=>{
    showSlide(index);
    startSlider();
  });
});
startSlider();

