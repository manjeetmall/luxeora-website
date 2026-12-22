<?php if($MAXOFF): ?><dialog id="offer"><div class="box"><button type="button" class="x" aria-label="Close">✕</button>
<p class="eye">🎄 Christmas Festival Season</p><h2><small>UP TO</small><?= $MAXOFF ?>% OFF</h2><p>On selected jewelry.</p><a class="btn" href="#products" data-go="sale">Open the holiday deals</a></div></dialog>
<button type="button" id="tab">🎁 Holiday offer</button>
<script>
(function(){
var m=document.getElementById('offer'),box=m.querySelector('.box'),calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
function open(){
 if(m.open)return; m.showModal(); if(calm)return;
 ['l','r'].forEach(function(s){var c=document.createElement('i');c.className='curtain '+s;box.appendChild(c);setTimeout(function(){c.remove()},2200)});
 setTimeout(function(){for(var i=0;i<60;i++)(function(i){
  var g=document.createElement('span');g.className='gift';g.textContent=['🎁','🎀','✨','💍'][i%4];m.appendChild(g);
  var x=(Math.random()-.5)*innerWidth,y=(Math.random()-.6)*innerHeight*.8;
  g.animate([{transform:'none',opacity:1},{transform:'translate('+x+'px,'+y+'px) rotate(300deg)',opacity:1,offset:.55},{transform:'translate('+x+'px,'+(y+280)+'px) rotate(600deg)',opacity:0}],{duration:2600+Math.random()*900,fill:'forwards'}).onfinish=function(){g.remove()};
 })(i)},800);
}
m.querySelector('.x').onclick=function(){m.close()};
m.querySelector('.btn').addEventListener('click',function(){m.close()});
document.getElementById('tab').onclick=open;
setTimeout(open,3000);
})();
</script><?php endif ?>
