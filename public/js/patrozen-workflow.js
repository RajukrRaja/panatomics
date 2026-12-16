(function () {
'use strict';
function init() {
 document.querySelectorAll('[data-ptz-flow]').forEach(function(root) {
  var nodes=Array.from(root.querySelectorAll('[data-step]')), panels=Array.from(root.querySelectorAll('[data-stage]'));
  if(!nodes.length || nodes.length!==panels.length) return;
  function select(i,focus) {
   i=Math.max(0,Math.min(nodes.length-1,i));
   root.style.setProperty('--ptz-progress',(nodes.length>1?i/(nodes.length-1):0)*100+'%');
   nodes.forEach(function(node,j){node.setAttribute('aria-expanded',String(i===j));node.classList.toggle('is-active',i===j);node.classList.toggle('is-complete',j<i);panels[j].hidden=i!==j;});
   if(focus)nodes[i].focus();
  }
  nodes.forEach(function(node,i){node.addEventListener('click',function(){select(i,false);});node.addEventListener('keydown',function(e){var j=i;if(e.key==='ArrowRight'||e.key==='ArrowDown')j++;else if(e.key==='ArrowLeft'||e.key==='ArrowUp')j--;else if(e.key==='Home')j=0;else if(e.key==='End')j=nodes.length-1;else return;e.preventDefault();select(j,true);});});
  select(0,false);
 });
 function reveal(hash){if(!hash||hash==='#')return null;var target;try{target=document.getElementById(decodeURIComponent(hash.slice(1)));}catch(e){return null;}if(!target)return null;for(var p=target;p;p=p.parentElement){if(p.tagName==='DETAILS')p.open=true;}return target;}
 function refresh(){if(window.AOS&&typeof window.AOS.refresh==='function')window.AOS.refresh();}
 document.addEventListener('click',function(e){var a=e.target.closest('a[href^="#"]');if(a&&reveal(a.getAttribute('href')))refresh();},true);
 document.addEventListener('toggle',function(e){if(e.target.matches&&e.target.matches('details.ptz-fold'))refresh();},true);
 window.addEventListener('hashchange',function(){var t=reveal(location.hash);if(t)t.scrollIntoView({block:'start'});});
 var t=reveal(location.hash);if(t)requestAnimationFrame(function(){t.scrollIntoView({block:'start'});});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();