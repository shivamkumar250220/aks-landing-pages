<?php
/* =====================================================================
   SITE SETTINGS – change phone / WhatsApp / address ONLY here.
   Every button, link, form and FAQ on the page reads from these values.
   ===================================================================== */
$phone_display    = '085953 00300';     // shown on the page
$phone_tel        = '08595300300';      // used in tel: links (no spaces)
$whatsapp_number  = '918447894987';     // country code + number, no + or spaces
$whatsapp_display = '+91 84478 94987';  // shown in the footer
$whatsapp_text    = 'Hi, I want to book a consultation at AKS Clinic';

$address_line1 = 'C Block-1070, Sushant Lok 1, Near Vyapar Kendra';
$address_line2 = 'Sector 43, Gurugram, Haryana 122001';

$maps_directions_url = 'https://www.google.com/maps/search/?api=1&query=AKS+Clinic+Sushant+Lok+1+Sector+43+Gurugram';
$maps_embed_url      = 'https://www.google.com/maps?q=AKS+Clinic+C+Block+1070+Sushant+Lok+1+Sector+43+Gurugram&output=embed';

/* ---- derived values (no need to edit) ---- */
$whatsapp_link = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($whatsapp_text);
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$asset_ver = '2.4';

/* ---- official icons (reused in header + mobile bar) ---- */
$icon_whatsapp = '<svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>';
$icon_phone = '<svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/></svg>';
$icon_calendar = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TZJ37SHM');</script>
<!-- End Google Tag Manager -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AKS Clinic Gurgaon – Official Site | Dr. Akhilendra Singh Hair Transplant</title>
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="192x192" href="favicon-192.png">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta name="description" content="Official site of AKS Clinic, Sushant Lok, Gurugram – hair transplant by Dr. Akhilendra Singh, MD Dermatology (PGIMER). AKS Clinic reviews, cost, address and appointment booking.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="assets/images/hero-hairline-marking.jpg?v=<?= $asset_ver ?>">
<link rel="stylesheet" href="assets/css/style.css?v=<?= $asset_ver ?>">
<link rel="stylesheet" href="assets/css/responsive.css?v=<?= $asset_ver ?>">
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TZJ37SHM" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<!-- HEADER -->
<header class="hdr">
<div class="wrap">
<img src="assets/images/aks-clinic-logo.webp" alt="AKS Clinic – Hair Transplant Clinic" width="230" height="46">
<div class="btns">
<a class="btn btn-w js-wa hdr-wa whatsapp_popup_open" href="<?= e($whatsapp_link) ?>" target="_blank" rel="noopener" aria-label="WhatsApp AKS Clinic"><?= $icon_whatsapp ?><span class="wa-txt">WhatsApp</span></a>
<a class="btn btn-p call_popup_open" href="tel:<?= e($phone_tel) ?>">Call Clinic</a>
</div>
</div>
</header>

<!-- HERO -->
<section class="hero dark">
<div class="wrap">
<div class="hero-img"><img src="assets/images/hero-hairline-marking.jpg?v=<?= $asset_ver ?>" alt="Doctor marking the scalp before a hair transplant at AKS Clinic, Gurugram" width="1004" height="854" fetchpriority="high"></div>
<div>
<span class="pill">Official site · AKS Clinic – Hair Transplant Clinic, Gurugram</span>
<h1>Natural, Dense Hair Transplant at <span>AKS Clinic Gurgaon</span></h1>
<p class="lead">DHT Tricho Fusion®, FUE &amp; FUT – planned around your face, hair type and donor area, with your graft count and cost in writing before surgery.</p>
<ul class="ticks">
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F4C2EC" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Written graft plan – 1,800 to 4,500+ grafts by your stage</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F4C2EC" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Natural density of 40–60 grafts per cm²</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F4C2EC" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Most patients return to routine in about 2 days</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F4C2EC" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Free consultation with AI 3D hairline preview</li>
</ul>
<div class="btns">
<a class="btn btn-call-ico call_popup_open" href="tel:<?= e($phone_tel) ?>" style="background:#fff;color:var(--plum)" aria-label="Call AKS Clinic"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></a>
<a class="btn btn-w js-wa whatsapp_popup_open" href="<?= e($whatsapp_link) ?>" target="_blank" rel="noopener"><?= $icon_whatsapp ?>WhatsApp</a>
<a class="btn btn-o" href="#assessment">Book Appointment</a>
</div>
</div>
</div>
</section>

