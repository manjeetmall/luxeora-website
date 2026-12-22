const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
let cart=[]; try{cart=JSON.parse(localStorage.getItem('lux_cart'))||[]}catch(e){}
if($('[data-clear]')) cart=[];
function save(){
  try{localStorage.setItem('lux_cart',JSON.stringify(cart))}catch(e){}
  $('#count').textContent=cart.reduce((n,i)=>n+i.qty,0);
  const box=$('#items'); if(!box) return;
  box.innerHTML=cart.length?'':'<p>Your cart is empty. <a href="index.php#products">Browse dresses</a></p>';
  cart.forEach((i,k)=>{
    const d=document.createElement('div'); d.className='row';
    d.innerHTML='<span></span><button type="button">Remove</button>';
    d.firstChild.textContent=`${i.qty} x ${i.name} (${i.size}) $${(i.price*i.qty).toFixed(2)}`;
    d.lastChild.onclick=()=>{cart.splice(k,1);save()};
    box.append(d);
  });
  $('#total').textContent=cart.reduce((n,i)=>n+i.price*i.qty,0).toFixed(2);
  $('#cartdata').value=JSON.stringify(cart);
}
$$('.add').forEach(b=>b.onclick=()=>{
  const size=b.parentNode.querySelector('select').value, {id,name,price}=b.dataset;
  const item=cart.find(i=>i.id===id&&i.size===size);
  item?item.qty=Math.min(10,item.qty+1):cart.push({id,name,price:+price,size,qty:1});
  save(); b.textContent='Added to cart'; setTimeout(()=>b.textContent='Add to cart',1200);
});
function filter(f){
  $$('article').forEach(a=>a.classList.toggle('hide',f!=='all'&&!a.dataset.c.split(' ').includes(f)));
  $$('.filters button').forEach(b=>b.classList.toggle('on',b.dataset.f===f));
}
$$('.filters button').forEach(b=>b.onclick=()=>filter(b.dataset.f));
$$('[data-go]').forEach(a=>a.onclick=()=>filter(a.dataset.go));
const slides=$$('.slide'); let now=0,dots=[];
function show(n){now=n;slides.forEach((s,i)=>{s.classList.toggle('on',i===n);dots[i].classList.toggle('on',i===n)})}
if(slides.length){
  slides.forEach((s,i)=>{const d=document.createElement('button');d.ariaLabel='Slide '+(i+1);d.onclick=()=>show(i);$('.dots').append(d);dots.push(d)});
  show(0); setInterval(()=>show((now+1)%slides.length),5000);
}
const f=new URLSearchParams(location.search).get('f'); if(f&&$('.filters')) filter(f);
$('#menu').onclick=()=>$('nav').classList.toggle('open');
save();
