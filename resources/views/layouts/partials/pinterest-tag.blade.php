{{--
    Pinterest tag. Renders nothing until PINTEREST_TAG_ID is set.

    Loaded the same way as GA4 in analytics.blade.php: the pintrk() queue is
    defined at once, and core.js is fetched on the first interaction or two
    seconds after window load, so it stays off the critical path. Calls made
    before the script arrives wait in pintrk.queue.

    It also listens to villaTrack(), so the booking events GA4 already
    records reach Pinterest too: a paid direct booking becomes "checkout" and
    a contact form submission becomes "lead".
--}}
@php $pinTagId = trim((string) config('services.pinterest.tag_id', '')); @endphp
@if ($pinTagId !== '')
<script>
    (function () {
        if (window.pintrk) return;
        window.pintrk = function () { window.pintrk.queue.push(Array.prototype.slice.call(arguments)); };
        window.pintrk.queue = [];
        window.pintrk.version = '3.0';

        pintrk('load', @json($pinTagId));
        pintrk('page');
        pintrk('track', 'pagevisit');

        var track = window.villaTrack;
        window.villaTrack = function (name, params) {
            if (track) track(name, params);
            params = params || {};
            if (name === 'purchase') {
                pintrk('track', 'checkout', {
                    value: params.value,
                    currency: params.currency || 'USD',
                    order_quantity: 1,
                    order_id: params.transaction_id || undefined
                });
            } else if (name === 'generate_lead') {
                pintrk('track', 'lead', { lead_type: 'contact_form' });
            }
        };

        var loaded = false;
        var events = ['pointerdown', 'keydown', 'scroll', 'touchstart'];
        function loadPin() {
            if (loaded) return;
            loaded = true;
            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://s.pinimg.com/ct/core.js';
            document.head.appendChild(s);
            events.forEach(function (evt) { window.removeEventListener(evt, loadPin, { passive: true }); });
        }
        events.forEach(function (evt) { window.addEventListener(evt, loadPin, { passive: true }); });
        if (document.readyState === 'complete') {
            setTimeout(loadPin, 2000);
        } else {
            window.addEventListener('load', function () { setTimeout(loadPin, 2000); });
        }
    })();
</script>
<noscript><img height="1" width="1" style="display:none;" alt="" src="https://ct.pinterest.com/v3/?event=init&amp;tid={{ urlencode($pinTagId) }}&amp;noscript=1"></noscript>
@endif
