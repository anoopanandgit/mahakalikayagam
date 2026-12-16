(() => {
 const hero=document.getElementById('wealthHero');
 const canvas=document.getElementById('goldRain');
 const button=document.getElementById('motionToggle');
 if(!hero||!canvas)return;
 const ctx=canvas.getContext('2d');
 let width=0,height=0,dpr=1,raf=0,paused=false,last=0;
 const coins=[];
 const sparkles=[];
 const rand=(a,b)=>a+Math.random()*(b-a);
 function resize(){
   const r=hero.getBoundingClientRect(); dpr=Math.min(window.devicePixelRatio||1,2);
   width=r.width;height=r.height;
   canvas.width=Math.round(width*dpr);canvas.height=Math.round(height*dpr);
   canvas.style.width=width+'px';canvas.style.height=height+'px';
   ctx.setTransform(dpr,0,0,dpr,0,0);
   coins.length=0;sparkles.length=0;
   const mobile=matchMedia('(max-width:560px)').matches;
   const n=mobile?20:34;
   for(let i=0;i<n;i++){
     const phase=(i/n);
     coins.push({phase:phase, speed:rand(.45,.8), sway:rand(5,18), drift:rand(-.10,.10), size:rand(5.5,10), spin:rand(0,Math.PI*2), spinSpeed:rand(2.5,5.5), sparkle:Math.random()});
   }
   for(let i=0;i<40;i++) sparkles.push({x:rand(.68,.83),y:rand(.42,.82),r:rand(.7,2),phase:rand(0,6.28),speed:rand(1,3)});
 }
 function coin(x,y,size,angle,shine){
   ctx.save();ctx.translate(x,y);ctx.rotate(angle);
   const squash=.18+Math.abs(Math.cos(angle))*.82;
   ctx.scale(squash,1);
   const g=ctx.createRadialGradient(-size*.3,-size*.35,1,size*.1,size*.1,size*1.3);
   g.addColorStop(0,'#fff9c7');g.addColorStop(.22,'#ffdf69');g.addColorStop(.58,'#d99519');g.addColorStop(.82,'#a85d09');g.addColorStop(1,'#ffdb58');
   ctx.fillStyle=g;ctx.beginPath();ctx.ellipse(0,0,size*1.05,size*.72,0,0,Math.PI*2);ctx.fill();
   ctx.strokeStyle='#fff0a4';ctx.lineWidth=1;ctx.stroke();
   ctx.strokeStyle='#9b5b0b';ctx.lineWidth=.8;ctx.beginPath();ctx.ellipse(0,0,size*.72,size*.46,0,0,Math.PI*2);ctx.stroke();
   ctx.strokeStyle='#fff4b5';ctx.lineWidth=.75;ctx.beginPath();ctx.moveTo(-size*.35,0);ctx.lineTo(size*.35,0);ctx.moveTo(0,-size*.25);ctx.lineTo(0,size*.25);ctx.stroke();
   if(shine){ctx.globalAlpha=.65;ctx.fillStyle='#fffde2';ctx.beginPath();ctx.ellipse(-size*.28,-size*.24,size*.2,size*.11,-.5,0,Math.PI*2);ctx.fill();}
   ctx.restore();
 }
 let elapsed=0;
 function draw(t){
   if(!last)last=t;const dt=Math.min((t-last)/1000,.04);last=t;
   if(!paused)elapsed+=dt;
   ctx.clearRect(0,0,width,height);
   // The coin stream starts at the goddess's blessing hands and narrows into the existing gold pile.
   const mobile=matchMedia('(max-width:560px)').matches;
   const sx=width*(mobile?.73:.738), sy=height*(mobile?.405:.405);
   const ex=width*(mobile?.77:.765), ey=height*(mobile?.78:.765);
   coins.forEach((c,i)=>{
     const p=(c.phase+elapsed*c.speed*.19)%1;
     const curve=Math.sin(p*Math.PI*2+c.spin)*c.sway;
     const x=sx+(ex-sx)*p+curve+(p*p*width*c.drift);
     const y=sy+(ey-sy)*p;
     const size=c.size*(.72+.28*Math.sin(p*Math.PI));
     coin(x,y,size,c.spin+elapsed*c.spinSpeed,c.sparkle>.28||Math.sin(elapsed*4+i)>0.7);
     // small glimmer that travels with some coins
     if(i%3===0){
       const pulse=(Math.sin(elapsed*5+i*1.7)+1)/2;
       ctx.globalAlpha=.2+.65*pulse;ctx.fillStyle='#fff5ba';ctx.beginPath();ctx.arc(x-size*.5,y-size*.5,1.1+pulse*1.5,0,Math.PI*2);ctx.fill();ctx.globalAlpha=1;
     }
   });
   sparkles.forEach((s,i)=>{
     const pulse=(Math.sin(elapsed*s.speed+s.phase)+1)/2;
     const x=width*s.x+Math.sin(elapsed*.8+s.phase)*6;
     const y=height*s.y+Math.cos(elapsed*.9+s.phase)*8;
     ctx.globalAlpha=.12+.65*pulse;ctx.fillStyle='#fff2a3';
     ctx.beginPath();ctx.arc(x,y,s.r*(.6+pulse),0,Math.PI*2);ctx.fill();
     ctx.globalAlpha=.0;
   });
   ctx.globalAlpha=1;
   raf=requestAnimationFrame(draw);
 }
 function start(){if(!raf)raf=requestAnimationFrame(draw);}
 function stop(){if(raf){cancelAnimationFrame(raf);raf=0;}}
 button?.addEventListener('click',()=>{
   paused=!paused;hero.classList.toggle('paused',paused);
   button.setAttribute('aria-pressed',String(paused));
   button.querySelector('.icon').textContent=paused?'▶':'Ⅱ';
   button.querySelector('.label').textContent=paused?'ആനിമേഷൻ ആരംഭിക്കുക':'ആനിമേഷൻ നിർത്തുക';
   if(paused)stop();else{last=0;start();}
 });
 const reduce=matchMedia('(prefers-reduced-motion: reduce)');
 if(reduce.matches){paused=true;hero.classList.add('paused');if(button){button.setAttribute('aria-pressed','true');button.querySelector('.icon').textContent='▶';button.querySelector('.label').textContent='ആനിമേഷൻ ആരംഭിക്കുക';}}
 resize();window.addEventListener('resize',resize,{passive:true});
 if(!paused)start();
 // Gentle mouse parallax on desktop.
 if(matchMedia('(pointer:fine)').matches&&!reduce.matches){
   const bg=hero.querySelector('.background-art');
   hero.addEventListener('pointermove',e=>{
     if(paused)return;const r=hero.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
     bg.style.transform=`scale(1.04) translate3d(${x*-7}px,${y*-5}px,0)`;
   });
   hero.addEventListener('pointerleave',()=>{hero.querySelector('.background-art').style.transform='';});
 }
})();