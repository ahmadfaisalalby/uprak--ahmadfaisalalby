const config = window.attendanceScanner;
const video = document.getElementById('attendance-video');

if (config && video) {
    const status = document.getElementById('scan-status');
    const result = document.getElementById('scan-result');
    const startButton = document.getElementById('camera-start');
    const scanStartButton = document.getElementById('scan-start');
    const stopButton = document.getElementById('camera-stop');
    const cameraSelect = document.getElementById('attendance-camera-select');
    const samples = [];
    const completedScans = new Set();
    let faceapi;
    let stream;
    let timer;
    let lastDetection;
    let scanRunning = false;
    let liveness = { started: 0, minEar: 1, maxEar: 0, minYaw: 1, maxYaw: 0 };
    let sending = false;

    const distance = (left, right) => Math.hypot(left.x - right.x, left.y - right.y);
    const eyeAspect = (eye) => (distance(eye[1], eye[5]) + distance(eye[2], eye[4])) / (2 * distance(eye[0], eye[3]));
    const schoolTime = () => new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    }).format(new Date());

    async function loadModels() {
        if (faceapi) return;
        status.textContent = 'Memuat model deteksi wajah…';
        const module = await import('@vladmandic/face-api');
        faceapi = module.default?.nets ? module.default : module;
        await faceapi.tf.ready();
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
            faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
            faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
        ]);
        const modelStatus = document.getElementById('model-status');
        if (modelStatus) modelStatus.textContent = `⚡ Siap · ${faceapi.tf.getBackend().toUpperCase()}`;
    }

    function resetLiveness() {
        liveness = { started: performance.now(), minEar: 1, maxEar: 0, minYaw: 1, maxYaw: 0 };
    }

    function updateLiveness(landmarks) {
        const ear = (eyeAspect(landmarks.getLeftEye()) + eyeAspect(landmarks.getRightEye())) / 2;
        const points = landmarks.positions;
        const yaw = (points[30].x - points[36].x) / Math.max(1, points[45].x - points[36].x);
        liveness.minEar = Math.min(liveness.minEar, ear);
        liveness.maxEar = Math.max(liveness.maxEar, ear);
        liveness.minYaw = Math.min(liveness.minYaw, yaw);
        liveness.maxYaw = Math.max(liveness.maxYaw, yaw);

        if (performance.now() - liveness.started < 700) return null;
        if (liveness.maxEar > 0.24 && liveness.minEar < liveness.maxEar * 0.72) return 'blink';
        if (liveness.maxYaw - liveness.minYaw > 0.1) return 'turn';
        return null;
    }

    async function submit(payload) {
        const response = await fetch(config.endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(payload),
        });
        const body = await response.json();
        if (!response.ok) throw new Error(body.message || Object.values(body.errors || {})[0]?.[0] || 'Absensi gagal dicatat.');
        return body;
    }

    function attendanceKind() {
        const selectedKind = document.getElementById('attendance-kind')?.value || 'masuk';
        return selectedKind === 'otomatis' ? 'otomatis' : selectedKind;
    }

    function selectedCameraId() {
        return cameraSelect?.value || undefined;
    }

    function captureEnrollmentPhoto() {
        if (!lastDetection || !video.videoWidth || !video.videoHeight) {
            throw new Error('Posisikan wajah di kamera lalu tunggu wajah terdeteksi sebelum menyimpan.');
        }

        const face = lastDetection.detection.box;
        const cropSize = Math.min(Math.max(face.width, face.height) * 1.7, video.videoWidth, video.videoHeight);
        const sourceX = Math.max(0, Math.min(video.videoWidth - cropSize, face.x + face.width / 2 - cropSize / 2));
        const sourceY = Math.max(0, Math.min(video.videoHeight - cropSize, face.y + face.height / 2 - cropSize / 2));
        const canvas = document.createElement('canvas');
        canvas.width = 320;
        canvas.height = 320;
        const context = canvas.getContext('2d');

        if (!context) {
            throw new Error('Foto pendaftaran tidak dapat diproses oleh browser.');
        }

        context.drawImage(video, sourceX, sourceY, cropSize, cropSize, 0, 0, canvas.width, canvas.height);

        return canvas.toDataURL('image/jpeg', 0.82);
    }

    async function refreshCameras() {
        if (!cameraSelect || !navigator.mediaDevices?.enumerateDevices) return;
        const selected = cameraSelect.value;
        const cameras = (await navigator.mediaDevices.enumerateDevices()).filter((device) => device.kind === 'videoinput');
        cameraSelect.replaceChildren(new Option('Kamera bawaan', ''));
        cameras.forEach((camera, index) => cameraSelect.add(new Option(camera.label || `Kamera ${index + 1}`, camera.deviceId)));
        if (cameras.some((camera) => camera.deviceId === selected)) cameraSelect.value = selected;
    }

    function updateModeBadge() {
        const badge = document.getElementById('attendance-mode-badge');
        const kind = attendanceKind();
        if (!badge) return;
        badge.textContent = kind === 'otomatis'
            ? `Otomatis · ${schoolTime() >= config.jamPulang ? 'Pulang' : 'Masuk'}`
            : `Absen ${kind === 'masuk' ? 'Masuk' : 'Pulang'}`;
    }

    function announceAttendance(name, time) {
        if (!document.getElementById('voice-greeting')?.checked || !('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(new SpeechSynthesisUtterance(`Terima kasih, ${name}. Absensi tercatat pukul ${time}.`));
    }

    function addAttendanceRecord(data) {
        const list = document.getElementById('attendance-record-list');
        if (!list) return;
        document.getElementById('empty-attendance')?.remove();
        const previous = list.querySelector(`[data-student-id="${data.siswa_id}"]`);
        if (!previous && data.status === 'masuk') {
            const count = document.getElementById('attendance-count');
            if (count) count.textContent = String(Number(count.textContent || 0) + 1);
        }
        previous?.remove();
        const row = document.createElement('article');
        row.dataset.studentId = data.siswa_id;
        row.className = 'flex items-center gap-3 border-b border-slate-100 py-3';
        const initials = data.siswa.split(/\s+/).slice(0, 2).map((part) => part.slice(0, 1)).join('').toUpperCase();
        const similarity = Math.max(0, Math.min(100, Math.round((1 - Number(data.keakuratan || 0)) * 100)));
        const initialsElement = document.createElement('span');
        initialsElement.className = 'grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-700 text-xs font-bold text-white';
        initialsElement.textContent = initials;
        const details = document.createElement('div');
        details.className = 'min-w-0 flex-1';
        const name = document.createElement('p');
        name.className = 'truncate text-sm font-semibold';
        name.textContent = data.siswa;
        const match = document.createElement('p');
        match.className = 'truncate text-xs text-slate-500';
        match.textContent = `${data.kelas || 'Kelas dikenali otomatis'} · ${similarity}% cocok`;
        details.append(name, match);
        const timeStatus = document.createElement('div');
        timeStatus.className = 'shrink-0 text-right';
        const time = document.createElement('p');
        time.className = 'text-xs font-bold';
        time.textContent = data.waktu.slice(0, 5);
        const attendanceStatus = document.createElement('span');
        attendanceStatus.className = `mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ${data.status_absensi === 'terlambat' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-800'}`;
        attendanceStatus.textContent = `●  ${data.status_absensi === 'terlambat' ? 'Terlambat' : 'Hadir'}`;
        timeStatus.append(time, attendanceStatus);
        row.append(initialsElement, details, timeStatus);
        list.prepend(row);
    }

    async function detect() {
        if (sending || video.readyState < 2) return;
        const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.5 }))
            .withFaceLandmarks().withFaceDescriptors();

        if (detections.length !== 1) {
            lastDetection = null;
            resetLiveness();
            status.textContent = detections.length > 1 ? 'Hanya satu wajah yang boleh berada di depan kamera.' : 'Posisikan wajah di tengah kamera.';
            return;
        }

        lastDetection = detections[0];
        const livenessType = updateLiveness(lastDetection.landmarks);
        const descriptor = Array.from(lastDetection.descriptor);
        status.textContent = livenessType ? 'Liveness lolos. Memverifikasi wajah…' : 'Wajah terdeteksi. Silakan berkedip atau menoleh.';
        if (!livenessType) return;

        if (config.mode === 'enroll') {
            document.getElementById('capture-sample').disabled = false;
            return;
        }

        if (config.mode === 'daily') {
            let best = null;
            for (const student of config.roster) {
                for (const saved of student.descriptors) {
                    const d = Math.sqrt(descriptor.reduce((sum, value, index) => sum + (value - saved[index]) ** 2, 0));
                    if (!best || d < best.distance) best = { student, distance: d };
                }
            }
            if (!best || best.distance > 0.48) {
                result.textContent = 'Wajah belum cocok. Coba ulangi dengan pencahayaan yang cukup.';
                resetLiveness();
                return;
            }
            const selectedKind = attendanceKind();
            const effectiveKind = selectedKind === 'otomatis'
                ? (schoolTime() >= config.jamPulang ? 'pulang' : 'masuk')
                : selectedKind;
            const scanKey = `${best.student.id}:${effectiveKind}`;
            if (completedScans.has(scanKey)) {
                status.textContent = `${best.student.name} sudah tercatat untuk absensi ${effectiveKind}.`;
                resetLiveness();
                return;
            }
            sending = true;
            try {
                const response = await submit({
                    siswa_id: best.student.id,
                    descriptor,
                    liveness_type: livenessType,
                    jenis_absensi: attendanceKind(),
                });
                response.siswa_id = best.student.id;
                completedScans.add(`${best.student.id}:${response.status}`);
                addAttendanceRecord(response);
                result.textContent = `${response.siswa} (${response.kelas || 'kelas dikenali otomatis'}): absensi ${response.status} tercatat pukul ${response.waktu}.`;
                announceAttendance(response.siswa, response.waktu);
                status.textContent = 'Siap memindai siswa berikutnya.';
                resetLiveness();
            } catch (error) {
                result.textContent = error.message;
                if (/sudah tercatat/i.test(error.message)) completedScans.add(scanKey);
                status.textContent = 'Pemindaian berikutnya siap.';
                resetLiveness();
            } finally {
                sending = false;
            }
            return;
        }

        const sessionId = Number(document.getElementById('subject-session')?.value);
        if (!sessionId) {
            status.textContent = 'Pilih sesi mapel sebelum verifikasi wajah.';
            return;
        }
        sending = true;
        try {
            const response = await submit({ sesi_id: sessionId, descriptor, liveness_type: livenessType });
            result.textContent = response.message;
            status.textContent = 'Absensi mapel terkirim.';
            stopCamera();
        } catch (error) {
            result.textContent = error.message;
            status.textContent = 'Pastikan absensi masuk harian sudah tercatat, lalu coba lagi.';
            resetLiveness();
        } finally {
            sending = false;
        }
    }

    async function startCamera(startScanning = false) {
        try {
            await loadModels();
            if (!navigator.mediaDevices?.getUserMedia) throw new Error('Browser ini tidak mendukung kamera. Gunakan HTTPS atau localhost.');
            stream = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    width: { ideal: 1280 },
                    ...(selectedCameraId() ? { deviceId: { exact: selectedCameraId() } } : { facingMode: 'user' }),
                },
            });
            video.srcObject = stream;
            await video.play();
            await refreshCameras();
            document.getElementById('camera-placeholder')?.classList.add('hidden');
            if (scanStartButton) scanStartButton.disabled = false;
            if (stopButton) stopButton.disabled = false;
            if (startButton) startButton.classList.add('hidden');
            status.textContent = 'Kamera aktif. Posisikan wajah di tengah.';
            const subtitle = document.getElementById('camera-subtitle');
            if (subtitle) subtitle.textContent = `Model AI: Siap · ${faceapi.tf.getBackend().toUpperCase()} · ${config.roster?.length || 0} wajah terdaftar`;
            resetLiveness();
            if (config.mode !== 'daily' || startScanning) startScanningLoop();
        } catch (error) {
            status.textContent = error.name === 'NotAllowedError' ? 'Izin kamera ditolak. Aktifkan akses kamera.' : error.message;
            result.textContent = error.message;
        }
    }

    function startScanningLoop() {
        if (timer) return;
        scanRunning = true;
        timer = window.setInterval(() => detect().catch((error) => { status.textContent = error.message; }), 250);
        if (scanStartButton) scanStartButton.textContent = 'Ⅱ  Jeda';
        status.textContent = 'Pemindaian aktif. Posisikan satu wajah di tengah kamera.';
    }

    function pauseScanning() {
        window.clearInterval(timer);
        timer = null;
        scanRunning = false;
        if (scanStartButton) scanStartButton.textContent = '▶  Mulai';
        status.textContent = 'Pemindaian dijeda. Tekan Mulai untuk melanjutkan.';
    }

    function stopCamera() {
        window.clearInterval(timer);
        timer = null;
        scanRunning = false;
        stream?.getTracks().forEach((track) => track.stop());
        stream = null;
        video.srcObject = null;
        document.getElementById('camera-placeholder')?.classList.remove('hidden');
        if (startButton) startButton.classList.remove('hidden');
        if (scanStartButton) {
            scanStartButton.disabled = true;
            scanStartButton.textContent = '▶  Mulai';
        }
        if (stopButton) stopButton.disabled = true;
        status.textContent = 'Kamera belum aktif';
    }

    startButton?.addEventListener('click', () => startCamera(config.mode !== 'daily'));
    stopButton?.addEventListener('click', stopCamera);
    scanStartButton?.addEventListener('click', async () => {
        if (!stream) {
            await startCamera(true);
            return;
        }
        if (scanRunning) pauseScanning();
        else startScanningLoop();
    });
    document.getElementById('attendance-kind')?.addEventListener('change', updateModeBadge);
    cameraSelect?.addEventListener('change', async () => {
        const shouldResumeScan = scanRunning;
        stopCamera();
        await startCamera(shouldResumeScan);
    });
    document.getElementById('camera-fullscreen')?.addEventListener('click', () => {
        const screen = document.querySelector('.camera-screen');
        if (document.fullscreenElement) document.exitFullscreen();
        else screen?.requestFullscreen?.();
    });
    document.getElementById('theme-toggle')?.addEventListener('click', () => {
        document.body.classList.toggle('theme-dark');
    });

    function updateClock() {
        const date = new Date();
        const clock = document.getElementById('local-clock');
        const dateLabel = document.getElementById('local-date');
        if (!clock || !dateLabel) return;
        clock.textContent = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(date);
        dateLabel.textContent = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(date);
    }
    updateClock();
    window.setInterval(() => {
        updateClock();
        updateModeBadge();
    }, 1000);
    updateModeBadge();

    if (config.mode === 'enroll') {
        const captureButton = document.getElementById('capture-sample');
        const saveButton = document.getElementById('save-samples');
        captureButton.addEventListener('click', () => {
            if (!lastDetection || samples.length >= 5) return;
            samples.push(Array.from(lastDetection.descriptor));
            document.getElementById('sample-count').textContent = String(samples.length);
            captureButton.disabled = true;
            saveButton.disabled = samples.length !== 5;
            result.textContent = `Sampel ${samples.length} dari 5 direkam.`;
            resetLiveness();
        });
        saveButton.addEventListener('click', async () => {
            saveButton.disabled = true;
            try {
                const response = await submit({ samples, photo: captureEnrollmentPhoto() });
                result.textContent = response.message;
                stopCamera();
            } catch (error) {
                result.textContent = error.message;
                saveButton.disabled = false;
            }
        });
    }

    window.addEventListener('pagehide', stopCamera);
}
