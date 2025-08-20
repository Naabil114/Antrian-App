<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Layar Antrian</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
  <style>
    html, body {
      margin: 0;
      padding: 0;
      background-color: black;
      color: white;
      font-family: sans-serif;
      height: 100%;
      overflow: hidden;
    }

    @keyframes fade-in-up {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes fade-out-down {
      0% { opacity: 1; transform: translateY(0); }
      100% { opacity: 0; transform: translateY(20px); }
    }

    .animate-fade-in-up { animation: fade-in-up 0.5s ease-out; }
    .animate-fade-out-down { animation: fade-out-down 0.5s ease-in forwards; }
  </style>
</head>
<body class="relative">

  <!-- 🎬 Video Background -->
  <video id="bg-video" autoplay muted loop playsinline class="fixed top-0 left-0 w-full h-full object-cover z-0">
    <source src="{{ asset('video/iklan.mp4') }}" type="video/mp4">
    Browser tidak mendukung video.
  </video>

  <!-- 🕒 Jam Digital -->
  <div id="jam-digital" class="fixed top-4 right-6 text-white text-2xl font-mono z-50 bg-black/70 px-4 py-2 rounded shadow">
    00:00:00
  </div>

  <!-- 🔇 Tombol Stop Suara -->
  <button id="stopButton" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow-lg fixed bottom-6 right-6 z-50">
    🔇 Stop Suara
  </button>

  <!-- 🔢 Daftar Antrian -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-6xl mx-auto mt-24 px-4 relative z-10" id="antrian-list"></div>

  <script>
    const lastCalls = {};
    let suaraBerjalan = null;

    const echo = new Echo.default({
      broadcaster: 'pusher',
      key: 'localkey',
      wsHost: window.location.hostname,
      wsPort: 6001,
      forceTLS: false,
      disableStats: true,
    });

    const bgVideo = document.getElementById('bg-video');

    function renderAntrian() {
      const wrapper = document.getElementById('antrian-list');
      wrapper.innerHTML = '';

      const aktif = Object.entries(lastCalls);

      if (aktif.length === 0) {
        bgVideo.style.display = 'block';
        bgVideo.play().catch((e) => console.warn('Autoplay gagal:', e));
      } else {
        bgVideo.style.display = 'none';
        bgVideo.pause();
      }

      aktif.forEach(([loket, data]) => {
        const el = document.createElement('div');
        el.className = 'bg-gray-900 text-center rounded-xl p-6 shadow-xl border border-yellow-500 animate-fade-in-up transition-all duration-700';
        el.innerHTML = `
          <h2 class="text-3xl font-bold text-yellow-400 mb-2">Loket ${loket}</h2>
          <div class="text-6xl font-extrabold text-white animate-bounce">${data.nomor}</div>
          <div class="mt-2 text-gray-400 text-sm">${data.waktu}</div>
        `;
        wrapper.appendChild(el);
      });
    }

    echo.channel('antrian-channel')
      .listen('.antrian-dipanggil', (e) => {
        const nomor = e.antrian.nomor_antrian;
        const loket = e.antrian.loket_id;

        lastCalls[loket] = {
          nomor: nomor,
          waktu: new Date().toLocaleTimeString()
        };

        renderAntrian();

        // 🔊 Ulangi suara 3x
        let count = 0;
        function repeatSpeech() {
          if (count >= 3) return;
          suaraBerjalan = new SpeechSynthesisUtterance(`Nomor ${nomor}, silakan ke loket ${loket}`);
          suaraBerjalan.lang = 'id-ID';
          suaraBerjalan.volume = 1;
          suaraBerjalan.rate = 0.9;
          suaraBerjalan.pitch = 1;
          suaraBerjalan.onend = () => {
            count++;
            setTimeout(() => repeatSpeech(), 1500);
          };
          window.speechSynthesis.speak(suaraBerjalan);
        }

        window.speechSynthesis.cancel();
        repeatSpeech();
      })

      .listen('.antrian-selesai', (e) => {
        const loket = e.loket_id;
        const selesaiBox = document.querySelector(`#antrian-list > div:nth-child(${Object.keys(lastCalls).indexOf(loket) + 1})`);
        if (selesaiBox) {
          selesaiBox.classList.add('animate-fade-out-down');
          setTimeout(() => {
            delete lastCalls[loket];
            renderAntrian();
          }, 1000);
        } else {
          delete lastCalls[loket];
          renderAntrian();
        }

        const selesai = new SpeechSynthesisUtterance(`Antrian di loket ${loket} telah selesai`);
        selesai.lang = 'id-ID';
        window.speechSynthesis.speak(selesai);
      });

    // 🔇 Tombol stop suara
    document.getElementById('stopButton').addEventListener('click', () => {
      window.speechSynthesis.cancel();
      suaraBerjalan = null;
    });

    // 🕒 Jam digital realtime
    function updateJam() {
      const el = document.getElementById('jam-digital');
      const now = new Date();
      const jam = now.getHours().toString().padStart(2, '0');
      const menit = now.getMinutes().toString().padStart(2, '0');
      const detik = now.getSeconds().toString().padStart(2, '0');
      el.innerText = `${jam}:${menit}:${detik}`;
    }
    setInterval(updateJam, 1000);
    updateJam();

    // Paksa play video setelah DOM siap (autoplay bypass)
    document.addEventListener('DOMContentLoaded', () => {
      if (bgVideo) {
        bgVideo.play().catch(err => console.warn('Video autoplay gagal:', err));
      }
    });
  </script>

</body>
</html>
