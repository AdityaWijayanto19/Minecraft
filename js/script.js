document.addEventListener('DOMContentLoaded', () => {
    // -----------------------------------------------------------------
    // --- BAGIAN INISIALISASI ---
    // -----------------------------------------------------------------

    initializeHamburgerMenu();
    startAnniversaryTimer();

    // -----------------------------------------------------------------
    // --- BAGIAN FITUR FOTO & KAMERA (SUDAH DIPERBARUI) ---
    // -----------------------------------------------------------------
    const modeTunggalBtn = document.getElementById('mode-tunggal-btn');
    const modeBoxBtn = document.getElementById('mode-box-btn');
    const modePilihan = document.getElementById('mode-pilihan');

    const kameraContainer = document.getElementById('kamera-container');
    const tutupKameraBtn = document.getElementById('tutup-kamera-btn');
    const video = document.getElementById('video-feed');
    const countdownOverlay = document.getElementById('countdown-overlay');

    const ambilFotoBoxBtn = document.getElementById('ambil-foto-box-btn'); // Untuk nanti

    const hasilFotoContainer = document.getElementById('hasil-foto-container');
    const formUploadKamera = document.getElementById('form-upload-kamera');
    const photoTypeInput = document.getElementById('photo-type');

    let stream;
    let isTakingPhoto = false; // Variabel untuk mencegah pembatalan saat proses kritis
    let countdownInterval = null;
    let isCancelled = false;

    // Tambahkan Event Listener ke tombol mode
    if (modeTunggalBtn) {
        modeTunggalBtn.addEventListener('click', () => openCameraForMode('tunggal'));
    }
    // if (modeBoxBtn) { // (Ini untuk nanti)
    //     modeBoxBtn.addEventListener('click', () => openCameraForMode('box'));
    // }

   if (tutupKameraBtn) {
        tutupKameraBtn.addEventListener('click', stopCamera);
    }

    /**
     * FUNGSI UTAMA #1: Membuka kamera dan memulai proses foto.
     * Langsung memicu pengambilan foto untuk mode tunggal.
     */
    async function openCameraForMode(mode) {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert("Maaf, browser Anda tidak mendukung akses kamera.");
            return;
        }
        
        isCancelled = false;

        modeTunggalBtn.disabled = true; // Nonaktifkan tombol untuk mencegah klik ganda

        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = stream;
            
            // Tunggu video siap untuk mendapatkan dimensinya dengan benar
            await new Promise(resolve => { video.onloadedmetadata = () => resolve(); });

            // Sembunyikan pilihan mode, tampilkan kamera
            modePilihan.classList.add('hidden');
            kameraContainer.classList.remove('hidden');
            hasilFotoContainer.classList.add('hidden');

             kameraContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });

            // --- PERUBAHAN UTAMA UX: Langsung mulai proses ---
            if (mode === 'tunggal') {
                await takeSinglePhoto(); // Langsung panggil dan tunggu fungsi selesai
            } else if (mode === 'box') {
                // Logika untuk mode box akan di sini nanti
                ambilFotoBoxBtn.classList.remove('hidden');
            }

        } catch (err) {
            console.error("Error mengakses kamera: ", err);
            alert("Tidak bisa mengakses kamera. Pastikan Anda sudah memberikan izin.");
            stopCamera(); // Jika gagal, kembalikan UI ke keadaan semula
        }
    }

    /**
     * FUNGSI UTAMA #2: Menutup kamera dan mereset UI.
     */
  function stopCamera() {
     isCancelled = true;

    // 1. Hentikan timer jika sedang berjalan. INI PERBAIKAN UTAMA.
    if (countdownInterval) {
        clearInterval(countdownInterval);
        countdownInterval = null;
    }

    // 2. Hentikan stream kamera
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }

    // 3. Kembalikan UI ke keadaan semula
    kameraContainer.classList.add('hidden');
    countdownOverlay.style.display = 'none'; // Pastikan overlay juga hilang
    modePilihan.classList.remove('hidden');
    
    // 4. Aktifkan lagi tombol-tombol
    if (modeTunggalBtn) modeTunggalBtn.disabled = false;
    if (modeBoxBtn) modeBoxBtn.disabled = false;
}

    /**
     * FUNGSI UTAMA #3: Mengambil foto tunggal dengan countdown dan cropping yang benar.
     */
    async function takeSinglePhoto() {
        isTakingPhoto = true; // Tandai proses sedang berjalan
        photoTypeInput.value = 'tunggal';

        // Countdown
        for (let i = 5; i > 0; i--) {
    // Jika dibatalkan oleh tombol, hentikan fungsi ini sepenuhnya.
    if (isCancelled) {
        console.log("Pengambilan foto dibatalkan oleh pengguna.");
        return; // Keluar dari fungsi takeSinglePhoto
    }
    countdownOverlay.textContent = i;
    countdownOverlay.style.display = 'flex';
    await new Promise(resolve => setTimeout(resolve, 1000));
}

// Cek sekali lagi setelah loop selesai, untuk memastikan pembatalan
// yang terjadi pada detik terakhir juga tertangkap.
if (isCancelled) {
    console.log("Pengambilan foto dibatalkan oleh pengguna.");
    return; 
}
        countdownOverlay.textContent = "SNAP!";
        await new Promise(resolve => setTimeout(resolve, 500));
        countdownOverlay.style.display = 'none';

        const canvasSize = 800;
        const videoWidth = video.videoWidth;
        const videoHeight = video.videoHeight;
        const videoAspectRatio = videoWidth / videoHeight;

        // --- KUNCI PERBAIKAN "GEPENG": Kalkulasi untuk cropping ---
        let sWidth, sHeight, sx, sy;

        if (videoAspectRatio > 1) { // Video lebih lebar dari tinggi (landscape)
            sHeight = videoHeight;
            sWidth = videoHeight; // Lebar potongan = tinggi video agar jadi persegi
            sx = (videoWidth - sWidth) / 2; // Hitung posisi X agar potongan di tengah
            sy = 0;
        } else { // Video lebih tinggi dari lebar (portrait) atau sudah persegi
            sWidth = videoWidth;
            sHeight = videoWidth; // Tinggi potongan = lebar video agar jadi persegi
            sy = (videoHeight - sHeight) / 2; // Hitung posisi Y agar potongan di tengah
            sx = 0;
        }

        const canvas = document.createElement('canvas');
        canvas.width = canvasSize;
        canvas.height = canvasSize;
        const ctx = canvas.getContext('2d');
        
        ctx.save();
        ctx.translate(canvasSize, 0);
        ctx.scale(-1, 1); // Balikkan canvas agar hasil foto sesuai preview
        
        // Gambar bagian video yang sudah dihitung (cropping) ke canvas
        ctx.drawImage(video, sx, sy, sWidth, sHeight, 0, 0, canvasSize, canvasSize);
        ctx.restore();

        const imageDataUrl = canvas.toDataURL('image/jpeg', 0.9);
        const hasilPreviewImg = document.getElementById('hasil-preview-img');
        hasilPreviewImg.src = imageDataUrl;

        // Siapkan form untuk upload
        formUploadKamera.onsubmit = async (event) => {
            event.preventDefault();
            
            const submitButton = formUploadKamera.querySelector('button');
            submitButton.disabled = true;
            submitButton.textContent = "Menyimpan...";

            const blob = await (await fetch(imageDataUrl)).blob();
            const formData = new FormData();
            formData.append('photo', blob, `kenangan-${Date.now()}.jpg`);
            formData.append('photo_type', photoTypeInput.value);

            try {
                const response = await fetch('upload.php', { method: 'POST', body: formData });
                if (response.ok) {
                    const result = await response.json();
                    if (result.success && result.redirect) {
                        window.location.href = result.redirect;
                    } else {
                        throw new Error(result.message || 'Gagal menyimpan foto.');
                    }
                } else {
                    throw new Error(`Error: ${response.statusText}`);
                }
            } catch (error) {
                console.error('Upload error:', error);
                alert('Gagal menyimpan kenangan ini.');
                submitButton.disabled = false;
                submitButton.textContent = "Simpan Kenangan Ini";
            }
        };

        // Tampilkan hasilnya
        isTakingPhoto = false; // Tandai proses selesai
        stopCamera(); // Matikan kamera dan reset tombol
        hasilFotoContainer.classList.remove('hidden');
    }
    

    // --- LOGIKA MODE GELAP ---
    const themeToggle = document.getElementById('theme-toggle');
    if (localStorage.getItem('theme') === 'dark') {
        themeToggle.checked = true;
        document.body.classList.add('dark-mode');
    }
    themeToggle.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('dark-mode');
            localStorage.setItem('theme', 'dark');
        } else {
            document.body.classList.remove('dark-mode');
            localStorage.setItem('theme', 'light');
        }
    });
    document.documentElement.classList.remove('dark-mode-loading');

    // --- BAGIAN FITUR UPLOAD DARI GALERI (VERSI FINAL) ---