<!-- FORM -->
<div style="padding:0 20px">
<form class="formcard" id="assessment" novalidate>
<h2>Book Your Consultation at AKS Clinic</h2>
<p>With Dr. Akhilendra Singh’s team · Free consultation · Written graft plan and quote</p>
<div class="fgrid">
<label for="f-name">Full name<input id="f-name" name="name" type="text" placeholder="Your name" autocomplete="name" minlength="2" maxlength="50" required></label>
<label for="f-phone">Mobile number<input id="f-phone" name="phone" type="tel" inputmode="numeric" placeholder="10-digit mobile number" autocomplete="tel-national" minlength="10" maxlength="10" pattern="[6-9][0-9]{9}" required></label>
<label for="f-country">Your concern<select id="f-country" name="concern"><option>Hair transplant</option><option>Hair transplant cost estimate</option><option>Beard / eyebrow transplant</option><option>Repair of a past transplant</option></select></label>
<button class="btn btn-p" type="submit">Confirm My Appointment</button>
</div>
<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
<div class="fnote" id="form-status" role="status" aria-live="polite" hidden></div>
<div class="fnote">Private &amp; confidential. The AKS Clinic team calls you back during working hours.</div>
</form>
</div>

<!-- RIGHT CLINIC -->
<div style="padding:0 20px">
<div class="rc">
<img src="assets/images/aks-clinic-logo.webp" alt="AKS Clinic logo" style="width:150px;height:auto;border-radius:8px;background:#fff;padding:6px;object-fit:contain">
<div><b style="font-size:17px">You are at the official AKS Clinic website</b><p>AKS Clinic – Hair Transplant Clinic, founded by Dr. Akhilendra Singh. <?= e($address_line1) ?>, Sector 43, Gurugram.</p></div>
<a class="btn btn-p" href="<?= e($maps_directions_url) ?>" target="_blank" rel="noopener">Get Directions</a>
</div>
</div>

<!-- TRUST STRIP -->
<section class="band" style="padding-bottom:24px">
<div class="wrap">
<div class="stats">
<div class="stat"><b>16+</b><span>Years in hair transplantation</span></div>
<div class="stat"><b>2,800+</b><span>Hair transplants performed</span></div>
<div class="stat"><b>300+</b><span>Corrective hair transplants</span></div>
<div class="stat"><b>4.9★</b><span>Google rating</span></div>
<div class="stat"><b>PGIMER</b><span>Trained dermatologist</span></div>
</div>
<div class="badges">
<img src="assets/images/google-rating.webp" alt="Google rating 4.9" loading="lazy">
<img src="assets/images/practo-rating.webp" alt="Practo rating 5.0, 1662 patient stories" loading="lazy">
<img src="assets/images/trust-rating.webp" alt="Trustpilot rating" loading="lazy">
</div>
</div>
</section>

<!-- PLAN IN NUMBERS -->
<section class="band alt">
<div class="wrap">
<div class="center"><div class="eyebrow">Hair transplant at AKS Clinic, in numbers</div><h2>What Your AKS Clinic Plan Includes</h2><p class="sub">Every number below goes into your written personal plan from Dr. Akhilendra Singh.</p></div>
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

<!-- COST + PROCESS -->
<section class="band">
<div class="wrap">
<div class="center"><div class="eyebrow">AKS Clinic hair transplant cost &amp; process</div><h2>Transparent Cost. A Clear 4-Step Journey.</h2></div>
<div class="cost">
<div>Hair transplant at AKS Clinic starts at <b>₹99,999*</b><p>*Final cost depends on grafts needed, donor area and technique – given to you as a written quote before surgery. No hidden charges.</p></div>
<a class="btn" href="#assessment" style="background:#fff;color:var(--plum)">Get My Written Quote</a>
</div>
<div class="steps">
<div class="step"><h3>3D consultation</h3><p>Scalp and donor check with an AI 3D hairline preview.</p></div>
<div class="step"><h3>Graft planning</h3><p>Written graft count, technique and cost.</p></div>
<div class="step"><h3>Procedure day</h3><p>Single sitting under local anaesthesia, with minimal pain.</p></div>
<div class="step"><h3>Growth &amp; follow-ups</h3><p>Monthly follow-ups with Dr. Akhilendra Singh till your results.</p></div>
</div>
</div>
</section>

