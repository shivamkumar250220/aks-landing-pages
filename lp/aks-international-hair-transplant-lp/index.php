<?php
/* =========================================================
   SITE CONFIG – change numbers / text here only.
   Everything on the page (header, footer, buttons,
   mobile bar, WhatsApp links, form) uses these values.
   ========================================================= */
$phone_number      = '+918595300300';                 // used in tel: links
$phone_display     = '+91 85953 00300';               // shown on page
$whatsapp_number   = '918447894987';                  // country code + number, no + or spaces
$whatsapp_display  = '+91 84478 94987';               // shown on page
$whatsapp_message  = 'Hi, I want to Enquire about Hair Transplant In India';

$img = 'assets/images/';   // image folder
$ver = '1.9';              // bump to bust CSS/JS cache

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

/* Gallery: [file inside assets/images/gallery/, caption, alt] */
$gallery = [
  ['aks-celebrity-kishore-bhanushali.webp', 'Kishore Bhanushali', 'Kishore Bhanushali (Jr Dev Anand) hair transplant before and after at AKS Clinic'],
  ['aks-celebrity-govind-pandey.webp', 'Govind Pandey', 'Actor Govind Pandey hair transplant before and after at AKS Clinic'],
  ['aks-celebrity-rajendra-gupta.webp', 'Rajendra Gupta', 'Actor Rajendra Gupta hair transplant before and after at AKS Clinic'],
  ['aks-celebrity-sanjay-swaraj.webp', 'Sanjay Swaraj', 'Actor Sanjay Swaraj hair transplant before and after at AKS Clinic'],
];

/* Icons: original WhatsApp logo, phone, quote */
$wa_icon    = '<svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';
$phone_icon = '<svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.15 15.15 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>';
$quote_icon = '<svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13zM8 13h8v2H8v-2zm0 4h8v2H8v-2z"/></svg>';
$tick_pink  = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F4C2EC" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
$tick_green_sm = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
$tick_green = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
$wa_href = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($whatsapp_message);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TZJ37SHM');</script>
<!-- End Google Tag Manager -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hair Transplant in India by Dr. Akhilendra Singh | AKS Clinic</title>
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="192x192" href="favicon-192.png">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta name="description" content="Hair transplant in India for international patients at AKS Clinic, Gurugram, near Delhi Airport. Surgery led by PGIMER-trained dermatologist Dr. Akhilendra Singh. Free online assessment on WhatsApp.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?= $img ?>hero-hair-transplant-procedure.jpg">
<link rel="stylesheet" href="assets/css/style.css?v=<?= $ver ?>">
<link rel="stylesheet" href="assets/css/responsive.css?v=<?= $ver ?>">
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TZJ37SHM" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- HEADER -->
<header class="hdr">
<div class="wrap">
<img src="<?= $img ?>logo.webp" alt="AKS Clinic – Hair Transplant Clinic" width="230" height="46">
<div class="btns">
<a class="tel call_popup_open" href="tel:<?= e($phone_number) ?>" aria-label="Call <?= e($phone_display) ?>"><?= $phone_icon ?><span class="lbl">Call</span></a>
<a class="btn btn-w js-wa whatsapp_popup_open" href="<?= e($wa_href) ?>" aria-label="WhatsApp">
<?= $wa_icon ?><span class="lbl">WhatsApp</span></a>
</div>
</div>
</header>

<!-- HERO -->
<section class="hero dark">
<div class="wrap">
<div class="hero-img"><img src="<?= $img ?>hero-hair-transplant-procedure.jpg" alt="Hair transplant procedure in progress" width="1004" height="854" fetchpriority="high"></div>
<div>
<span class="pill">For patients from UAE · Saudi · Qatar · Oman · UK · USA · Canada · Australia · Africa</span>
<h1>Hair Transplant in India by <span>Dr. Akhilendra Singh</span></h1>
<p class="lead">Get a written graft plan and quote before you travel. Clinic near Delhi Airport, Gurugram.</p>
<ul class="ticks">
<li><?= $tick_pink ?>16+ years in hair transplantation</li>
<li><?= $tick_pink ?>Surgery led by a PGIMER Chandigarh-trained dermatologist</li>
<li><?= $tick_pink ?>Most patients return to routine in about 2 days</li>
</ul>
<div class="btns">
<a class="btn btn-p" href="#assessment" style="background:#fff;color:var(--plum)">Get Free Online Assessment</a>
<a class="btn btn-w js-wa whatsapp_popup_open" href="<?= e($wa_href) ?>"><?= $wa_icon ?>WhatsApp Us</a>
</div>
</div>
</div>
</section>