const formUploadGaleri = document.getElementById('form-upload-galeri');
const fileInputGaleri = document.getElementById('file-upload-input'); // Gunakan ID baru
const galeriPreviewContainer = document.getElementById('galeri-preview-container');
const galeriPreviewImg = document.getElementById('galeri-preview-img');

if (fileInputGaleri) {
    // Event listener saat pengguna memilih file
    fileInputGaleri.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            // Pastikan file adalah gambar
            if (!file.type.startsWith('image/')){
                alert("Harap pilih file gambar (JPG, PNG).");
                return;
            }

            const reader = new FileReader();

            // Saat file selesai dibaca, tampilkan di pratinjau
            reader.onload = (e) => {
                galeriPreviewImg.src = e.target.result;
                // Tampilkan container yang berisi pratinjau dan tombol simpan
                galeriPreviewContainer.classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        }
    });
}

if (formUploadGaleri) {
    // Event listener saat tombol "Simpan Kenangan Ini" di-klik
    formUploadGaleri.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submitButton = formUploadGaleri.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.textContent = "Menyimpan...";

        const formData = new FormData();
        formData.append('photo', fileInputGaleri.files[0]);
        // Tentukan tipe foto agar upload.php tahu cara menyimpannya
        formData.append('photo_type', 'tunggal'); 

        try {
            const response = await fetch('upload.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                // Tangani error dari server (seperti 404, 500)
                throw new Error(`Error dari server: ${response.statusText}`);
            }

            const result = await response.json();
            if (result.success && result.redirect) {
                window.location.href = result.redirect;
            } else {
                // Tangani error dari logika PHP (seperti "File tidak valid")
                throw new Error(result.message || 'Gagal mengupload file.');
            }

        } catch (error) {
            console.error('Upload error:', error);
            alert('Gagal mengupload kenangan ini. ' + error.message);
            submitButton.disabled = false;
            submitButton.textContent = "Simpan Kenangan Ini";
        }
    });
}

});


