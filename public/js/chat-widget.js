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
        const storageKey = 'capstone_chat_user_id';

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
                bottom: 68px;
                width: 380px;
                height: 560px;
                max-height: 80vh;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.14);
                background: #FFFFFF;
                border: 1px solid #E2E8F0;
                transform: translateY(12px) scale(0.98);
                opacity: 0;
                pointer-events: none;
                transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                display: none;
            }
            .capstone-iframe-wrapper.active {
                display: block;
                opacity: 1;
                pointer-events: auto;
                transform: translateY(0) scale(1);
            }
            .capstone-launcher-btn {
                width: 56px;
                height: 56px;
                border: 0;
                border-radius: 50%;
                background: #D8210B;
                color: #FFFFFF;
                font-size: 24px;
                cursor: pointer;
                box-shadow: 0 10px 24px rgba(216, 33, 11, 0.28);
                transition: background-color 0.18s ease, transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.18s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                outline: none;
                -webkit-tap-highlight-color: transparent;
            }
            .capstone-launcher-btn:hover {
                background: #B91C1C;
                transform: translateY(-1px) scale(1.04);
                box-shadow: 0 14px 28px rgba(185, 28, 28, 0.34);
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
                iframe.src = `${baseUrl}/chat/widget?api_key=${encodeURIComponent(companyKey)}&user_id=${encodeURIComponent(localUserId)}`;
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
