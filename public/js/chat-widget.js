/**
 * Project RED Embeddable Chat Widget Loader
 * Add this script to any external website to render the chat widget:
 * <script src="http://localhost:8000/js/chat-widget.js" data-company-key="pk_live_..."></script>
 */

(function () {
    function initWidget() {
        if (document.getElementById('capstone-chat-widget-root')) return;

        const scriptEl = document.currentScript || Array.from(document.querySelectorAll('script[src*="chat-widget.js"]')).at(-1);
        const companyKey = scriptEl?.getAttribute('data-company-key')
            || scriptEl?.getAttribute('data-business')
            || '';
        const explicitColor = scriptEl?.getAttribute('data-color') || '';
        const explicitTheme = (scriptEl?.getAttribute('data-theme') || 'auto').toLowerCase();
        const storageKey = 'capstone_chat_user_id';

        function parseColorToRgb(colorStr) {
            if (!colorStr || typeof colorStr !== 'string') return null;
            const probe = document.createElement('span');
            probe.style.color = '';
            probe.style.color = colorStr.trim();
            if (!probe.style.color) return null;
            probe.style.display = 'none';
            document.body.appendChild(probe);
            const computed = getComputedStyle(probe).color;
            probe.remove();
            const match = computed.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\)/i);
            if (!match) return null;
            const alpha = match[4] !== undefined ? parseFloat(match[4]) : 1;
            return { r: Number(match[1]), g: Number(match[2]), b: Number(match[3]), a: alpha };
        }

        function rgbToHex(rgb) {
            const toHex = (n) => Math.max(0, Math.min(255, Math.round(n))).toString(16).padStart(2, '0');
            return `#${toHex(rgb.r)}${toHex(rgb.g)}${toHex(rgb.b)}`;
        }

        function relativeLuminance(rgb) {
            const chan = (v) => {
                const s = v / 255;
                return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
            };
            return 0.2126 * chan(rgb.r) + 0.7152 * chan(rgb.g) + 0.0722 * chan(rgb.b);
        }

        function isUsableAccent(rgb) {
            if (!rgb || rgb.a < 0.35) return false;
            const spread = Math.max(rgb.r, rgb.g, rgb.b) - Math.min(rgb.r, rgb.g, rgb.b);
            return spread >= 22; // Skip white, black, and neutral grays
        }

        function detectHostTheme() {
            if (explicitTheme === 'light' || explicitTheme === 'dark') return explicitTheme;
            for (const el of [document.body, document.documentElement]) {
                if (!el) continue;
                const bg = parseColorToRgb(getComputedStyle(el).backgroundColor);
                if (bg && bg.a >= 0.2) {
                    return relativeLuminance(bg) < 0.35 ? 'dark' : 'light';
                }
            }
            return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        function detectHostAccent() {
            // 1. Explicit data-color attribute
            const fromAttr = parseColorToRgb(explicitColor);
            if (fromAttr && fromAttr.a >= 0.35) return fromAttr;

            // 2. <meta name="theme-color">
            const metaTheme = document.querySelector('meta[name="theme-color"]')?.getAttribute('content');
            const fromMeta = parseColorToRgb(metaTheme);
            if (isUsableAccent(fromMeta)) return fromMeta;

            // 3. Common CSS custom properties
            const rootStyles = getComputedStyle(document.documentElement);
            for (const varName of ['--primary', '--brand-primary', '--brand', '--accent', '--color-primary', '--brand-red']) {
                const val = rootStyles.getPropertyValue(varName);
                const parsed = parseColorToRgb(val);
                if (isUsableAccent(parsed)) return parsed;
            }

            // 4. Primary button or link color on the host page
            const candidates = document.querySelectorAll('button, [type="submit"], a[class*="btn"], a');
            for (let i = 0; i < Math.min(candidates.length, 30); i++) {
                const el = candidates[i];
                if (el.closest('#capstone-chat-widget-root')) continue;
                const cs = getComputedStyle(el);
                const bg = parseColorToRgb(cs.backgroundColor);
                if (isUsableAccent(bg)) return bg;
            }
            for (let i = 0; i < Math.min(candidates.length, 20); i++) {
                const el = candidates[i];
                if (el.tagName !== 'A' || el.closest('#capstone-chat-widget-root')) continue;
                const fg = parseColorToRgb(getComputedStyle(el).color);
                if (isUsableAccent(fg)) return fg;
            }

            // 5. Fallback to Project RED crimson
            return { r: 216, g: 33, b: 11, a: 1 };
        }

        const hostTheme = detectHostTheme();
        const accentRgb = detectHostAccent();
        const accentHex = rgbToHex(accentRgb);
        const accentHoverHex = rgbToHex({ r: accentRgb.r * 0.84, g: accentRgb.g * 0.84, b: accentRgb.b * 0.84 });
        const accentFg = relativeLuminance(accentRgb) > 0.45 ? '#0F172A' : '#FFFFFF';
        const accentShadow = `rgba(${accentRgb.r}, ${accentRgb.g}, ${accentRgb.b}, 0.34)`;

        let localUserId = localStorage.getItem(storageKey);
        if (!localUserId) {
            localUserId = 'guest_' + Math.random().toString(36).slice(2, 10) + '_' + Date.now();
            localStorage.setItem(storageKey, localUserId);
        }

        const baseUrl = (() => {
            try {
                if (scriptEl && scriptEl.src) {
                    const url = new URL(scriptEl.src);
                    url.pathname = url.pathname.replace(/\/js\/chat-widget\.js\/?$/, '');
                    return url.origin; // Always returns protocol + domain without trailing slash
                }
            } catch (error) {
                console.warn('Chat widget URL fallback triggered:', error);
            }

            return window.location.origin;
        })();

        // Inject responsive styles
        const style = document.createElement('style');
        style.id = 'capstone-chat-widget-styles';
        style.textContent = `
            #capstone-chat-widget-root {
                position: fixed;
                right: 20px;
                bottom: 20px;
                z-index: 2147483647;
                font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            }
            .capstone-iframe-wrapper {
                position: absolute;
                right: 0;
                bottom: 70px;
                width: 390px;
                height: 580px;
                max-height: 82vh;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 24px 60px rgba(10, 13, 17, 0.28), 0 4px 16px rgba(10, 13, 17, 0.12);
                background: #0E1117;
                border: 1px solid rgba(255, 255, 255, 0.1);
                transform: translateY(14px) scale(0.97);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.24s;
            }
            .capstone-iframe-wrapper.active {
                visibility: visible;
                opacity: 1;
                pointer-events: auto;
                transform: translateY(0) scale(1);
            }
            .capstone-launcher-btn {
                width: 56px;
                height: 56px;
                border: 0;
                border-radius: 50%;
                background: var(--capstone-accent, #D8210B);
                color: var(--capstone-accent-fg, #FFFFFF);
                font-size: 24px;
                cursor: pointer;
                box-shadow: 0 12px 28px var(--capstone-accent-shadow, rgba(216, 33, 11, 0.35)), 0 0 0 1px rgba(255, 255, 255, 0.14) inset;
                transition: background 0.18s ease, transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.18s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                outline: none;
                -webkit-tap-highlight-color: transparent;
            }
            .capstone-launcher-btn:hover {
                background: var(--capstone-accent-hover, #B91C1C);
                transform: translateY(-2px) scale(1.04);
                box-shadow: 0 16px 32px var(--capstone-accent-shadow, rgba(185, 28, 28, 0.42)), 0 0 0 1px rgba(255, 255, 255, 0.18) inset;
            }
            .capstone-launcher-btn.is-open {
                transform: scale(1.02);
            }
            .capstone-launcher-btn:active {
                transform: scale(0.96);
            }
            .capstone-launcher-btn:focus-visible {
                outline: 2px solid #D8210B;
                outline-offset: 3px;
            }

            @media (prefers-reduced-motion: reduce) {
                .capstone-iframe-wrapper,
                .capstone-launcher-btn {
                    transition: none !important;
                }
                .capstone-iframe-wrapper,
                .capstone-iframe-wrapper.active,
                .capstone-launcher-btn:hover,
                .capstone-launcher-btn.is-open,
                .capstone-launcher-btn:active {
                    transform: none !important;
                }
            }

            /* Responsive Mobile & Narrow Viewports (<= 480px or touch screens) */
            @media (max-width: 480px) {
                #capstone-chat-widget-root {
                    right: 16px;
                    bottom: 16px;
                }
                .capstone-iframe-wrapper {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    width: 100% !important;
                    height: 100% !important;
                    max-height: 100vh !important;
                    max-width: 100vw !important;
                    border-radius: 0 !important;
                    border: 0 !important;
                    box-shadow: none !important;
                    z-index: 2147483647;
                    transform: translateY(100%);
                }
                .capstone-iframe-wrapper.active {
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);

        const widgetRoot = document.createElement('div');
        widgetRoot.id = 'capstone-chat-widget-root';
        widgetRoot.style.setProperty('--capstone-accent', accentHex);
        widgetRoot.style.setProperty('--capstone-accent-hover', accentHoverHex);
        widgetRoot.style.setProperty('--capstone-accent-fg', accentFg);
        widgetRoot.style.setProperty('--capstone-accent-shadow', accentShadow);

        const iframeWrapper = document.createElement('div');
        iframeWrapper.className = 'capstone-iframe-wrapper';

        const iframe = document.createElement('iframe');
        iframe.title = 'Project RED customer chat';
        iframe.style.width = '100%';
        iframe.style.height = '100%';
        iframe.style.border = '0';
        iframe.style.display = 'block';
        iframe.allow = 'clipboard-write';
        iframeWrapper.appendChild(iframe);

        const launcher = document.createElement('button');
        launcher.type = 'button';
        launcher.className = 'capstone-launcher-btn';
        launcher.setAttribute('aria-label', 'Open customer support chat');
        launcher.setAttribute('aria-expanded', 'false');
        launcher.innerHTML = `
            <svg id="capstone-icon-chat" style="width: 24px; height: 24px;" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
            </svg>
            <svg id="capstone-icon-close" style="width: 22px; height: 22px; display: none;" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        `;

        widgetRoot.appendChild(iframeWrapper);
        widgetRoot.appendChild(launcher);
        document.body.appendChild(widgetRoot);

        let iframeLoaded = false;

        function toggleWidget() {
            const isVisible = iframeWrapper.classList.contains('active');
            const chatIcon = document.getElementById('capstone-icon-chat');
            const closeIcon = document.getElementById('capstone-icon-close');

            if (isVisible) {
                iframeWrapper.classList.remove('active');
                launcher.classList.remove('is-open');
                launcher.setAttribute('aria-expanded', 'false');
                launcher.setAttribute('aria-label', 'Open customer support chat');
                if (chatIcon) chatIcon.style.display = 'block';
                if (closeIcon) closeIcon.style.display = 'none';
                return;
            }

            if (!iframeLoaded) {
                iframe.src = `${baseUrl}/chat/widget?api_key=${encodeURIComponent(companyKey)}&user_id=${encodeURIComponent(localUserId)}&accent=${encodeURIComponent(accentHex)}&theme=${encodeURIComponent(hostTheme)}`;
                iframeLoaded = true;
            }

            iframeWrapper.classList.add('active');
            launcher.classList.add('is-open');
            launcher.setAttribute('aria-expanded', 'true');
            launcher.setAttribute('aria-label', 'Close customer support chat');
            if (chatIcon) chatIcon.style.display = 'none';
            if (closeIcon) closeIcon.style.display = 'block';
        }

        launcher.addEventListener('click', toggleWidget);
        window.addEventListener('message', function (event) {
            if (!event.data) return;
            if (event.data.action === 'toggleChat') {
                toggleWidget();
            } else if (event.data.action === 'closeChat' && iframeWrapper.classList.contains('active')) {
                toggleWidget();
            }
        });
    }

    // Safely mount once document body is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWidget);
    } else {
        initWidget();
    }
})();