<!-- FORM -->
<div style="padding:0 20px">
<form class="formcard" id="assessment" novalidate>
<h2>Get Your Free Online Assessment in 24 Hours</h2>
<p>Share 3 scalp photos on WhatsApp (front, top, crown) and get your graft estimate and written quote before you travel.</p>
<div class="fgrid">
<label for="f-name">Full name<input id="f-name" name="name" type="text" placeholder="Your name" autocomplete="name" minlength="2" maxlength="50" required></label>
<label for="f-phone">WhatsApp number<input id="f-phone" name="phone" type="tel" inputmode="tel" placeholder="+971 50 123 4567" autocomplete="tel" maxlength="20" required></label>
<label for="f-country">Country<select id="f-country" name="country"><option>UAE</option><option>Saudi Arabia</option><option>Qatar</option><option>Oman</option><option>Kuwait</option><option>Bahrain</option><option>United Kingdom</option><option>USA</option><option>Canada</option><option>Australia</option><option>Nigeria</option><option>Kenya</option><option>Other</option></select></label>
<button class="btn btn-p" type="submit">Get My Graft Estimate</button>
</div>
<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
<div class="fnote" id="form-status" role="status" aria-live="polite" hidden></div>
<div class="fnote">Private &amp; confidential. Our team replies on WhatsApp in your time zone.</div>
</form>
</div>

<!-- TRUST STRIP -->
<section class="band" style="padding-bottom:24px">
<div class="wrap">
<div class="stats">
<div class="stat"><b>16+</b><span>Years in hair transplantation</span></div>
<div class="stat"><b>2,800+</b><span>Hair transplants performed</span></div>
<div class="stat"><b>30,000+</b><span>Hair fall treatments</span></div>
<div class="stat"><b>4.9★</b><span>Google rating</span></div>
<div class="stat"><b>PGIMER</b><span>Trained dermatologist</span></div>
</div>
<div class="badges">
<img src="<?= $img ?>google-rating.webp" alt="Google rating 4.9" width="107" height="54" loading="lazy">
<img src="<?= $img ?>practo-rating.webp" alt="Practo rating 5.0, 1662 patient stories" width="107" height="54" loading="lazy">
<img src="<?= $img ?>trust-rating.webp" alt="Trustpilot rating" width="107" height="54" loading="lazy">
</div>
</div>
</section>

<!-- PLAN IN NUMBERS -->
<section class="band alt">
<div class="wrap">
<div class="center"><div class="eyebrow">Your hair transplant, in numbers</div><h2>A Clear Plan Before You Book Your Flight</h2><p class="sub">Every number below goes into your written personal plan.</p></div>
<div class="nums">
<div class="num"><b>1,800–4,500+</b><strong>Grafts, by your stage</strong><p>Graft plans from 1,800 to 4,500+, based on your hair loss stage</p></div>
<div class="num"><b>40–60 / cm²</b><strong>Planned density</strong><p>Planned density of 40–60 grafts per cm² for a full, natural look</p></div>
<div class="num"><b>1 sitting</b><strong>Single session</strong><p>Your procedure is completed in a single sitting, under local anaesthesia</p></div>
<div class="num"><b>~2 days</b><strong>Back to routine</strong><p>Most patients return to routine in about 2 days</p></div>
<div class="num"><b>10–12 months</b><strong>Full result</strong><p>Visible growth from month 3–4, full result at 10–12 months</p></div>
</div>
<div class="duo">
<div><strong>Your donor area is protected</strong><p>Donor hair is not a renewable source. We extract carefully so it stays strong for any future need.</p></div>
<div><strong>AI-assisted planning</strong><p>See your new hairline in 3D before surgery, and plan grafts with precision.</p></div>
</div>
<div class="cta-row"><a class="btn btn-p" href="#assessment">Get My Graft Plan – Free</a></div>
</div>
</section>

