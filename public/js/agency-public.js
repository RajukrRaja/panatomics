/* Progressive enhancement: links and native form POST work without JS. */
document.querySelectorAll('[data-pz-filter]').forEach(group=>{
 const buttons=[...group.querySelectorAll('button[data-value]')];
 const container=document.getElementById(group.dataset.pzFilter);
 if(!container||!buttons.length)return;
 const panels=[...container.querySelectorAll('[data-pz-category]')];
 const select=value=>{buttons.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.value===value)));panels.forEach(p=>{const wasHidden=p.hidden;p.hidden=value!=='all'&&p.dataset.pzCategory!==value;if(wasHidden&&!p.hidden){p.classList.remove('pz-switch-in');requestAnimationFrame(()=>p.classList.add('pz-switch-in'));}});};
 buttons.forEach(b=>b.addEventListener('click',()=>select(b.dataset.value)));
 group.hidden=false;select(buttons[0].dataset.value);
});
document.querySelectorAll('form[data-pz-enquiry]').forEach(form=>{
 const status=form.querySelector('[role="status"]'),button=form.querySelector('button[type="submit"]');
 if(!status||!button)return;
 let busy=false;
 form.addEventListener('submit',async(event)=>{
  event.preventDefault();if(busy||!form.reportValidity())return;
  busy=true;button.disabled=true;const original=button.textContent;button.textContent='Sending…';status.textContent='';status.removeAttribute('data-error');
  try{
   const response=await fetch(form.action,{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'},body:new FormData(form)});
   const data=await response.json().catch(()=>null);
   if(!response.ok||!data)throw Error(data?.errors?Object.values(data.errors).flat().join(' '):data?.message||'Unable to submit your enquiry. Please try again.');
   status.textContent=data.message||'Your enquiry has been received.';form.reset();
   if(typeof window.gtag==='function'){try{if(form.dataset.googleAds&&form.dataset.googleAdsLabel)window.gtag('event','conversion',{send_to:form.dataset.googleAds+'/'+form.dataset.googleAdsLabel});if(form.dataset.googleAnalytics)window.gtag('event','generate_lead');}catch(_){}}
  }catch(error){status.dataset.error='true';status.textContent=error.message||'Unable to send. Please try again.';}
  finally{busy=false;button.disabled=false;button.textContent=original;}
 });
});


/* Motion is optional, paused off-screen and disabled for reduced-motion preferences. */
(()=>{
 const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');
 const fine=window.matchMedia('(hover: hover) and (pointer: fine)');
 const canvases=[...document.querySelectorAll('[data-pz-canvas]')];
 const controls=[...document.querySelectorAll('[data-pz-motion-toggle]')];
 let paused=false;try{paused=sessionStorage.getItem('pz-motion-paused')==='1';}catch(_){}
 const active=()=>!paused&&!reduced.matches&&!document.hidden;
 const sync=()=>{document.body.classList.toggle('pz-motion-paused',paused||reduced.matches);controls.forEach(button=>{button.hidden=reduced.matches;button.setAttribute('aria-pressed',String(paused));button.textContent=paused?'Resume animations':'Pause animations';});};
 controls.forEach(button=>button.addEventListener('click',()=>{paused=!paused;try{sessionStorage.setItem('pz-motion-paused',paused?'1':'0');}catch(_){}sync();scenes.forEach(scene=>scene.wake());}));
 const scenes=canvases.map(canvas=>{
  const ctx=canvas.getContext('2d');if(!ctx)return{wake(){}};
  const parent=canvas.parentElement;let width=0,height=0,particles=[],frame=0,inView=!('IntersectionObserver' in window),last=0;
  const pointer={x:-9999,y:-9999};
  const resize=()=>{const box=parent.getBoundingClientRect();width=box.width;height=box.height;const ratio=Math.min(devicePixelRatio||1,1.5);canvas.width=Math.max(1,Math.round(width*ratio));canvas.height=Math.max(1,Math.round(height*ratio));ctx.setTransform(ratio,0,0,ratio,0,0);const n=Math.min(46,Math.max(15,Math.round(width*height/20000)));particles=Array.from({length:n},()=>({x:Math.random()*width,y:Math.random()*height,vx:(Math.random()-.5)*.28,vy:(Math.random()-.5)*.28,r:.7+Math.random()*1.7,hue:[260,285,205,325][Math.floor(Math.random()*4)]}));};
  const tick=t=>{frame=0;if(!active()||!inView)return;if(t-last<30){frame=requestAnimationFrame(tick);return;}last=t;ctx.clearRect(0,0,width,height);
   for(let i=0;i<particles.length;i++){const p=particles[i];p.x=(p.x+p.vx+width)%width;p.y=(p.y+p.vy+height)%height;
    for(let j=i+1;j<particles.length;j++){const q=particles[j],distance=Math.hypot(p.x-q.x,p.y-q.y);if(distance<115){ctx.strokeStyle='rgba(174,151,255,'+((1-distance/115)*.23)+')';ctx.lineWidth=.7;ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(q.x,q.y);ctx.stroke();}}
    const pointerDistance=Math.hypot(p.x-pointer.x,p.y-pointer.y);if(pointerDistance<150){ctx.strokeStyle='rgba(237,165,236,'+((1-pointerDistance/150)*.36)+')';ctx.lineWidth=1;ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(pointer.x,pointer.y);ctx.stroke();}
    ctx.fillStyle='hsla('+p.hue+',90%,79%,.75)';ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fill();
   }frame=requestAnimationFrame(tick);
  };
  const wake=()=>{if(active()&&inView&&!frame&&width&&height)frame=requestAnimationFrame(tick);else if(!active()&&frame){cancelAnimationFrame(frame);frame=0;}};
  if('ResizeObserver' in window)new ResizeObserver(()=>{resize();wake();}).observe(parent);else window.addEventListener('resize',()=>{resize();wake();},{passive:true});
  resize();if('IntersectionObserver' in window)new IntersectionObserver(entries=>{inView=entries[0].isIntersecting;if(!inView&&frame){cancelAnimationFrame(frame);frame=0;}wake();},{rootMargin:'80px'}).observe(parent);
  parent.addEventListener('pointermove',e=>{if(!fine.matches)return;const rect=parent.getBoundingClientRect();pointer.x=e.clientX-rect.left;pointer.y=e.clientY-rect.top;},{passive:true});
  parent.addEventListener('pointerleave',()=>{pointer.x=pointer.y=-9999;});wake();return{wake};
 });
 sync();if('IntersectionObserver' in window){const marqueeObserver=new IntersectionObserver(entries=>entries.forEach(entry=>entry.target.classList.toggle('pz-offscreen',!entry.isIntersecting)));document.querySelectorAll('[data-pz-marquee]').forEach(el=>marqueeObserver.observe(el));}reduced.addEventListener?.('change',()=>{sync();scenes.forEach(scene=>scene.wake());});document.addEventListener('visibilitychange',()=>scenes.forEach(scene=>scene.wake()));
 if('IntersectionObserver' in window&&!reduced.matches){const observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){if(active())entry.target.classList.add('pz-motion-enter');observer.unobserve(entry.target);}});},{threshold:.12});
 document.querySelectorAll('.pz-core-card,.pz-industries>a,.pz-catalog-grid>a,.pz-quote-grid>div:first-child,.pz-contact-options>a,.process-list>li,.insights-grid>.insight') .forEach((el,index)=>{if(el.hasAttribute('data-aos'))return;el.style.setProperty('--pz-delay',(index%3)*75+'ms');observer.observe(el);});}
 document.querySelectorAll('[data-pz-tilt]').forEach(el=>{let rect=null;el.addEventListener('pointerenter',()=>{if(active()&&fine.matches)rect=el.getBoundingClientRect();});el.addEventListener('pointermove',e=>{if(!active()||!fine.matches||!rect)return;const x=(e.clientX-rect.left)/rect.width-.5,y=(e.clientY-rect.top)/rect.height-.5;el.style.setProperty('--pz-rx',(-y*8)+'deg');el.style.setProperty('--pz-ry',(x*8)+'deg');el.classList.add('pz-tilting');},{passive:true});el.addEventListener('pointerleave',()=>{rect=null;el.classList.remove('pz-tilting');});});
})();

