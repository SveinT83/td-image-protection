document.addEventListener('contextmenu', function (e) {
    if (e.target.tagName === 'IMG') {
        e.preventDefault();
        showSAIPopup();
    }
});

document.addEventListener('dragstart', function (e) {
    if (e.target.tagName === 'IMG') {
        e.preventDefault();
        showSAIPopup();
    }
});

function showSAIPopup() {
    if (document.getElementById('saip-popup')) return;

    const popup = document.createElement('div');
    popup.id = 'saip-popup';
    popup.innerHTML = `
        <div class="saip-backdrop"></div>
        <div class="saip-box">
            <p>${SAIP.message}</p>
            <a href="${SAIP.link}" class="saip-button">Ta kontakt</a>
            <span class="saip-close">×</span>
        </div>
    `;

    document.body.appendChild(popup);

    popup.querySelector('.saip-close').onclick = () => popup.remove();
    popup.querySelector('.saip-backdrop').onclick = () => popup.remove();
}