// -----------------------------------------------------------------
// --- FUNGSI GLOBAL (TIDAK DIUBAH) ---
// -----------------------------------------------------------------

function initializeHamburgerMenu() {
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const navLinks = document.getElementById('nav-links');
    if (!hamburgerBtn || !navLinks) return;

    const hamburgerIcon = hamburgerBtn.querySelector('i');
    hamburgerBtn.addEventListener('click', function() {
        navLinks.classList.toggle('active');
        hamburgerIcon.classList.toggle('fa-bars');
        hamburgerIcon.classList.toggle('fa-times');
    });
    document.addEventListener('click', function(event) {
        const isClickInsideMenu = navLinks.contains(event.target);
        const isClickOnButton = hamburgerBtn.contains(event.target);
        if (navLinks.classList.contains('active') && !isClickInsideMenu && !isClickOnButton) {
            hamburgerBtn.click();
        }
    });
}

function startAnniversaryTimer() {
    const anniversaryDate = new Date("2024-06-11T00:00:00");
    const secondsEl = document.getElementById('seconds');
    if (!secondsEl) return;

    const yearsEl = document.getElementById('years');
    const monthsEl = document.getElementById('months');
    const daysEl = document.getElementById('days');
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');

    function updateTimer() {
        const now = new Date();
        let diff = now - anniversaryDate;

        let totalSeconds = Math.floor(diff / 1000);
        let totalMinutes = Math.floor(totalSeconds / 60);
        let totalHours = Math.floor(totalMinutes / 60);

        secondsEl.innerText = (totalSeconds % 60).toString().padStart(2, '0');
        minutesEl.innerText = (totalMinutes % 60).toString().padStart(2, '0');
        hoursEl.innerText = (totalHours % 24).toString().padStart(2, '0');

        let runningDate = new Date(anniversaryDate);
        let years = now.getFullYear() - runningDate.getFullYear();
        let months = now.getMonth() - runningDate.getMonth();
        let days = now.getDate() - runningDate.getDate();

        if (days < 0) {
            months--;
            const daysInLastMonth = new Date(now.getFullYear(), now.getMonth(), 0).getDate();
            days += daysInLastMonth;
        }
        if (months < 0) {
            years--;
            months += 12;
        }

        yearsEl.innerText = years;
        monthsEl.innerText = months;
        daysEl.innerText = days;
    }
    updateTimer();
    setInterval(updateTimer, 1000);
}