<!-- TRAVEL JOURNEY -->
<section class="band">
<div class="wrap">
<div class="center"><div class="eyebrow">Your India trip, planned with you</div><h2>From Your Home to New Hair in 5 Simple Steps</h2></div>
<div class="steps">
<div class="step"><h3>Online assessment</h3><p>Send scalp photos on WhatsApp and speak with our team on a video call.</p></div>
<div class="step"><h3>Written plan &amp; quote</h3><p>Graft count, technique and cost in writing – before you book flights.</p></div>
<div class="step"><h3>Arrive in Delhi</h3><p>The clinic is about 20 km from Delhi IGI Airport, in Gurugram.</p></div>
<div class="step"><h3>Procedure day</h3><p>Single sitting under local anaesthesia, with minimal pain.</p></div>
<div class="step"><h3>Fly home</h3><p>Monthly follow-ups with the same doctor, online, till your results.</p></div>
</div>
</div>
</section>

<!-- DOCTOR -->
<section class="band dark doc">
<div class="wrap">
<div class="doc-img"><img src="<?= $img ?>akhilendra-singh.webp" alt="Dr. Akhilendra Singh, hair transplant surgeon, AKS Clinic Gurugram" width="1080" height="1080" loading="lazy"></div>
<div>
<div class="eyebrow">Meet your surgeon</div>
<h2>Dr. Akhilendra Singh</h2>
<p style="margin:0;color:#C9CDEB">MD Dermatology, PGIMER Chandigarh · Reg. No. DMC/R/4224</p>
<div class="dstats">
<div><b>16+</b><span>Years</span></div>
<div><b>2,800+</b><span>Transplants</span></div>
<div><b>300+</b><span>Corrective surgeries</span></div>
</div>
<p class="quote">“I personally design your hairline, give the local anaesthesia, make every slit and extract your grafts – the steps that decide how natural your result looks.”</p>
<a class="btn" href="#assessment" style="background:#fff;color:var(--plum)">Book a Video Call with the Doctor</a>
</div>
</div>
</section>

<!-- CONSULTATION + AWARDS -->
<section class="band">
<div class="wrap ca">
<div class="box">
<img src="<?= $img ?>aks-3d-hairline-simulation.webp" alt="AI 3D hairline simulation at AKS Clinic" loading="lazy" width="1000" height="1000" style="height:auto;object-position:50% 18%">
<div class="eyebrow">Free online consultation includes</div>
<h2>Everything You Need to Decide – Before You Fly</h2>
<ul class="list">
<li><?= $tick_green ?>AI 3D hairline simulation – see your new look</li>
<li><?= $tick_green ?>Doctor’s scalp and donor area evaluation</li>
<li><?= $tick_green ?>Exact graft count with a written cost quote</li>
<li><?= $tick_green ?>Payment options explained</li>
<li><?= $tick_green ?>Personal plan – FUE, DHT or FUT</li>
</ul>
</div>
<div>
<div class="eyebrow">Recognition &amp; our clinic</div>
<div class="awards">
<div class="aw"><img src="<?= $img ?>renowned-celebrity-hair-transplant-surgeon-in-india.webp" alt="Mid-day – Renowned Celebrity Hair Transplant Surgeon" loading="lazy"><div><b>Mid-day</b><br>Renowned Celebrity Hair Transplant Surgeon</div></div>
<div class="aw"><img src="<?= $img ?>dr-akhilendra-singh-won-an-award-at-smebizz-entrepreneurs-star-awards-2021.webp" alt="Hindustan Times – SMEBIZZ Star Awards 2021" loading="lazy"><div><b>Hindustan Times</b><br>SMEBIZZ Star Awards 2021</div></div>
<div class="aw"><img src="<?= $img ?>aks-clinic-gurugram.webp" alt="AKS Clinic Gurugram reception" loading="lazy"><div><b>Our clinic</b><br>Sushant Lok 1, Sector 43, Gurugram</div></div>
<div class="aw"><img src="<?= $img ?>welcome-to-aks-clinic.webp" alt="Inside AKS Clinic, Sushant Lok" loading="lazy"><div><b>Modern setup</b><br>Dedicated hair transplant OT</div></div>
</div>
</div>
</div>
</section>

