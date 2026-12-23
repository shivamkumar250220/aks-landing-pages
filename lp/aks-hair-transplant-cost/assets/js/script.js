(function(){
 window.dataLayer=window.dataLayer||[];
 var V=document.body.getAttribute('data-variant');
 function ev(n,x){var o={event:n,lp_variant:V};for(var k in x)o[k]=x[k];dataLayer.push(o);}
 document.addEventListener('click',function(e){
  var a=e.target.closest('a');if(!a)return;var h=a.getAttribute('href')||'';
  if(h.indexOf('tel:')===0)ev('lp_call_click',{cta_location:a.className});
  else if(h.indexOf('wa.me')>-1)ev('lp_whatsapp_click',{cta_location:a.className});
  else if(h==='#lead'){ev('lp_cta_to_form',{});setTimeout(function(){var n=document.getElementById('f_name');if(n)n.focus({preventScroll:true});},500);}
 });
 // capture click ids
 var q=new URLSearchParams(location.search),src=[];['gclid','utm_source','utm_campaign','utm_term','utm_content'].forEach(function(k){if(q.get(k))src.push(k+'='+q.get(k));});
 var f=document.getElementById('leadForm');
 if(f){
  var fn=f.querySelector('[name=name]'),fm=f.querySelector('[name=mobile]'),fc=f.querySelector('[name=concern]');
  function setErr(el,msg){var box=el.closest('.ph')||el;var e=box.nextElementSibling;if(!e||!e.classList.contains('ferr')){e=document.createElement('p');e.className='ferr';box.parentNode.insertBefore(e,box.nextSibling);}
   e.textContent=msg;e.style.display=msg?'block':'none';el.classList.toggle('invalid',!!msg);box.classList.toggle('invalid',!!msg);el.setAttribute('aria-invalid',msg?'true':'false');}
  function cleanPhone(v){v=(v||'').replace(/\D/g,'');if(v.length>10)v=v.replace(/^(91|0)/,'');return v.slice(0,10);}
  function vName(){var v=fn.value.trim();var m=!v?'Please enter your name':(v.length<2||!/^[A-Za-z\u0900-\u097F][A-Za-z\u0900-\u097F .'-]*$/.test(v))?'Please enter a valid name (letters only)':'';setErr(fn,m);return !m;}
  function vMobile(){var v=fm.value;var m=!v?'Please enter your mobile number':!/^\d{10}$/.test(v)?'Mobile number must be exactly 10 digits':!/^[6-9]/.test(v)?'Please enter a valid Indian mobile number':'';setErr(fm,m);return !m;}
  function vConcern(){var m=fc.value?'':'Please select your concern';setErr(fc,m);return !m;}
  fn.addEventListener('input',function(){if(fn.classList.contains('invalid'))vName();});
  fm.setAttribute('maxlength','10');
  fm.addEventListener('input',function(){var c=cleanPhone(fm.value);if(fm.value!==c)fm.value=c;if(fm.classList.contains('invalid'))vMobile();});
  fm.addEventListener('keypress',function(e){if(e.key.length===1&&!/\d/.test(e.key))e.preventDefault();});
  fc.addEventListener('change',vConcern);
  f.addEventListener('submit',function(e){
   var a=vName(),b=vMobile(),c=vConcern();
   if(!(a&&b&&c)){e.preventDefault();(!a?fn:!b?fm:fc).focus();return;}
   f.querySelector('[name=message]').value='Concern: '+(fc.value||'Not specified')+' | LP: '+V+' ('+location.pathname+')'+(src.length?' | '+src.join(' & '):'');
   ev('lp_form_submit',{concern:fc.value});
   var bt=f.querySelector('button');bt.disabled=true;bt.textContent='Booking your slot…';
  });
 }
 // estimator
 document.querySelectorAll('.est').forEach(function(b){b.addEventListener('click',function(){
  document.querySelectorAll('.est').forEach(function(x){x.classList.remove('on')});b.classList.add('on');
  var o=document.getElementById('estOut');o.hidden=false;document.getElementById('estG').textContent=b.dataset.g+' grafts';
  var s=document.querySelector('[name=concern]');if(s){for(var i=0;i<s.options.length;i++){if(s.options[i].value===b.dataset.c)s.selectedIndex=i;}}
  ev('lp_estimator_use',{level:b.dataset.c});
 });});
 // sliders
 document.querySelectorAll('.slider').forEach(function(s){var t=s.querySelector('.track');
  function step(){var c=t.querySelector('.sl');return c?c.getBoundingClientRect().width+14:300;}
  s.querySelector('.prev').onclick=function(){t.scrollBy({left:-step(),behavior:'smooth'})};
  s.querySelector('.next').onclick=function(){t.scrollBy({left:step(),behavior:'smooth'})};
 });
 // reveal
 if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target);}})},{threshold:.12});
  document.querySelectorAll('.reveal').forEach(function(el){io.observe(el)});}else{document.querySelectorAll('.reveal').forEach(function(el){el.classList.add('in')});}
})();
