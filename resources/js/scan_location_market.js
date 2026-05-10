import { Html5Qrcode, Html5QrcodeSupportedFormats } from "html5-qrcode";
import { getAccuratePosition, isAtLocation } from "./geoloc";

let isProcessing = false;
const beepSound = new Audio('/assets/sound/beep.mp3');
const accr = 45

async function toggleCam(open, htmlQr, succesCb, config) {
    const toggleCamBtn = document.getElementById('btn-camera-toggle');
    const readerElem = document.getElementById('reader');

    if (isProcessing || !toggleCamBtn || !readerElem) return;

    isProcessing = true;
    toggleCamBtn.disabled = true;

    try {
        if (open) {
            toggleCamBtn.innerText = 'Starting Camera...';
            readerElem.innerText = "Loading camera stream...";

            await htmlQr.start(
                { facingMode: "environment" },
                config,
                succesCb
            );
            toggleCamBtn.innerText = 'Close Scanner';

            console.log("Camera started & canvas rendered.");
        } else {
            toggleCamBtn.innerText = 'Stopping...';
            await htmlQr.stop();

            toggleCamBtn.innerText = 'Open Scanner';
            console.log("Kamera berhenti.");
        }
    } catch (err) {
        console.error("Gagal start kamera:", err);
        alert("Gagal mengakses kamera. Pastikan izin diberikan dan gunakan HTTPS.");

        toggleCamBtn.innerText = 'Open Scanner';
    } finally {
        isProcessing = false;
        toggleCamBtn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const html5QrCode = new Html5Qrcode("reader");
    const toggleCamBtn = document.getElementById('btn-camera-toggle')
    const getLocBtn = document.getElementById('btn-get-loc');
    const form = document.getElementById("form-lokasi")
    const statusBox = document.getElementById("status-box")

    let openCam = false
    
    let latMarket = null
    let longMarket = null
    let accrMarket = null
    let latSales = null
    let longSales = null
    let accrSales = null

    const validateLocation = (lat1, lng1, lat2, lng2, accr1, accr2) => {
        const checkIsAtLoc = isAtLocation(lat1, lng1, lat2, lng2, accr1, accr2)

        if (checkIsAtLoc) {
            statusBox.innerHTML = 
                `<div class="rounded-pill text-bg-success p-2 fw-bold">
                    Diterima
                </div>`
        } else {
            statusBox.innerHTML = 
            `
            <div class="rounded-pill text-bg-danger p-2 fw-bold" style="color: white">
                Ditolak
            </div>
            `
        }
    }

    const qrCodeSuccessCallback = async (decodedText, decodedResult) => {
        // console.log("Hasil Scan: ", decodedText);
        // alert("Barcode terdeteksi: " + decodedText);

        beepSound.play()
        openCam = false
        toggleCam(openCam, html5QrCode, qrCodeSuccessCallback, config)

        try {
            const response = await fetch('kunjungan-toko/get', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ barcode: decodedText })
            });
            const result = await response.json()
            // console.log(result)

            if (result.success) {
                const marketLocation = result.data;

                form.elements.nama_toko.value = marketLocation.nama_toko
                form.elements.lat_toko.value = marketLocation.latitude
                form.elements.long_toko.value = marketLocation.longitude

                latMarket = marketLocation.latitude
                longMarket = marketLocation.longitude
                accrMarket = marketLocation.accuracy

                if (
                    latSales !== null && 
                    longSales !== null && 
                    accrSales !== null
                ) {
                    validateLocation(latMarket, longMarket, latSales, longSales, accrMarket, accrSales)
                }

            } else {
                throw new Error("Location Toko tidak ditemukan");
            }

        } catch (error) {
            console.log(error)
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Can't Get Data"
            });
        }
    };

    getLocBtn.addEventListener('click', async function () {
        const originalHtml = getLocBtn.innerHTML;

        getLocBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin-pulse me-1"></i> Mendapatkan lokasi...';
        getLocBtn.disabled = true;

        try {
            const pos = await getAccuratePosition(accr);

            form.elements.latitude.value = pos.coords.latitude
            form.elements.longitude.value = pos.coords.longitude
            form.elements.accuracy.value = pos.coords.accuracy

            latSales = pos.coords.latitude
            longSales = pos.coords.longitude
            accrSales = pos.coords.accuracy

            if (
                latMarket !== null && 
                longMarket !== null && 
                accrMarket !== null
            ) {
                validateLocation(latMarket, longMarket, latSales, longSales, accrMarket, accrSales)
            }

            getLocBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Berhasil';
            getLocBtn.classList.remove('btn-info');
            getLocBtn.classList.add('btn-success');

            setTimeout(() => {
                getLocBtn.innerHTML = originalHtml;
                getLocBtn.classList.remove('btn-success');
                getLocBtn.classList.add('btn-primary');
                getLocBtn.disabled = false;
            }, 2000);

        } catch (error) {
            Swal.fire('Error', 'Gagal mendapatkan lokasi: ' + error.message, 'error');
            getLocBtn.innerHTML = originalHtml;
            getLocBtn.disabled = false;
        }
    });
    
    let qrBox = window.innerWidth < 768
        ? { width: 140, height: 50 }   // mobile
        : { width: 400, height: 85 };  // desktop

    const config = {
        fps: 10,
        qrbox: qrBox,
        aspectRatio: 1.777778,
        useBarCodeDetectorIfSupported: true,
        formatsToSupport: [
            Html5QrcodeSupportedFormats.CODE_128
        ]
    };

    if (document.getElementById('reader')) {
        toggleCamBtn.addEventListener('click', () => {
            openCam = !openCam
            toggleCam(openCam, html5QrCode, qrCodeSuccessCallback, config)
        })
    }

});