import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;
window.QRCode = QRCode;

Alpine.start();

document.addEventListener('attendx:render-qr', async (event) => {
    const target = document.querySelector(event.detail.target);

    if (!target) {
        return;
    }

    await QRCode.toCanvas(target, event.detail.payload, {
        errorCorrectionLevel: 'M',
        margin: 2,
        width: 320,
    });
});
