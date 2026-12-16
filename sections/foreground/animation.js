(() => {
 const hero=document.getElementById('ritualHero');
 const field=document.getElementById('fallingLeaves');
 const button=document.getElementById('motionButton');
 if(!hero||!field)return;
 const mobile=matchMedia('(max-width:600px)').matches;
 const count=mobile?10:20;
 for(let i=0;i<count;i++){
   const leaf=document.createElement('span');
   leaf.className='leaf';
   leaf.style.setProperty('--x',`${4+Math.random()*90}%`);
   leaf.style.setProperty('--y',`${-10+Math.random()*55}%`);
   leaf.style.setProperty('--size',`${8+Math.random()*15}px`);
   leaf.style.setProperty('--duration',`${7+Math.random()*10}s`);
   leaf.style.setProperty('--delay',`${-Math.random()*16}s`);
   field.appendChild(leaf);
 }
 button?.addEventListener('click',()=>{
   const paused=hero.classList.toggle('paused');
   button.setAttribute('aria-pressed',String(paused));
   button.querySelector('.motion-icon').textContent=paused?'▶':'Ⅱ';
   button.querySelector('.motion-label').textContent=paused?'ആനിമേഷൻ ആരംഭിക്കുക':'ആനിമേഷൻ നിർത്തുക';
 });
 if(matchMedia('(prefers-reduced-motion: reduce)').matches){
   hero.classList.add('paused');
   if(button){button.setAttribute('aria-pressed','true');button.querySelector('.motion-icon').textContent='▶';button.querySelector('.motion-label').textContent='ആനിമേഷൻ ആരംഭിക്കുക';}
 }
 if(matchMedia('(pointer:fine)').matches&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
   const bg=hero.querySelector('.scene-background');
   hero.addEventListener('pointermove',e=>{
     if(hero.classList.contains('paused'))return;
     const r=hero.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
     bg.style.transform=`scale(1.04) translate3d(${x*-8}px,${y*-6}px,0)`;
   });
   hero.addEventListener('pointerleave',()=>{bg.style.transform='';});
 }
})();