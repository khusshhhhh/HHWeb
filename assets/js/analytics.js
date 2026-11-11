/* Site analytics: Google Analytics 4 + Microsoft Clarity + lead event tracking.
 * Set your IDs below. Leave an ID empty to disable that tool.
 *   GA4:     analytics.google.com > Admin > Data streams > Web > Measurement ID (G-XXXXXXXXXX)
 *   Clarity: clarity.microsoft.com > New project > Settings > Project ID (heatmaps + session recordings)
 */
(function () {
  var GA_ID = 'G-1TLWHLS8YX';
  var CLARITY_ID = '';  // e.g. 'abcd1234ef'

  // Skip tracking on local dev and the admin area
  var host = location.hostname;
  if (host === 'localhost' || host === '127.0.0.1' || /\/admin\//.test(location.pathname)) return;

  window.dataLayer = window.dataLayer || [];
  function gtag() { dataLayer.push(arguments); }
  window.gtag = gtag;

  if (GA_ID) {
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + GA_ID;
    document.head.appendChild(s);
    gtag('js', new Date());
    gtag('config', GA_ID); // page views, scrolls, outbound clicks, file downloads (Enhanced Measurement)
  }

  if (CLARITY_ID) {
    (function (c, l, a, r, i, t, y) {
      c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); };
      t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i;
      y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
    })(window, document, 'clarity', 'script', CLARITY_ID);
  }

  function track(name, params) { if (GA_ID) gtag('event', name, params || {}); }

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a) return;
    var href = a.getAttribute('href') || '';
    var label = (a.textContent || '').trim().slice(0, 80);
    if (href.indexOf('tel:') === 0) track('phone_click', { link_url: href, link_text: label });
    else if (href.indexOf('mailto:') === 0) track('email_click', { link_url: href, link_text: label });
    else if (/wa\.me|whatsapp/i.test(href)) track('whatsapp_click', { link_url: href });
  }, true);

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f && f.matches && f.matches('form[data-enquiry], form#enquiry-form')) {
      track('generate_lead', { form_location: location.pathname });
    }
  }, true);
})();
