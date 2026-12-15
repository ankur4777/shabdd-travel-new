<section class="travel-chat-section" id="travel-chat" aria-label="Travel assistance">
    <details id="travel-chat-details">
        <summary>
            <svg class="travel-chat-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 3C6.48 3 2 6.81 2 11.5c0 2.37 1.15 4.51 3 6.05L4 21l4.3-2.08c1.15.38 2.4.58 3.7.58 5.52 0 10-3.58 10-8S17.52 3 12 3Z"/><g fill="#ff3b30"><circle cx="8" cy="11.5" r="1.2"/><circle cx="12" cy="11.5" r="1.2"/><circle cx="16" cy="11.5" r="1.2"/></g></svg>
            <svg class="travel-chat-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            <span class="travel-chat-open-label">Open travel chat</span>
            <span class="travel-chat-close-label">Close travel chat</span>
        </summary>
        <div class="travel-chat-panel">
            <h2 id="travel-chat-heading">Shabdd Travels Assistant</h2>
            <iframe id="travel-chat-frame" title="Shabdd Travels chat assistant"
                data-src="{{ asset('travel-chat.html') }}" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
            <p>Need another way to reach us? <a href="{{ route('contact') }}">Contact us</a> or <a href="https://wa.me/919643305791">WhatsApp</a>.</p>
        </div>
    </details>
</section>
