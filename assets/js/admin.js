document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('[data-confirm]').forEach(el=>{
  el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm))e.preventDefault();});
 });
 document.querySelectorAll('textarea').forEach(el=>{
  el.addEventListener('input',()=>{el.style.height='auto';el.style.height=el.scrollHeight+'px';});
 });
});