<!-- REVISION + DONOR -->
<section class="band">
<div class="wrap">
<div class="center"><div class="eyebrow">Specialist care at AKS Clinic</div><h2>Expertise in Revision Surgery &amp; Donor Area Management</h2><p class="sub">Two things that decide how your hair looks today – and how much hair you still have for the future.</p></div>
<div class="rd">
<div class="rdc">
<span class="tag">Revision hair transplant</span>
<h3>Expertise in Revision Surgery</h3>
<p><span class="big">300+</span>&nbsp; corrective surgeries by Dr. Akhilendra Singh for patients unhappy with a past transplant.</p>
<ul>
<li><?= $tick_green_sm ?><span>Unnatural or too-straight hairline redesigned to suit your face</span></li>
<li><?= $tick_green_sm ?><span>Low density or patchy areas filled with a fresh graft plan</span></li>
<li><?= $tick_green_sm ?><span>Wrong angle or direction of grafts corrected through precise slit making</span></li>
<li><?= $tick_green_sm ?><span>Over-harvested donor area assessed before any new extraction</span></li>
</ul>
<div style="margin-top:20px"><a class="btn btn-p" href="#assessment">Get My Revision Assessment</a></div>
</div>
<div class="rdc">
<span class="tag">Donor area management</span>
<h3>Your Donor Area, Protected</h3>
<p>Donor hair is not a renewable source. Every extraction is planned to keep it strong for any future need.</p>
<ul>
<li><?= $tick_green_sm ?><span>Graft count matched to what your donor area can safely give</span></li>
<li><?= $tick_green_sm ?><span>Extraction spread evenly – no thin or patchy back of the head</span></li>
<li><?= $tick_green_sm ?><span>Precision instruments + magnification to reduce graft wastage</span></li>
<li><?= $tick_green_sm ?><span>Weak scalp donor? Body or beard hair in the same session</span></li>
</ul>
<div style="margin-top:20px"><a class="btn btn-p" href="#assessment">Check My Donor Area – Free</a></div>
</div>
</div>
</div>
</section>

<!-- TECHNIQUES -->
<section class="band alt">
<div class="wrap">
<div class="center"><h2>3 Techniques – Chosen for You</h2><p class="sub">Not one technique for everyone. The doctor picks what suits your hair and donor area.</p></div>
<div class="tech">
<div class="tc"><h3>FUE</h3><p>Individual grafts taken with precision instruments and magnification to reduce graft wastage.</p></div>
<div class="tc sig"><small>SIGNATURE</small><h3>DHT – Tricho Fusion®</h3><p>Dr. Akhilendra Singh’s own technique: Direct Hair Transplant combined with growth factors and nutraceuticals, with an advanced multiphasic FUE extraction system for high graft survival. Most patients return to routine in about 2 days.</p></div>
<div class="tc"><h3>FUT</h3><p>A strip method for selected cases that need a large number of grafts.</p></div>
</div>
<div class="note"><?= $tick_green ?><span><b>Weak donor area?</b> Body or beard hair can be used in the same session.</span></div>
</div>
</section>