function updateFileName(input) {
    if (input) {
        const labelSpan = input.parentElement.querySelector('span');
        if (labelSpan) {
            const fileName = input.files.length > 0 ? input.files[0].name : 'Pilih Foto...';
            labelSpan.textContent = fileName;
        }
    }
}

function previewImage(event) {
    const imagePreview = document.getElementById('image-preview');
    if (imagePreview && event.target.files && event.target.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
}


// --- LOGIKA PEMUTAR MUSIK ---
const musicPlayerUI = document.querySelector('.music-player');
if (musicPlayerUI) {
    const audioPlayer = document.getElementById('audio-player');
    const playBtn = document.getElementById('play-btn');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const albumArt = document.getElementById('album-art');
    const songTitle = document.getElementById('song-title');
    const songArtist = document.getElementById('song-artist');
    const progressContainer = document.getElementById('progress-container');
    const progressBar = document.getElementById('progress-bar');
    const currentTimeEl = document.getElementById('current-time');
    const durationEl = document.getElementById('duration');

    const playlist = [
        {
            title: 'Ordinary Confession',
            artist: 'Lee Mujin',
            src: 'music/ordinary_confession.mp3',
            art: 'img/favsong.jpg'
        }
    ];

    let track_index = 0;
    let isPlaying = false;

    function loadTrack(index) {
        audioPlayer.src = playlist[index].src;
        albumArt.src = playlist[index].art;
        songTitle.textContent = playlist[index].title;
        songArtist.textContent = playlist[index].artist;
        audioPlayer.load();
    }

    function playTrack() {
        isPlaying = true;
        audioPlayer.play();
        playBtn.innerHTML = '<i class="fas fa-pause"></i>';
    }

    function pauseTrack() {
        isPlaying = false;
        audioPlayer.pause();
        playBtn.innerHTML = '<i class="fas fa-play"></i>';
    }

    function nextTrack() {
        track_index = (track_index + 1) % playlist.length;
        loadTrack(track_index);
        playTrack();
    }
    
    function prevTrack() {
        track_index = (track_index - 1 + playlist.length) % playlist.length;
        loadTrack(track_index);
        playTrack();
    }

    function updateProgress(e) {
        const { duration, currentTime } = e.srcElement;
        const progressPercent = (currentTime / duration) * 100;
        progressBar.style.width = `${progressPercent}%`;

        let currentMin = Math.floor(currentTime / 60);
        let currentSec = Math.floor(currentTime % 60);
        if (currentSec < 10) currentSec = `0${currentSec}`;
        currentTimeEl.textContent = `${currentMin}:${currentSec}`;
        
        if (duration) {
            let totalMin = Math.floor(duration / 60);
            let totalSec = Math.floor(duration % 60);
            if (totalSec < 10) totalSec = `0${totalSec}`;
            durationEl.textContent = `${totalMin}:${totalSec}`;
        }
    }

    function setProgress(e) {
        const width = this.clientWidth;
        const clickX = e.offsetX;
        const duration = audioPlayer.duration;
        audioPlayer.currentTime = (clickX / width) * duration;
    }

    playBtn.addEventListener('click', () => (isPlaying ? pauseTrack() : playTrack()));
    nextBtn.addEventListener('click', nextTrack);
    prevBtn.addEventListener('click', prevTrack);
    audioPlayer.addEventListener('timeupdate', updateProgress);
    progressContainer.addEventListener('click', setProgress);
    audioPlayer.addEventListener('ended', nextTrack);

    loadTrack(track_index);
    
    audioPlayer.play().then(() => {
        isPlaying = true;
        playBtn.innerHTML = '<i class="fas fa-pause"></i>';
    }).catch(error => {
        console.log("Autoplay dicegah oleh browser. Perlu interaksi pengguna.");
        isPlaying = false;
        playBtn.innerHTML = '<i class="fas fa-play"></i>';
    });
}