<!-- DOCTOR -->
<section class="band dark doc">
<div class="wrap">
<div class="doc-img"><img src="assets/images/akhilendra-singh.webp" alt="Dr. Akhilendra Singh, hair transplant surgeon, AKS Clinic Gurugram" loading="lazy"></div>
<div>
<div class="eyebrow">Founder, AKS Clinic</div>
<h2>Dr. Akhilendra Singh – Hair Transplant Surgeon, Gurgaon</h2>
<p style="margin:0;color:#C9CDEB">MD Dermatology, PGIMER Chandigarh · Reg. No. DMC/R/4224</p>
<div class="dstats">
<div><b>16+</b><span>Years</span></div>
<div><b>2,800+</b><span>Transplants</span></div>
<div><b>300+</b><span>Corrective surgeries</span></div>
</div>
<p class="quote">“I personally design your hairline, give the local anaesthesia, make every slit and extract your grafts – the steps that decide how natural your result looks.”</p>
<a class="btn" href="#assessment" style="background:#fff;color:var(--plum)">Book a Consultation with Dr. Akhilendra Singh</a>
</div>
</div>
</section>

<!-- CONSULTATION + AWARDS -->
<section class="band">
<div class="wrap ca">
<div class="box">
<img src="assets/images/aks-3d-hairline-simulation.webp" alt="AI 3D hairline simulation at AKS Clinic" loading="lazy" width="1000" height="1000" style="height:auto;object-position:50% 18%">
<div class="eyebrow">Your free AKS Clinic consultation includes</div>
<h2>Everything You Need to Decide</h2>
<ul class="list">
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>AI 3D hairline simulation – see your new look</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Doctor’s scalp and donor area evaluation</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Exact graft count with a written cost quote</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Payment options explained</li>
<li><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Personal plan – FUE, DHT or FUT</li>
</ul>
</div>
<div>
<div class="eyebrow">Recognition &amp; our clinic</div>
<div class="awards">
<div class="aw"><img src="assets/images/renowned-celebrity-hair-transplant-surgeon-in-india.webp" alt="Mid-day – Renowned Celebrity Hair Transplant Surgeon" loading="lazy"><div><b>Mid-day</b><br>Renowned Celebrity Hair Transplant Surgeon</div></div>
<div class="aw"><img src="assets/images/dr-akhilendra-singh-won-an-award-at-smebizz-entrepreneurs-star-awards-2021.webp" alt="Hindustan Times – SMEBIZZ Star Awards 2021" loading="lazy"><div><b>Hindustan Times</b><br>SMEBIZZ Star Awards 2021</div></div>
<div class="aw"><img src="assets/images/aks-clinic-gurugram.webp" alt="AKS Clinic Gurugram reception" loading="lazy"><div><b>Our clinic</b><br>Sushant Lok 1, Sector 43, Gurugram</div></div>
<div class="aw"><img src="assets/images/welcome-to-aks-clinic.webp" alt="Inside AKS Clinic, Sushant Lok" loading="lazy"><div><b>Modern setup</b><br>Dedicated hair transplant OT</div></div>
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
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Unnatural or too-straight hairline redesigned to suit your face</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Low density or patchy areas filled with a fresh graft plan</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Wrong angle or direction of grafts corrected through precise slit making</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Over-harvested donor area assessed before any new extraction</span></li>
</ul>
<div style="margin-top:20px"><a class="btn btn-p" href="#assessment">Get My Revision Assessment</a></div>
</div>
<div class="rdc">
<span class="tag">Donor area management</span>
<h3>Your Donor Area, Protected</h3>
<p>Donor hair is not a renewable source. Every extraction is planned to keep it strong for any future need.</p>
<ul>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Graft count matched to what your donor area can safely give</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Extraction spread evenly – no thin or patchy back of the head</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Precision instruments + magnification to reduce graft wastage</span></li>
<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>Weak scalp donor? Body or beard hair in the same session</span></li>
</ul>
<div style="margin-top:20px"><a class="btn btn-p" href="#assessment">Check My Donor Area – Free</a></div>
</div>
</div>
</div>
</section>