<!-- BEFORE AFTER -->
<section class="band">
<div class="wrap">
<div class="center"><div class="eyebrow">Real results</div><h2>Before &amp; After at AKS Clinic</h2></div>
<div class="gal bagal" id="bagal" tabindex="0" aria-label="AKS Clinic before and after results">
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-01.webp" alt="Hair transplant before and after at AKS Clinic – patient result 1" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-02.webp" alt="Hair transplant before and after at AKS Clinic – patient result 2" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-03.webp" alt="Hair transplant before and after at AKS Clinic – patient result 3" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-04.webp" alt="Hair transplant before and after at AKS Clinic – patient result 4" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-05.webp" alt="Hair transplant before and after at AKS Clinic – patient result 5" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-06.webp" alt="Hair transplant before and after at AKS Clinic – patient result 6" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-07.webp" alt="Hair transplant before and after at AKS Clinic – patient result 7" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-08.webp" alt="Hair transplant before and after at AKS Clinic – patient result 8" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-09.webp" alt="Hair transplant before and after at AKS Clinic – patient result 9" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-10.webp" alt="Hair transplant before and after at AKS Clinic – patient result 10" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-11.webp" alt="Hair transplant before and after at AKS Clinic – patient result 11" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-12.webp" alt="Hair transplant before and after at AKS Clinic – patient result 12" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-13.webp" alt="Hair transplant before and after at AKS Clinic – patient result 13" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-14.webp" alt="Hair transplant before and after at AKS Clinic – patient result 14" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-15.webp" alt="Hair transplant before and after at AKS Clinic – patient result 15" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-16.webp" alt="Hair transplant before and after at AKS Clinic – patient result 16" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-17.webp" alt="Hair transplant before and after at AKS Clinic – patient result 17" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-18.webp" alt="Hair transplant before and after at AKS Clinic – patient result 18" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-19.webp" alt="Hair transplant before and after at AKS Clinic – patient result 19" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-20.webp" alt="Hair transplant before and after at AKS Clinic – patient result 20" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-21.webp" alt="Hair transplant before and after at AKS Clinic – patient result 21" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-22.webp" alt="Hair transplant before and after at AKS Clinic – patient result 22" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-23.webp" alt="Hair transplant before and after at AKS Clinic – patient result 23" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-hair-transplant-before-after-24.webp" alt="Hair transplant before and after at AKS Clinic – patient result 24" loading="lazy"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-beard-transplant-before-after-01.webp" alt="Beard transplant before and after at AKS Clinic – patient result 1" loading="lazy"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-beard-transplant-before-after-02.webp" alt="Beard transplant before and after at AKS Clinic – patient result 2" loading="lazy"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-beard-transplant-before-after-03.webp" alt="Beard transplant before and after at AKS Clinic – patient result 3" loading="lazy"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-beard-transplant-before-after-04.webp" alt="Beard transplant before and after at AKS Clinic – patient result 4" loading="lazy"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="<?= $img ?>aks-beard-transplant-before-after-05.webp" alt="Beard transplant before and after at AKS Clinic – patient result 5" loading="lazy"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
</div>
<div class="galnav"><button type="button" id="bprev" aria-label="Previous results">‹</button><button type="button" id="bnext" aria-label="Next results">›</button></div>
<p class="disc">Results vary from person to person.</p>
<div class="cta-row"><a class="btn btn-p" href="#assessment">See What’s Possible for You</a></div>
</div>
</section>

<!-- GALLERY -->
<section class="band alt">
<div class="wrap">
<div class="center"><div class="eyebrow">Gallery</div><h2>Celebrities Who Chose AKS Clinic</h2></div>
<div class="gal" id="gal" tabindex="0" aria-label="AKS Clinic gallery">
<?php foreach ($gallery as $g): ?>
<figure><img src="<?= $img ?>gallery/<?= $g[0] ?>" alt="<?= e($g[2]) ?>" loading="lazy"><figcaption><?= $g[1] ?></figcaption></figure>
<?php endforeach; ?>
</div>
<div class="galnav"><button type="button" id="gprev" aria-label="Previous photos">‹</button><button type="button" id="gnext" aria-label="Next photos">›</button></div>
</div>
</section>

<!-- WHAT TO ASK -->
<section class="band">
<div class="wrap" style="max-width:1100px">
<div class="center"><h2>What to Ask Any Clinic Before Your Hair Transplant</h2><p class="sub">Compare before you travel. Here is how AKS answers.</p></div>
<div class="tbl">
<table>
<thead><tr><th>What to check</th><th class="aks">AKS Clinic</th><th>What to ask other clinics</th></tr></thead>
<tbody id="ask"></tbody>
</table>
</div>
<div class="cta-row"><a class="btn btn-p" href="#assessment">Get Your Written Plan – Free</a></div>
</div>
</section>

<!-- FAQ -->
<section class="band alt">
<div class="wrap" style="max-width:860px">
<h2 class="center">Questions International Patients Ask</h2>
<div class="faq" id="faq"></div>
</div>
</section>

