<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pro Web Photobooth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #video-container { transform: scaleX(-1); } /* Mirror effect */
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col items-center justify-center p-4">

    <div class="max-w-4xl w-full bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-700">
        <div class="p-6 text-center">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                WEB PHOTOBOOTH PRO
            </h1>
        </div>

        <div class="relative bg-black aspect-video flex items-center justify-center overflow-hidden">
            <video id="video" autoplay playsinline class="w-full h-full object-cover"></video>
            
            <canvas id="canvas" class="hidden"></canvas>

            <div id="countdown" class="absolute text-9xl font-black text-white hidden"></div>
            
            <div id="flash" class="absolute inset-0 bg-white hidden opacity-0"></div>
        </div>

        <div class="p-8 flex flex-wrap justify-center gap-4">
            <button id="snap" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold transition-all shadow-lg active:scale-95">
                Ambil Foto
            </button>
            
            <div id="result-actions" class="hidden gap-4">
                <a id="download" href="#" download="my-photo.png" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-full font-semibold transition-all shadow-lg">
                    Unduh Foto
                </a>
                <button onclick="resetBooth()" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-full font-semibold transition-all">
                    Foto Ulang
                </button>
            </div>
        </div>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const snap = document.getElementById('snap');
        const countdownEl = document.getElementById('countdown');
        const flash = document.getElementById('flash');
        const resultActions = document.getElementById('result-actions');
        const downloadBtn = document.getElementById('download');

        // Akses Kamera
        navigator.mediaDevices.getUserMedia({ video: true, audio: false })
            .then(stream => { video.srcObject = stream; })
            .catch(err => { alert("Kamera tidak diizinkan atau tidak ditemukan."); });

        snap.addEventListener('click', () => {
            let count = 3;
            snap.classList.add('hidden');
            countdownEl.classList.remove('hidden');
            
            const timer = setInterval(() => {
                countdownEl.innerText = count;
                if(count === 0) {
                    clearInterval(timer);
                    takeSnapshot();
                }
                count--;
            }, 1000);
        });

        function takeSnapshot() {
            countdownEl.classList.add('hidden');
            
            // Efek Flash
            flash.classList.remove('hidden');
            flash.style.opacity = "1";
            setTimeout(() => { flash.style.opacity = "0"; }, 100);

            // Gambar ke Canvas
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            
            // Mirror flip untuk hasil akhir
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataURL = canvas.toDataURL('image/png');
            
            // Set Download Link
            downloadBtn.href = dataURL;
            resultActions.classList.remove('hidden');

            // Kirim ke Server via AJAX
            saveToServer(dataURL);
        }

        function saveToServer(image) {
            fetch('upload.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'image=' + encodeURIComponent(image)
            })
            .then(res => res.text())
            .then(console.log);
        }

        function resetBooth() {
            resultActions.classList.add('hidden');
            snap.classList.remove('hidden');
        }
    </script>
</body>
</html>