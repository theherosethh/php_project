const qr = document.getElementById('qr');
if (qr && window.QRCode) new QRCode(qr, { text: qr.dataset.ref, width: 180, height: 180 });