<!-- FINAL CTA -->
<section class="band dark center">
<div class="wrap" style="max-width:760px">
<h2 style="font-size:clamp(28px,3.8vw,40px)">Plan Your Hair Transplant Trip Today</h2>
<p class="sub" style="margin-bottom:28px;font-size:18px">Hair loss is progressive. Get your free online assessment while your donor hair is strong.</p>
<div class="btns" style="justify-content:center">
<a class="btn" href="#assessment" style="background:#fff;color:var(--plum)">Get Free Online Assessment</a>
<a class="btn btn-w js-wa whatsapp_popup_open" href="<?= e($wa_href) ?>"><?= $wa_icon ?>Chat on WhatsApp</a>
</div>
</div>
</section>

<!-- FOOTER -->
<footer class="ftr">
<div class="wrap">
<div><img src="<?= $img ?>logo.webp" alt="AKS Clinic" loading="lazy">C Block-1070, Sushant Lok 1, Near Vyapar Kendra,<br>Sector 43, Gurugram, Haryana 122001, India</div>
<div class="fcontact"><span><?= $phone_icon ?>Phone: <a class="call_popup_open" href="tel:<?= e($phone_number) ?>"><?= e($phone_display) ?></a></span><span><?= $wa_icon ?>WhatsApp: <a class="js-wa whatsapp_popup_open" href="<?= e($wa_href) ?>"><?= e($whatsapp_display) ?></a></span></div>
</div>
<div class="wrap" style="margin-top:16px;font-size:12px;display:block">Results vary from person to person. Cost depends on the case. © AKS Clinic</div>
</footer>

<!-- MOBILE STICKY BAR -->
<nav class="mbar" aria-label="Quick contact">
<a class="call_popup_open" href="tel:<?= e($phone_number) ?>" style="border:1.5px solid var(--navy);color:var(--navy)"><?= $phone_icon ?>Call</a>
<a class="js-wa whatsapp_popup_open" href="<?= e($wa_href) ?>" style="background:var(--wa);color:#fff"><?= $wa_icon ?>WhatsApp</a>
<a href="#assessment" style="background:var(--plum);color:#fff"><?= $quote_icon ?>Free Quote</a>
</nav>

<script>
window.SITE = <?= json_encode(['waNumber' => $whatsapp_number, 'waText' => $whatsapp_message], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
</script>
<!-- CALL / WHATSAPP POPUP: capture the visitor's number before opening tel: / wa.me -->
<div class="ctapopup" id="callPopup" role="dialog" aria-label="Enter your number to call">
  <div class="ctapopup-card">
    <div class="ctapopup-head"><p>Enter your number, we'll connect the call</p><button type="button" class="ctapopup-x" onclick="closeCallPopup()" aria-label="Close">&times;</button></div>
    <div class="ctapopup-body">
      <div class="ctapopup-input ctapopup-input-plain"><input type="tel" inputmode="tel" id="callPopupPhone" maxlength="16" placeholder="Number with country code, e.g. +971…"></div>
      <button type="button" class="ctapopup-btn ctapopup-btn-call call_popup_submit" id="callPopupSubmit" style="display:none">Call Now</button>
    </div>
  </div>
</div>

<div class="ctapopup" id="whatsappPopup" role="dialog" aria-label="Enter your number to chat on WhatsApp">
  <div class="ctapopup-card">
    <div class="ctapopup-head"><p>Enter your number to chat</p><button type="button" class="ctapopup-x" onclick="closeWhatsappPopup()" aria-label="Close">&times;</button></div>
    <div class="ctapopup-body">
      <div class="ctapopup-input ctapopup-input-plain"><input type="tel" inputmode="tel" id="whatsappPopupPhone" maxlength="16" placeholder="Number with country code, e.g. +971…"></div>
      <button type="button" class="ctapopup-btn ctapopup-btn-wa whatsapp_popup_submit" id="whatsappPopupSubmit" style="display:none">Chat Now</button>
    </div>
  </div>
</div>

<script src="assets/js/custom.js?v=<?= $ver ?>"></script>
</body>
</html>
