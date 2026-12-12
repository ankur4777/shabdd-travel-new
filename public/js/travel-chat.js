(() => {
    const details = document.getElementById('travel-chat-details');
    const frame = document.getElementById('travel-chat-frame');
    if (!details || !frame) return;
    const load = () => {
        if (details.open && !frame.hasAttribute('src')) frame.src = frame.dataset.src;
    };
    details.addEventListener('toggle', load);
    load();
})();
