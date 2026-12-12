<section class="container travel-chat-section" id="travel-chat" aria-labelledby="travel-chat-heading">
    <h2 id="travel-chat-heading">Need help planning your trip?</h2>
    <details id="travel-chat-details">
        <summary>Open travel chat</summary>
        <p>Use the chat button inside the panel below to start a conversation.</p>
        <iframe id="travel-chat-frame" title="Shabdd Travels chat assistant"
            data-src="{{ asset('travel-chat.html') }}" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </details>
    <p>You can also <a href="{{ route('contact') }}">contact our travel team</a> or <a href="https://wa.me/919643305791">message us on WhatsApp</a>.</p>
</section>
