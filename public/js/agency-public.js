/* Progressive enhancement: links and native form POST work without JS. */
document.querySelectorAll('[data-pz-filter]').forEach(group=>{
 const buttons=[...group.querySelectorAll('button[data-value]')];
 const container=document.getElementById(group.dataset.pzFilter);
 if(!container||!buttons.length)return;
 const panels=[...container.querySelectorAll('[data-pz-category]')];
 const select=value=>{buttons.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.value===value)));panels.forEach(p=>p.hidden=value!=='all'&&p.dataset.pzCategory!==value);};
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

/* Animate on entry only; content stays visible without JavaScript or with reduced motion. */
if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
 const observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('pz-reveal');observer.unobserve(entry.target);}});},{threshold:.12});
 document.querySelectorAll('.pz-core-card,.pz-feature-grid>a,.pz-industries>a,.pz-catalog-grid>a,.pz-quote-grid>div:first-child,.pz-tech-item,.pz-contact-options>a').forEach(el=>observer.observe(el));
}