/* Client-side discovery and project planning. Nothing is submitted until the visitor sends the form. */
document.querySelectorAll('[data-pz-planner]').forEach(planner=>{
 const service=planner.querySelector('[data-pz-plan-service]'),scope=planner.querySelector('[data-pz-plan-scope]'),features=[...planner.querySelectorAll('[data-pz-plan-feature]')],title=planner.querySelector('[data-pz-plan-title]'),price=planner.querySelector('[data-pz-plan-price]'),summary=planner.querySelector('[data-pz-plan-summary]'),apply=planner.querySelector('[data-pz-plan-apply]');
 if(!service||!scope||!title||!price||!summary||!apply)return;
 const describe=()=>{const selected=features.filter(f=>f.checked).map(f=>f.value);return scope.value+(selected.length?' · '+selected.join(', '):' · Features to be discussed');};
 const update=()=>{const option=service.selectedOptions[0];title.textContent=service.value||'Choose a service';price.textContent=option?.dataset.price?'From '+option.dataset.price:'Request a quote';summary.textContent=service.value?describe():'Choose your requirements to prepare an enquiry.';apply.disabled=!service.value;};
 [service,scope,...features].forEach(el=>el.addEventListener('change',update));update();
 apply.addEventListener('click',()=>{const form=document.querySelector('#project-quote form[data-pz-enquiry]');if(!form)return;const target=form.querySelector('[name="service"]'),message=form.querySelector('[name="message"]');if(target&&[...target.options].some(o=>o.value===service.value)){target.value=service.value;target.dispatchEvent(new Event('change',{bubbles:true}));}if(message){const brief='Project planner: '+service.value+' — '+describe();if(!message.value.includes(brief)){const next=(message.value.trim()?message.value.trim()+'\n\n':'')+brief;if(next.length<=message.maxLength)message.value=next;}}document.getElementById('project-quote')?.scrollIntoView({behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});target?.focus({preventScroll:true});});
});
document.querySelectorAll('[data-pz-directory]').forEach(directory=>{
 const input=directory.querySelector('[data-pz-search]'),status=directory.querySelector('[data-pz-search-status]'),entries=[...directory.querySelectorAll('[data-pz-service-entry]')];if(!input||!status)return;
 const filter=()=>{const query=input.value.trim().toLowerCase().split(/\s+/).filter(Boolean);let count=0;entries.forEach(entry=>{const text=entry.textContent.toLowerCase();entry.hidden=!query.every(word=>text.includes(word));if(!entry.hidden)count++;});status.textContent=count+' of '+entries.length+' services'+(count===0?' — try another search.':'');};
 input.addEventListener('input',filter);filter();
});
document.querySelectorAll('[data-pz-checklist]').forEach(checklist=>{
 const items=[...checklist.querySelectorAll('[data-pz-checklist-item]')],label=checklist.querySelector('[data-pz-checklist-label]'),progress=checklist.querySelector('[data-pz-checklist-progress]');if(!label||!progress)return;
 const update=()=>{const count=items.filter(item=>item.checked).length;progress.max=items.length;progress.value=count;label.textContent=count+' of '+items.length+' complete';};items.forEach(item=>item.addEventListener('change',update));update();
});

/* Locally bundled AOS: content is visible if JS is unavailable or motion is paused. */
(()=>{if(!window.AOS||!document.body.classList.contains('pz-home'))return;const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');if(reduced.matches||document.body.classList.contains('pz-motion-paused'))return;document.querySelectorAll('.pz-expanded-heading,.pz-center,.pz-quote-grid>div:first-child,.pz-tech h2,.process-list>li,.pz-industries>a,.pz-prep-grid>article').forEach((el,i)=>{if(!el.hasAttribute('data-aos')){el.setAttribute('data-aos','fade-up');el.setAttribute('data-aos-delay',String((i%3)*60));}});try{window.AOS.init({once:true,offset:45,duration:650,easing:'ease-out-cubic',anchorPlacement:'top-bottom'});document.body.classList.add('pz-aos-ready');document.querySelectorAll('[data-pz-filter]').forEach(el=>el.addEventListener('click',()=>requestAnimationFrame(()=>window.AOS.refresh())));window.addEventListener('load',()=>window.AOS.refresh(),{once:true});}catch(_){document.body.classList.remove('pz-aos-ready');}})();
