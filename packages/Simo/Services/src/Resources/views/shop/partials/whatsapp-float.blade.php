@php
    $whatsappFloatNumber = \Simo\Services\Support\WhatsAppFloat::number();
    $whatsappFloatUrl = $whatsappFloatNumber !== '' ? \Simo\Services\Support\WhatsAppFloat::url() : '';
@endphp

@if (\Simo\Services\Support\WhatsAppFloat::isEnabled() && $whatsappFloatUrl !== '')
    <div class="simo-whatsapp-float" id="simo-whatsapp-float">
        <div class="simo-whatsapp-teaser" id="simo-whatsapp-teaser">
            <a href="{{ $whatsappFloatUrl }}" target="_blank" rel="noopener" class="simo-whatsapp-teaser-link">
                {{ \Simo\Services\Support\WhatsAppFloat::teaser() }}
            </a>

            <button type="button" class="simo-whatsapp-teaser-close" id="simo-whatsapp-teaser-close" aria-label="@lang('simo-services::app.shop.whatsapp-float.close')">&times;</button>
        </div>

        <a href="{{ $whatsappFloatUrl }}" target="_blank" rel="noopener" class="simo-whatsapp-float-button" aria-label="WhatsApp">
            <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M7 33L8.83631 26.3234C7.70317 24.3691 7.10776 22.1537 7.10885 19.8819C7.11212 12.7796 12.9193 7 20.0544 7C23.517 7.00108 26.7672 8.34333 29.212 10.7787C31.6557 13.214 33.0011 16.451 33 19.8938C32.9967 26.9973 27.1896 32.7768 20.0544 32.7768C17.8883 32.7758 15.7537 32.2352 13.863 31.2082L7 33ZM14.1809 28.8758C16.0052 29.9537 17.7468 30.5993 20.0501 30.6004C25.9802 30.6004 30.811 25.7969 30.8143 19.8917C30.8165 13.9745 26.0085 9.1775 20.0588 9.17533C14.1243 9.17533 9.29674 13.9788 9.29457 19.883C9.29348 22.2934 10.0032 24.0982 11.1951 25.9865L10.1077 29.9385L14.1809 28.8758ZM26.5756 22.9564C26.4951 22.8221 26.2796 22.7419 25.9552 22.5805C25.6319 22.4191 24.0416 21.6402 23.7444 21.5329C23.4484 21.4257 23.2329 21.3715 23.0162 21.6943C22.8007 22.0161 22.1803 22.7419 21.992 22.9564C21.8036 23.1709 21.6142 23.198 21.291 23.0366C20.9677 22.8752 19.9249 22.5361 18.6894 21.4387C17.7283 20.585 17.0785 19.5309 16.8901 19.2081C16.7018 18.8863 16.8706 18.7119 17.0316 18.5516C17.1775 18.4075 17.3549 18.1757 17.5171 17.9872C17.6815 17.8008 17.7348 17.6665 17.8437 17.4509C17.9514 17.2364 17.8981 17.0479 17.8165 16.8865C17.7348 16.7262 17.0883 15.1413 16.8194 14.4967C16.556 13.8694 16.2893 13.9539 16.0912 13.9442L15.4707 13.9333C15.2552 13.9333 14.9047 14.0135 14.6086 14.3363C14.3126 14.6592 13.4766 15.437 13.4766 17.0219C13.4766 18.6068 14.6359 20.1376 14.797 20.3521C14.9591 20.5666 17.0774 23.8188 20.3222 25.213C21.0939 25.5445 21.697 25.7428 22.1661 25.8912C22.9411 26.136 23.6465 26.1013 24.2038 26.019C24.8253 25.9269 26.1174 25.2401 26.3873 24.4883C26.6573 23.7353 26.6573 23.0907 26.5756 22.9564Z" fill="white"/>
            </svg>
        </a>
    </div>

    <script>
        (function () {
            var storageKey = 'simo-whatsapp-teaser-closed';
            var teaser = document.getElementById('simo-whatsapp-teaser');
            var closeButton = document.getElementById('simo-whatsapp-teaser-close');
            var shown = false;
            var closed = false;

            try {
                closed = !! (window.sessionStorage && window.sessionStorage.getItem(storageKey));
            } catch (e) {
                closed = false;
            }

            if (closed || ! teaser) {
                return;
            }

            document.body.classList.add('simo-whatsapp-float-on');

            function show() {
                if (shown) {
                    return;
                }

                shown = true;
                teaser.classList.add('is-visible');
                window.removeEventListener('scroll', onScroll);
            }

            function onScroll() {
                if (window.scrollY > 200) {
                    show();
                }
            }

            setTimeout(show, 10000);
            window.addEventListener('scroll', onScroll, { passive: true });

            if (closeButton) {
                closeButton.addEventListener('click', function () {
                    teaser.classList.remove('is-visible');

                    try {
                        if (window.sessionStorage) {
                            window.sessionStorage.setItem(storageKey, '1');
                        }
                    } catch (e) {}
                });
            }
        })();
    </script>
@endif
