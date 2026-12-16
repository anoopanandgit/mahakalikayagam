(() => {
 const hero=document.getElementById('divineHero');
 const canvas=document.getElementById('blessingParticles');
 const button=document.getElementById('motionToggle');
 if(!hero||!canvas)return;
 const ctx=canvas.getContext('2d');
 let w=0,h=0,dpr=1,raf=0,last=0,elapsed=0,paused=false;
 const particles=[];
 const rand=(a,b)=>a+Math.random()*(b-a);
 function resize(){
   const r=hero.getBoundingClientRect();w=r.width;h=r.height;dpr=Math.min(devicePixelRatio||1,2);
   canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);
   canvas.style.width=w+'px';canvas.style.height=h+'px';ctx.setTransform(dpr,0,0,dpr,0,0);
   particles.length=0;
   const n=matchMedia('(max-width:560px)').matches?65:105;
   for(let i=0;i<n;i++)particles.push(makeParticle(true));
 }
 function makeParticle(initial=false){
   const mobile=matchMedia('(max-width:560px)').matches;
   // The goddess sits in the right half; particles bloom around her halo and descend gently.
   const cx=w*(mobile?.67:.75), cy=h*(mobile?.67:.37);
   return {
     x:cx+rand(-w*.105,w*.105),
     y:cy+rand(-h*.18,h*.27),
     vx:rand(-10,10),vy:rand(-14,16),
     r:rand(.7,2.4),life:initial?rand(0,1):0,
     duration:rand(2.8,6.2),phase:rand(0,Math.PI*2),
     hue:Math.random()>.5?'#fff5c9':'#ffd36b',
     twinkle:rand(1.4,4.5)
   };
 }
 function drawSpark(x,y,r,alpha){
   ctx.save();ctx.globalAlpha=alpha;ctx.strokeStyle='#fff5ca';ctx.fillStyle='#ffe49a';
   ctx.lineWidth=.8;ctx.beginPath();ctx.arc(x,y,r*.5,0,Math.PI*2);ctx.fill();
   ctx.beginPath();ctx.moveTo(x-r*2.1,y);ctx.lineTo(x+r*2.1,y);ctx.moveTo(x,y-r*2.1);ctx.lineTo(x,y+r*2.1);ctx.stroke();
   ctx.restore();
 }
 function render(t){
   if(!last)last=t;const dt=Math.min((t-last)/1000,.04);last=t;elapsed+=dt;
   ctx.clearRect(0,0,w,h);
   particles.forEach((p,i)=>{
     p.life+=dt/p.duration;
     if(p.life>=1){particles[i]=makeParticle();return;}
     const fade=Math.min(1,p.life*5,(1-p.life)*4);
     const sway=Math.sin(elapsed*.8+p.phase)*9;
     const x=p.x+p.vx*elapsed*.18+sway*p.life;
     const y=p.y+p.vy*elapsed*.35+(p.life*p.life*h*.07);
     const pulse=(Math.sin(elapsed*p.twinkle+p.phase)+1)/2;
     const alpha=fade*(.25+.65*pulse);
     const radius=p.r*(.8+pulse*.7);
     const glow=ctx.createRadialGradient(x,y,0,x,y,radius*5);
     glow.addColorStop(0,p.hue+'cc');glow.addColorStop(1,p.hue+'00');
     ctx.fillStyle=glow;ctx.globalAlpha=alpha*.75;ctx.beginPath();ctx.arc(x,y,radius*5,0,Math.PI*2);ctx.fill();
     ctx.globalAlpha=alpha;ctx.fillStyle=p.hue;ctx.beginPath();ctx.arc(x,y,radius,0,Math.PI*2);ctx.fill();
     if(i%8===0&&pulse>.7)drawSpark(x,y,radius*1.7,alpha*.75);
   });
   ctx.globalAlpha=1;
   raf=requestAnimationFrame(render);
 }
 function start(){if(!raf)raf=requestAnimationFrame(render)}
 function stop(){if(raf){cancelAnimationFrame(raf);raf=0}}
 button?.addEventListener('click',()=>{
   paused=!paused;hero.classList.toggle('paused',paused);
   button.setAttribute('aria-pressed',String(paused));
   button.querySelector('.icon').textContent=paused?'▶':'Ⅱ';
   button.querySelector('.label').textContent=paused?'ആനിമേഷൻ ആരംഭിക്കുക':'ആനിമേഷൻ നിർത്തുക';
   if(paused)stop();else{last=0;start()}
 });
 const reduce=matchMedia('(prefers-reduced-motion: reduce)');
 resize();window.addEventListener('resize',resize,{passive:true});
 if(reduce.matches){
   paused=true;hero.classList.add('paused');
   button?.setAttribute('aria-pressed','true');
   if(button){button.querySelector('.icon').textContent='▶';button.querySelector('.label').textContent='ആനിമേഷൻ ആരംഭിക്കുക'}
 }else start();

 if(matchMedia('(pointer:fine)').matches&&!reduce.matches){
   const bg=hero.querySelector('.scene-bg');
   hero.addEventListener('pointermove',e=>{
     if(paused)return;const r=hero.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
     bg.style.transform=`scale(1.04) translate3d(${x*-6}px,${y*-5}px,0)`;
   });
   hero.addEventListener('pointerleave',()=>{bg.style.transform=''});
 }
})();