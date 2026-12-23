/* AKS Clinic LP – custom.js (contact values come from index.php settings) */
(function(){
const CFG=window.SITE_CONFIG||{};
const WA_NUM=CFG.whatsappNumber;
const WA_TEXT=CFG.whatsappText;
const waLink=t=>'https://wa.me/'+WA_NUM+'?text='+encodeURIComponent(t);
// WhatsApp button links are rendered by PHP (index.php settings)

const ask=[
['Who does the surgery?','Dr. Akhilendra Singh does hairline design, local anaesthesia, slit making and graft extraction. OT technicians implant under his supervision.','Is it the doctor or a technician?'],
["Surgeon's qualification",'MD Dermatology, PGIMER Chandigarh · Reg. No. DMC/R/4224','Ask for degree and registration'],
['Graft plan','Written plan, 1,800–4,500+ grafts by stage','Is the graft count given in writing?'],
['Density','40–60 grafts/cm²','What density is planned?'],
['Weak donor area','Body or beard hair in the same session','Scalp only?'],
['Donor preservation','Careful extraction – donor hair is not renewable','How is the donor area protected?'],
['Technique choice','FUE / DHT / FUT, chosen for you','One technique for everyone?'],
['Instruments','Precision instruments + magnification to reduce graft wastage','What magnification is used?'],
['Recovery & results','About 2 days back to routine for most patients; full result at 10–12 months','Is the timeline explained up front?'],
['Cost','Written quote before surgery','Any hidden charges?'],
['Follow-ups','Monthly follow-ups with the same doctor, online or offline, till results','How many follow-ups are included?']
];
const esc=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;');
document.getElementById('ask').innerHTML=ask.map(r=>'<tr><td>'+esc(r[0])+'</td><td class="aks">'+esc(r[1])+'</td><td>'+esc(r[2])+'</td></tr>').join('');

const faq=[
['Can you correct a hair transplant done at another clinic?','Yes. Dr. Akhilendra Singh has done 300+ corrective surgeries – redesigning hairlines, adding density and correcting graft angles, after a careful check of your donor area.'],
['How is my donor area protected?','Your graft count is matched to what your donor area can safely give, extraction is spread evenly, and body or beard hair can be used if the scalp donor is weak.'],
['Where is AKS Clinic in Gurgaon?','AKS Clinic is at '+CFG.address+'.'],
['Who is Dr. Akhilendra Singh?','Dr. Akhilendra Singh is the founder of AKS Clinic – MD Dermatology from PGIMER Chandigarh (Reg. No. DMC/R/4224) with 16+ years in hair transplantation.'],
['Does Dr. Akhilendra Singh do the surgery himself?','Yes. He does hairline design, local anaesthesia, slit making and graft extraction. OT technicians implant the grafts under his supervision.'],
['What is the hair transplant cost at AKS Clinic?','Hair transplant at AKS Clinic starts at ₹99,999*. The final cost depends on grafts, donor area and technique, and is given as a written quote before surgery.'],
['Is the consultation at AKS Clinic free?','Yes. It includes a scalp and donor check, an AI 3D hairline preview, and a written graft plan and quote.'],
['Is AKS Clinic the same as AK Clinics?','No. AKS Clinic is a separate hair transplant clinic, founded by Dr. Akhilendra Singh, at Sushant Lok 1, Sector 43, Gurugram.'],
['How are AKS Clinic reviews?','AKS Clinic is rated 4.9★ on Google and 5.0★ on Practo, with 1,662 patient stories on Practo.'],
['When will I see results?','Visible growth from month 3–4, full result at 10–12 months.']
];
document.getElementById('faq').innerHTML=faq.map(f=>'<details><summary>'+esc(f[0])+'</summary><p>'+esc(f[1])+'</p></details>').join('');

/* ---- Attribution: keep UTM / click IDs from the landing URL for this visit ---- */
const TRACK_KEYS=['utm_source','utm_medium','utm_campaign','utm_term','utm_content','utm_id','gclid','gbraid','wbraid','fbclid','msclkid','campaign_id','adgroup_id','ad_id','keyword'];
const ATTR_KEY='aks_attr';
let attr={};
try{attr=JSON.parse(sessionStorage.getItem(ATTR_KEY)||'{}')}catch(_){}
const qs=new URLSearchParams(location.search);
if(TRACK_KEYS.some(k=>qs.get(k))||qs.get('gad_campaignid')||qs.get('gad_adgroupid')){
attr={};TRACK_KEYS.forEach(k=>{const v=qs.get(k);if(v)attr[k]=v});
if(!attr.campaign_id&&qs.get('gad_campaignid'))attr.campaign_id=qs.get('gad_campaignid');
if(!attr.adgroup_id&&qs.get('gad_adgroupid'))attr.adgroup_id=qs.get('gad_adgroupid');
attr.landing_page_url=location.href;attr.referrer_url=document.referrer||'';
}
if(!attr.landing_page_url){attr.landing_page_url=location.href;attr.referrer_url=document.referrer||''}
if(attr.fbclid&&!attr.fbc_ts)attr.fbc_ts=Date.now();
try{sessionStorage.setItem(ATTR_KEY,JSON.stringify(attr))}catch(_){}
const cookie=n=>{const m=document.cookie.match('(?:^|; )'+n+'=([^;]*)');return m?decodeURIComponent(m[1]):''};
const device=()=>/iPad|Tablet/i.test(navigator.userAgent)?'tablet':(/Mobi|Android|iPhone/i.test(navigator.userAgent)?'mobile':'desktop');

const form=document.getElementById('assessment');
const statusEl=document.getElementById('form-status');
const showStatus=(t,ok)=>{statusEl.hidden=false;statusEl.textContent=t;statusEl.style.color=ok?'#1E8E3E':'#C0392B'};
const NAME_RE=/^[A-Za-z][A-Za-z .']{1,49}$/;
const nameIn=form.elements['f-name'],phoneIn=form.elements['f-phone'];
// Name: letters, spaces, dot, apostrophe only (no digits / symbols)
nameIn.addEventListener('input',()=>{const v=nameIn.value.replace(/[^A-Za-z .']/g,'').replace(/\s{2,}/g,' ').slice(0,50);if(v!==nameIn.value)nameIn.value=v});
// Mobile: digits only, max 10 (a pasted +91 / leading 0 is removed)
phoneIn.addEventListener('input',()=>{let d=phoneIn.value.replace(/\D/g,'');if(d.length>10&&d.startsWith('91'))d=d.slice(2);if(d.length>10&&d[0]==='0')d=d.slice(1);d=d.slice(0,10);if(d!==phoneIn.value)phoneIn.value=d});
let sending=false;
form.addEventListener('submit',e=>{
e.preventDefault();
if(sending)return;
const F=form.elements,name=F['f-name'].value.trim().replace(/\s+/g,' '),phone=F['f-phone'].value.replace(/\D/g,''),concern=F['f-country'].value;
if(!NAME_RE.test(name)){F['f-name'].focus();showStatus('Please enter your full name (letters only, at least 2 characters).');return}
if(phone.length!==10){F['f-phone'].focus();showStatus('Mobile number must be exactly 10 digits.');return}
if(!/^[6-9]/.test(phone)){F['f-phone'].focus();showStatus('Please enter a valid Indian mobile number starting with 6, 7, 8 or 9.');return}
if(/(\d)\1{7,}/.test(phone)){F['f-phone'].focus();showStatus('Please enter a real mobile number.');return}
const data={name,phone,concern,website:F['website'].value,device:device()};
Object.keys(attr).forEach(k=>{if(k!=='fbc_ts')data[k]=attr[k]});
data.fbp=cookie('_fbp');
data.fbc=cookie('_fbc')||(attr.fbclid?'fb.1.'+attr.fbc_ts+'.'+attr.fbclid:'');
sending=true;
const btn=form.querySelector('button[type=submit]');btn.disabled=true;
showStatus('Submitting…',true);
fetch('crm.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),keepalive:true})
.then(r=>r.json().catch(()=>({ok:false})).then(j=>({ok:r.ok&&j.ok,j})))
.then(({ok,j})=>{
if(ok){
showStatus('Thank you! Your request is received.',true);
form.reset();
if(window.gtag){gtag('event','generate_lead',{concern:concern})}
try{sessionStorage.setItem('aks_lead_ok','1')}catch(_){}
location.href='thank-you.php';
return;
}
showStatus((j&&j.error)||'Could not submit right now. Please call or WhatsApp us.');sending=false;btn.disabled=false;
})
.catch(()=>{showStatus('Network error. Please call or WhatsApp us.');sending=false;btn.disabled=false});
});

const gal=document.getElementById('gal');
const step=d=>gal.scrollBy({left:d*gal.clientWidth*0.8,behavior:'smooth'});
document.getElementById('gprev').onclick=()=>step(-1);
document.getElementById('gnext').onclick=()=>step(1);
gal.addEventListener('keydown',e=>{if(e.key==='ArrowRight')step(1);if(e.key==='ArrowLeft')step(-1)});
const bagal=document.getElementById('bagal');
if(bagal){const bstep=d=>bagal.scrollBy({left:d*bagal.clientWidth*0.8,behavior:'smooth'});
document.getElementById('bprev').onclick=()=>bstep(-1);
document.getElementById('bnext').onclick=()=>bstep(1);
bagal.addEventListener('keydown',e=>{if(e.key==='ArrowRight')bstep(1);if(e.key==='ArrowLeft')bstep(-1)});}

/* ---- Call / WhatsApp popup: capture the number, send to CRM, then open tel:/wa.me ---- */
(function(){
const callBox=document.getElementById('callPopup'),waBox=document.getElementById('whatsappPopup');
if(!callBox||!waBox)return;
const callPhone=document.getElementById('callPopupPhone'),waPhone=document.getElementById('whatsappPopupPhone');
const callBtn=document.getElementById('callPopupSubmit'),waBtn=document.getElementById('whatsappPopupSubmit');
let callLink='',waLink='';
function openCallPopup(el){callLink=el.getAttribute('href')||callLink;waBox.style.display='none';callBox.style.display='block';callPhone.focus();}
function openWaPopup(el){waLink=el.getAttribute('href')||waLink;callBox.style.display='none';waBox.style.display='block';waPhone.focus();}
window.closeCallPopup=()=>{callBox.style.display='none'};
window.closeWhatsappPopup=()=>{waBox.style.display='none'};
document.querySelectorAll('.call_popup_open').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();openCallPopup(a)}));
document.querySelectorAll('.whatsapp_popup_open').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();openWaPopup(a)}));
function bindPhone(input,btn){input.addEventListener('input',()=>{let d=input.value.replace(/\D/g,'').slice(0,10);if(input.value!==d)input.value=d;btn.style.display=d.length===10?'block':'none'})}
bindPhone(callPhone,callBtn);bindPhone(waPhone,waBtn);
function sendToCrm(cta,phone,ctaLink){
const data={cta,phone,cta_link:ctaLink,landing_page:location.href,referrer:document.referrer||'',device:device()};
Object.keys(attr).forEach(k=>{if(k!=='fbc_ts')data[k]=attr[k]});
data.fbp=cookie('_fbp');
data.fbc=cookie('_fbc')||(attr.fbclid?'fb.1.'+attr.fbc_ts+'.'+attr.fbclid:'');
return fetch('popup-submit.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)}).catch(()=>{});
}
callBtn.addEventListener('click',()=>{
const phone=callPhone.value;
if(phone.length!==10||!/^[6-9]/.test(phone))return;
callBtn.disabled=true;
sendToCrm('call',phone,callLink).then(()=>{
callBtn.disabled=false;callBox.style.display='none';callPhone.value='';callBtn.style.display='none';
window.location.assign(callLink);
});
});
waBtn.addEventListener('click',()=>{
const phone=waPhone.value;
if(phone.length!==10||!/^[6-9]/.test(phone))return;
waBtn.disabled=true;
sendToCrm('whatsapp',phone,waLink).then(()=>{
waBtn.disabled=false;waBox.style.display='none';waPhone.value='';waBtn.style.display='none';
window.location.href=waLink;
});
});
})();
})();
