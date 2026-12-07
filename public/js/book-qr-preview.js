(() => {
    const preview = document.getElementById('qr-preview');
    document.querySelectorAll('[data-qr-preview]').forEach(link => {
        link.addEventListener('click', event => {
            if (!preview.showModal || event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            preview.querySelector('h2').textContent = link.dataset.copyTitle;
            preview.querySelector('p').textContent = link.dataset.copyCode;
            preview.querySelector('img').src = link.dataset.qrPreview;
            preview.querySelector('a').href = link.href;
            preview.querySelector('[download]').href = link.dataset.qrPreview;
            preview.showModal();
        });
    });
})();
