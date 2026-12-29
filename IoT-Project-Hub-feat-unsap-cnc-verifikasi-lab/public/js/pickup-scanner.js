(() => {
    const start = document.getElementById('start-camera');
    const status = document.getElementById('camera-status');
    const camera = document.getElementById('camera');
    let submitted = false;
    function submit(token) {
        if (submitted || !token) return;
        submitted = true;
        document.getElementById('pickup-token').value = token;
        document.getElementById('pickup').requestSubmit();
    }
    async function scan() {
        start.disabled = true;
        let stream;
        try {
            if (!navigator.mediaDevices?.getUserMedia) throw Error();
            if (window.BarcodeDetector && (await BarcodeDetector.getSupportedFormats()).includes('qr_code')) {
                const detector = new BarcodeDetector({formats: ['qr_code']});
                const video = document.createElement('video');
                video.playsInline = true;
                video.muted = true;
                video.style.width = '100%';
                camera.replaceChildren(video);
                stream = await navigator.mediaDevices.getUserMedia({video: {facingMode: {ideal: 'environment'}}});
                video.srcObject = stream;
                await video.play();
                status.textContent = 'Arahkan kamera ke QR pada tiket peminjam.';
                while (!submitted && video.isConnected) {
                    const [code] = await detector.detect(video);
                    if (code) submit(code.rawValue);
                    else await new Promise(resolve => setTimeout(resolve, 200));
                }
            } else {
                if (!window.Html5Qrcode) {
                    await new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';
                        script.onload = resolve;
                        script.onerror = reject;
                        document.head.append(script);
                    });
                }
                const reader = new Html5Qrcode('camera');
                await reader.start({facingMode: 'environment'}, {fps: 8}, submit);
                status.textContent = 'Arahkan kamera ke QR pada tiket peminjam.';
            }
        } catch {
            status.textContent = 'Kamera belum dapat digunakan. Buka melalui HTTPS atau localhost dan izinkan akses kamera. Kamu juga bisa memasukkan token tiket.';
            start.disabled = false;
        } finally {
            stream?.getTracks().forEach(track => track.stop());
        }
    }
    start.addEventListener('click', scan);
})();