<!-- TECHNIQUES -->
<section class="band alt">
<div class="wrap">
<div class="center"><h2>Hair Transplant Techniques at AKS Clinic</h2><p class="sub">Not one technique for everyone. The doctor picks what suits your hair and donor area.</p></div>
<div class="tech">
<div class="tc"><h3>FUE</h3><p>Individual grafts taken with precision instruments and magnification to reduce graft wastage.</p></div>
<div class="tc sig"><small>SIGNATURE</small><h3>DHT – Tricho Fusion®</h3><p>Dr. Akhilendra Singh’s own technique: Direct Hair Transplant combined with growth factors and nutraceuticals, with an advanced multiphasic FUE extraction system for high graft survival. Most patients return to routine in about 2 days.</p></div>
<div class="tc"><h3>FUT</h3><p>A strip method for selected cases that need a large number of grafts.</p></div>
</div>
<div class="note"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#157a3b" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><b>Weak donor area?</b> Body or beard hair can be used in the same session.</span></div>
</div>
</section>

<!-- BEFORE AFTER -->
<section class="band">
<div class="wrap">
<div class="center"><div class="eyebrow">Real results</div><h2>Before &amp; After at AKS Clinic</h2></div>
<div class="gal bagal" id="bagal" tabindex="0" aria-label="AKS Clinic before and after results">
<figure><img src="assets/images/aks-hair-transplant-before-after-01.webp" alt="Hair transplant before and after at AKS Clinic – patient result 1" loading="lazy" width="500" height="500"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-02.webp" alt="Hair transplant before and after at AKS Clinic – patient result 2" loading="lazy" width="500" height="500"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-03.webp" alt="Hair transplant before and after at AKS Clinic – patient result 3" loading="lazy" width="500" height="500"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-04.webp" alt="Hair transplant before and after at AKS Clinic – patient result 4" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-05.webp" alt="Hair transplant before and after at AKS Clinic – patient result 5" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-06.webp" alt="Hair transplant before and after at AKS Clinic – patient result 6" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-07.webp" alt="Hair transplant before and after at AKS Clinic – patient result 7" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-08.webp" alt="Hair transplant before and after at AKS Clinic – patient result 8" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-09.webp" alt="Hair transplant before and after at AKS Clinic – patient result 9" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-10.webp" alt="Hair transplant before and after at AKS Clinic – patient result 10" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-11.webp" alt="Hair transplant before and after at AKS Clinic – patient result 11" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-12.webp" alt="Hair transplant before and after at AKS Clinic – patient result 12" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-13.webp" alt="Hair transplant before and after at AKS Clinic – patient result 13" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-14.webp" alt="Hair transplant before and after at AKS Clinic – patient result 14" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-15.webp" alt="Hair transplant before and after at AKS Clinic – patient result 15" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-16.webp" alt="Hair transplant before and after at AKS Clinic – patient result 16" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-17.webp" alt="Hair transplant before and after at AKS Clinic – patient result 17" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-18.webp" alt="Hair transplant before and after at AKS Clinic – patient result 18" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-19.webp" alt="Hair transplant before and after at AKS Clinic – patient result 19" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-20.webp" alt="Hair transplant before and after at AKS Clinic – patient result 20" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-21.webp" alt="Hair transplant before and after at AKS Clinic – patient result 21" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-22.webp" alt="Hair transplant before and after at AKS Clinic – patient result 22" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-23.webp" alt="Hair transplant before and after at AKS Clinic – patient result 23" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-hair-transplant-before-after-24.webp" alt="Hair transplant before and after at AKS Clinic – patient result 24" loading="lazy" width="500" height="325"><figcaption>Hair transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-beard-transplant-before-after-01.webp" alt="Beard transplant before and after at AKS Clinic – patient result 1" loading="lazy" width="500" height="325"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-beard-transplant-before-after-02.webp" alt="Beard transplant before and after at AKS Clinic – patient result 2" loading="lazy" width="500" height="325"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-beard-transplant-before-after-03.webp" alt="Beard transplant before and after at AKS Clinic – patient result 3" loading="lazy" width="500" height="325"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-beard-transplant-before-after-04.webp" alt="Beard transplant before and after at AKS Clinic – patient result 4" loading="lazy" width="500" height="325"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
<figure><img src="assets/images/aks-beard-transplant-before-after-05.webp" alt="Beard transplant before and after at AKS Clinic – patient result 5" loading="lazy" width="500" height="325"><figcaption>Beard transplant<span>Patient result</span></figcaption></figure>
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
<figure><img src="assets/images/aks-celebrity-kishore-bhanushali.webp" alt="Kishore Bhanushali at AKS Clinic" loading="lazy"><figcaption>Kishore Bhanushali</figcaption></figure>
<figure><img src="assets/images/aks-celebrity-govind-pandey.webp" alt="Govind Pandey at AKS Clinic" loading="lazy"><figcaption>Govind Pandey</figcaption></figure>
<figure><img src="assets/images/aks-celebrity-rajendra-gupta.webp" alt="Rajendra Gupta at AKS Clinic" loading="lazy"><figcaption>Rajendra Gupta</figcaption></figure>
<figure><img src="assets/images/aks-celebrity-sanjay-swaraj.webp" alt="Sanjay Swaraj at AKS Clinic" loading="lazy"><figcaption>Sanjay Swaraj</figcaption></figure>
</div>
<div class="galnav"><button type="button" id="gprev" aria-label="Previous photos">‹</button><button type="button" id="gnext" aria-label="Next photos">›</button></div>
</div>
</section>

