/* =========================================================
   AKS International Hair Transplant LP – Custom JS
   Contact numbers come from window.SITE (set in index.php)
   ========================================================= */
(function () {
  var SITE = window.SITE || {};
  var WA_NUM = SITE.waNumber || '';
  var WA_TEXT = SITE.waText || '';
  var waLink = function (t) { return 'https://wa.me/' + WA_NUM + '?text=' + encodeURIComponent(t); };

  /* WhatsApp links */
  document.querySelectorAll('.js-wa').forEach(function (a) {
    a.href = waLink(WA_TEXT);
    a.target = '_blank';
    a.rel = 'noopener';
  });

  var esc = function (s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;'); };

  /* What to ask table */
  var ask = [
    ['Who does the surgery?', 'Dr. Akhilendra Singh does hairline design, local anaesthesia, slit making and graft extraction. OT technicians implant under his supervision.', 'Is it the doctor or a technician?'],
    ["Surgeon's qualification", 'MD Dermatology, PGIMER Chandigarh · Reg. No. DMC/R/4224', 'Ask for degree and registration'],
    ['Graft plan', 'Written plan, 1,800–4,500+ grafts by stage', 'Is the graft count given in writing?'],
    ['Density', '40–60 grafts/cm²', 'What density is planned?'],
    ['Weak donor area', 'Body or beard hair in the same session', 'Scalp only?'],
    ['Donor preservation', 'Careful extraction – donor hair is not renewable', 'How is the donor area protected?'],
    ['Technique choice', 'FUE / DHT / FUT, chosen for you', 'One technique for everyone?'],
    ['Instruments', 'Precision instruments + magnification to reduce graft wastage', 'What magnification is used?'],
    ['Recovery & results', 'About 2 days back to routine for most patients; full result at 10–12 months', 'Is the timeline explained up front?'],
    ['Cost', 'Written quote before surgery', 'Any hidden charges?'],
    ['Follow-ups', 'Monthly follow-ups with the same doctor, online or offline, till results', 'How many follow-ups are included?']
  ];
  var askEl = document.getElementById('ask');
  if (askEl) {
    askEl.innerHTML = ask.map(function (r) {
      return '<tr><td>' + esc(r[0]) + '</td><td class="aks">' + esc(r[1]) + '</td><td>' + esc(r[2]) + '</td></tr>';
    }).join('');
  }

  /* FAQ */
  var faq = [
    ['Can you correct a hair transplant done at another clinic?', 'Yes. Dr. Akhilendra Singh has done 300+ corrective surgeries – redesigning hairlines, adding density and correcting graft angles, after a careful check of your donor area.'],
    ['How is my donor area protected?', 'Your graft count is matched to what your donor area can safely give, extraction is spread evenly, and body or beard hair can be used if the scalp donor is weak.'],
    ['Is India safe for a hair transplant?', 'Yes, when it is done by a qualified dermatologist. Dr. Akhilendra Singh is MD Dermatology from PGIMER Chandigarh with 16+ years in hair transplantation.'],
    ['How much will my hair transplant cost?', 'Your cost depends on the grafts needed, your donor area and the technique. You get it in writing after your free online assessment – before you travel.'],
    ['How many days do I need to stay in India?', 'The doctor confirms this in your assessment. Most patients return to routine in about 2 days after the procedure.'],
    ['Can I get a quote before I travel?', 'Yes. Send 3 scalp photos on WhatsApp and we share your graft estimate and written quote before you book flights.'],
    ['How do follow-ups work after I go home?', 'Monthly follow-ups with the same doctor, online, till your results – plus WhatsApp support.'],
    ['When will I see results?', 'Visible growth from month 3–4, full result at 10–12 months.'],
    ['What if my scalp donor area is weak?', 'Body or beard hair can be used in the same session.'],
    ['How far is the clinic from Delhi Airport?', 'About 20 km from Delhi IGI Airport, in Sushant Lok 1, Sector 43, Gurugram.']
  ];
  var faqEl = document.getElementById('faq');
  if (faqEl) {
    faqEl.innerHTML = faq.map(function (f) {
      return '<details><summary>' + esc(f[0]) + '</summary><p>' + esc(f[1]) + '</p></details>';
    }).join('');
  }

  /* Attribution: keep UTM / click IDs from the landing URL for this visit */
  var TRACK_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_id', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'campaign_id', 'adgroup_id', 'ad_id', 'keyword'];
  var ATTR_KEY = 'aks_intl_attr';
  var attr = {};
  try { attr = JSON.parse(sessionStorage.getItem(ATTR_KEY) || '{}'); } catch (_) {}
  var qs = new URLSearchParams(location.search);
  if (TRACK_KEYS.some(function (k) { return qs.get(k); }) || qs.get('gad_campaignid') || qs.get('gad_adgroupid')) {
    attr = {};
    TRACK_KEYS.forEach(function (k) { var v = qs.get(k); if (v) attr[k] = v; });
    if (!attr.campaign_id && qs.get('gad_campaignid')) attr.campaign_id = qs.get('gad_campaignid');
    if (!attr.adgroup_id && qs.get('gad_adgroupid')) attr.adgroup_id = qs.get('gad_adgroupid');
    attr.landing_page_url = location.href;
    attr.referrer_url = document.referrer || '';
  }
  if (!attr.landing_page_url) { attr.landing_page_url = location.href; attr.referrer_url = document.referrer || ''; }
  if (attr.fbclid && !attr.fbc_ts) attr.fbc_ts = Date.now();
  try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(attr)); } catch (_) {}
  var cookie = function (n) { var m = document.cookie.match('(?:^|; )' + n + '=([^;]*)'); return m ? decodeURIComponent(m[1]) : ''; };
  var device = function () { var ua = navigator.userAgent; return /iPad|Tablet/i.test(ua) ? 'tablet' : (/Mobi|Android|iPhone/i.test(ua) ? 'mobile' : 'desktop'); };

  /* Assessment form -> AtomCRM (via crm.php) -> thank-you.php */
  var form = document.getElementById('assessment');
  if (form) {
    var statusEl = document.getElementById('form-status');
    var showStatus = function (t, ok) { statusEl.hidden = false; statusEl.textContent = t; statusEl.style.color = ok ? '#1E8E3E' : '#C0392B'; };
    var NAME_RE = /^[A-Za-z][A-Za-z .']{1,49}$/;
    var nameIn = form.elements['f-name'], phoneIn = form.elements['f-phone'];
    // Name: letters, spaces, dot, apostrophe only (no digits / symbols)
    nameIn.addEventListener('input', function () {
      var v = nameIn.value.replace(/[^A-Za-z .']/g, '').replace(/\s{2,}/g, ' ').slice(0, 50);
      if (v !== nameIn.value) nameIn.value = v;
    });
    // WhatsApp number: digits and spaces only, one "+" allowed at the start, max 15 digits
    phoneIn.addEventListener('input', function () {
      var raw = phoneIn.value, plus = /^\s*\+/.test(raw);
      var body = raw.replace(/[^\d ]/g, '').replace(/^\s+/, '').replace(/\s{2,}/g, ' ');
      var out = '', n = 0;
      for (var i = 0; i < body.length; i++) { var c = body[i]; if (/\d/.test(c)) { if (n >= 15) break; n++; } out += c; }
      out = (plus ? '+' : '') + out;
      if (out !== raw) phoneIn.value = out;
    });
    var sending = false;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (sending) return;
      var F = form.elements,
        name = F['f-name'].value.trim().replace(/\s+/g, ' '),
        phone = F['f-phone'].value.trim(),
        country = F['f-country'].value,
        digits = phone.replace(/\D/g, '');
      if (!NAME_RE.test(name)) { F['f-name'].focus(); showStatus('Please enter your full name (letters only, at least 2 characters).'); return; }
      if (digits.length < 7) { F['f-phone'].focus(); showStatus('WhatsApp number is too short – please enter at least 7 digits.'); return; }
      if (digits.length > 15) { F['f-phone'].focus(); showStatus('WhatsApp number is too long – maximum 15 digits.'); return; }
      if (/(\d)\1{7,}/.test(digits)) { F['f-phone'].focus(); showStatus('Please enter a real WhatsApp number.'); return; }
      if (country === 'Other' && !/^(\+|00)/.test(phone)) { F['f-phone'].focus(); showStatus('Please add your country code, e.g. +971 50 123 4567.'); return; }

      var data = { name: name, phone: phone, country: country, website: F['website'].value, device: device() };
      Object.keys(attr).forEach(function (k) { if (k !== 'fbc_ts') data[k] = attr[k]; });
      data.fbp = cookie('_fbp');
      data.fbc = cookie('_fbc') || (attr.fbclid ? 'fb.1.' + attr.fbc_ts + '.' + attr.fbclid : '');

      sending = true;
      var btn = form.querySelector('button[type=submit]');
      btn.disabled = true;
      showStatus('Submitting…', true);

      fetch('crm.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data), keepalive: true })
        .then(function (r) { return r.json().catch(function () { return { ok: false }; }).then(function (j) { return { ok: r.ok && j.ok, j: j }; }); })
        .then(function (res) {
          if (res.ok) {
            showStatus('Thank you! Your request is received.', true);
            form.reset();
            if (window.gtag) { gtag('event', 'generate_lead', { country: country }); }
            try { sessionStorage.setItem('aks_lead_ok', '1'); } catch (_) {}
            location.href = 'thank-you.php';
            return;
          }
          showStatus((res.j && res.j.error) || 'Could not submit right now. Please WhatsApp us.');
          sending = false; btn.disabled = false;
        })
        .catch(function () { showStatus('Network error. Please WhatsApp us.'); sending = false; btn.disabled = false; });
    });
  }

  /* Before-after slider */
  var bagal = document.getElementById('bagal');
  if (bagal) {
    var bstep = function (d) { bagal.scrollBy({ left: d * bagal.clientWidth * 0.8, behavior: 'smooth' }); };
    document.getElementById('bprev').onclick = function () { bstep(-1); };
    document.getElementById('bnext').onclick = function () { bstep(1); };
    bagal.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') bstep(1);
      if (e.key === 'ArrowLeft') bstep(-1);
    });
  }

  /* Gallery slider */
  var gal = document.getElementById('gal');
  if (gal) {
    var step = function (d) { gal.scrollBy({ left: d * gal.clientWidth * 0.8, behavior: 'smooth' }); };
    document.getElementById('gprev').onclick = function () { step(-1); };
    document.getElementById('gnext').onclick = function () { step(1); };
    gal.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') step(1);
      if (e.key === 'ArrowLeft') step(-1);
    });
  }

  /* Call / WhatsApp popup: capture the number, send to CRM, then open tel:/wa.me.
     International patients, so the number is free-form (7-15 digits, optional leading +),
     same bounds as the main assessment form's own phone field above. */
  (function () {
    var callBox = document.getElementById('callPopup'), waBox = document.getElementById('whatsappPopup');
    if (!callBox || !waBox) return;
    var callPhone = document.getElementById('callPopupPhone'), waPhone = document.getElementById('whatsappPopupPhone');
    var callBtn = document.getElementById('callPopupSubmit'), waBtn = document.getElementById('whatsappPopupSubmit');
    var callLink = '', waLink2 = '';

    function openCallPopup(el) { callLink = el.getAttribute('href') || callLink; waBox.style.display = 'none'; callBox.style.display = 'block'; callPhone.focus(); }
    function openWaPopup(el) { waLink2 = el.getAttribute('href') || waLink2; callBox.style.display = 'none'; waBox.style.display = 'block'; waPhone.focus(); }
    window.closeCallPopup = function () { callBox.style.display = 'none'; };
    window.closeWhatsappPopup = function () { waBox.style.display = 'none'; };

    document.querySelectorAll('.call_popup_open').forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); openCallPopup(a); });
    });
    document.querySelectorAll('.whatsapp_popup_open').forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); openWaPopup(a); });
    });

    function cleanIntlPhone(raw) {
      var plus = /^\s*\+/.test(raw);
      var body = raw.replace(/[^\d ]/g, '').replace(/^\s+/, '').replace(/\s{2,}/g, ' ');
      var out = '', n = 0;
      for (var i = 0; i < body.length; i++) { var c = body[i]; if (/\d/.test(c)) { if (n >= 15) break; n++; } out += c; }
      return (plus ? '+' : '') + out;
    }
    function bindPhone(input, btn) {
      input.addEventListener('input', function () {
        var c = cleanIntlPhone(input.value);
        if (input.value !== c) input.value = c;
        var digits = c.replace(/\D/g, '');
        btn.style.display = (digits.length >= 7 && digits.length <= 15 && !/(\d)\1{7,}/.test(digits)) ? 'block' : 'none';
      });
    }
    bindPhone(callPhone, callBtn);
    bindPhone(waPhone, waBtn);

    function sendToCrm(cta, phone, ctaLink) {
      var data = { cta: cta, phone: phone, cta_link: ctaLink, landing_page: location.href, referrer: document.referrer || '', device: device() };
      Object.keys(attr).forEach(function (k) { if (k !== 'fbc_ts') data[k] = attr[k]; });
      data.fbp = cookie('_fbp');
      data.fbc = cookie('_fbc') || (attr.fbclid ? 'fb.1.' + attr.fbc_ts + '.' + attr.fbclid : '');
      return fetch('popup-submit.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }).catch(function () {});
    }

    callBtn.addEventListener('click', function () {
      var phone = callPhone.value;
      callBtn.disabled = true;
      sendToCrm('call', phone, callLink).then(function () {
        callBtn.disabled = false; callBox.style.display = 'none'; callPhone.value = ''; callBtn.style.display = 'none';
        window.location.assign(callLink);
      });
    });

    waBtn.addEventListener('click', function () {
      var phone = waPhone.value;
      waBtn.disabled = true;
      sendToCrm('whatsapp', phone, waLink2).then(function () {
        waBtn.disabled = false; waBox.style.display = 'none'; waPhone.value = ''; waBtn.style.display = 'none';
        window.location.href = waLink2;
      });
    });
  })();
})();