<!-- WHAT TO ASK -->
<section class="band">
<div class="wrap" style="max-width:1100px">
<div class="center"><h2>What to Ask Any Clinic Before Your Hair Transplant</h2><p class="sub">Comparing clinics in Gurgaon? Ask every clinic these questions. Here is how AKS Clinic answers.</p></div>
<div class="tbl">
<table>
<thead><tr><th>What to check</th><th class="aks">AKS Clinic</th><th>What to ask other clinics</th></tr></thead>
<tbody id="ask"></tbody>
</table>
</div>
<div class="cta-row"><a class="btn btn-p" href="#assessment">Get Your Written Plan – Free</a></div>
</div>
</section>

<!-- REVIEWS -->
<section class="band">
<div class="wrap center">
<div class="eyebrow">AKS Clinic reviews</div><h2>Rated 4.9★ on Google &amp; 5.0★ on Practo</h2>
<p class="sub">1,662 patient stories on Practo. Read real reviews of AKS Clinic and Dr. Akhilendra Singh.</p>
<div class="badges" style="margin-top:20px">
<img src="assets/images/google-rating.webp" alt="AKS Clinic Google rating 4.9" loading="lazy" style="height:70px">
<img src="assets/images/practo-rating.webp" alt="AKS Clinic Practo rating 5.0" loading="lazy" style="height:70px">
<img src="assets/images/trust-rating.webp" alt="AKS Clinic Trustpilot rating" loading="lazy" style="height:70px">
</div>
<div class="cta-row"><a class="btn btn-p" href="<?= e($maps_directions_url) ?>" target="_blank" rel="noopener">Read AKS Clinic Reviews on Google</a></div>
</div>
</section>

<!-- FAQ -->
<section class="band alt">
<div class="wrap" style="max-width:860px">
<h2 class="center">AKS Clinic – Frequently Asked Questions</h2>
<div class="faq" id="faq"></div>
</div>
</section>

<!-- VISIT + MAP -->
<section class="band dark visit">
<div class="wrap">
<div>
<div class="eyebrow">Visit AKS Clinic</div>
<h2>Book Your Consultation with Dr. Akhilendra Singh Today</h2>
<p class="sub" style="margin:0 0 10px;text-align:left">AKS Clinic – Hair Transplant Clinic, Gurugram<br><?= e($address_line1) ?>, <?= e($address_line2) ?></p>
<p class="sub" style="margin:0 0 24px;text-align:left">Phone: <?= e($phone_display) ?></p>
<div class="btns">
<a class="btn call_popup_open" href="tel:<?= e($phone_tel) ?>" style="background:#fff;color:var(--plum)">Call Clinic</a>
<a class="btn btn-w js-wa whatsapp_popup_open" href="<?= e($whatsapp_link) ?>" target="_blank" rel="noopener"><?= $icon_whatsapp ?>WhatsApp</a>
<a class="btn btn-o" href="<?= e($maps_directions_url) ?>" target="_blank" rel="noopener">Get Directions</a>
</div>
</div>
<div class="map"><iframe src="<?= e($maps_embed_url) ?>" title="AKS Clinic location on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
</div>
</section>

<!-- FOOTER -->
<footer class="ftr">
<div class="wrap">
<div><img src="assets/images/aks-clinic-logo.webp" alt="AKS Clinic" loading="lazy"><?= e($address_line1) ?>,<br><?= e($address_line2) ?>, India</div>
<div>Phone: <a class="call_popup_open" href="tel:<?= e($phone_tel) ?>"><?= e($phone_display) ?></a><br><span class="ftr-wa"><?= $icon_whatsapp ?>WhatsApp:</span> <a class="js-wa whatsapp_popup_open" href="<?= e($whatsapp_link) ?>" target="_blank" rel="noopener"><?= e($whatsapp_display) ?></a></div>
</div>
<div class="wrap" style="margin-top:16px;font-size:12px;display:block">Results vary from person to person. Cost depends on the case. © AKS Clinic</div>
</footer>

<!-- MOBILE STICKY BAR -->
<nav class="mbar" aria-label="Quick contact">
<a class="call_popup_open" href="tel:<?= e($phone_tel) ?>" style="background:var(--navy);color:#fff"><?= $icon_phone ?>Call</a>
<a class="js-wa whatsapp_popup_open" href="<?= e($whatsapp_link) ?>" target="_blank" rel="noopener" style="background:var(--wa);color:#fff"><?= $icon_whatsapp ?>WhatsApp</a>
<a href="#assessment" style="background:var(--plum);color:#fff"><?= $icon_calendar ?>Book</a>
</nav>

<script>
window.SITE_CONFIG = <?= json_encode([
  'whatsappNumber' => $whatsapp_number,
  'whatsappText'   => $whatsapp_text,
  'address'        => $address_line1 . ', ' . $address_line2,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
</script>
<!-- CALL / WHATSAPP POPUP: capture the visitor's number before opening tel: / wa.me -->
<div class="ctapopup" id="callPopup" role="dialog" aria-label="Enter your number to call">
  <div class="ctapopup-card">
    <div class="ctapopup-head"><p>Enter your number, we'll connect the call</p><button type="button" class="ctapopup-x" onclick="closeCallPopup()" aria-label="Close">&times;</button></div>
    <div class="ctapopup-body">
      <div class="ctapopup-input"><span>+91</span><input type="tel" inputmode="numeric" id="callPopupPhone" maxlength="10" placeholder="10-digit mobile number"></div>
      <button type="button" class="ctapopup-btn ctapopup-btn-call call_popup_submit" id="callPopupSubmit" style="display:none">Call Now</button>
    </div>
  </div>
</div>

<div class="ctapopup" id="whatsappPopup" role="dialog" aria-label="Enter your number to chat on WhatsApp">
  <div class="ctapopup-card">
    <div class="ctapopup-head"><p>Enter your number to chat</p><button type="button" class="ctapopup-x" onclick="closeWhatsappPopup()" aria-label="Close">&times;</button></div>
    <div class="ctapopup-body">
      <div class="ctapopup-input"><span>+91</span><input type="tel" inputmode="numeric" id="whatsappPopupPhone" maxlength="10" placeholder="10-digit mobile number"></div>
      <button type="button" class="ctapopup-btn ctapopup-btn-wa whatsapp_popup_submit" id="whatsappPopupSubmit" style="display:none">Chat Now</button>
    </div>
  </div>
</div>

<script src="assets/js/custom.js?v=<?= $asset_ver ?>"></script>
</body>
</html>
