@extends('layouts.tpq')

@section('title', 'Scan Presensi QR Santri • TPQ Mushalla Al-Muttaqin')

@section('content')
<div class="row g-3">
    <!-- Top Stats Counter Cards -->
    <div class="col-12">
        <div class="row row-cols-1 row-cols-sm-3 g-3">
            <div class="col">
                <div class="tpq-card p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(16,185,129,0.12);color:#10b981;font-size:1.6rem;">
                        <i class='bx bx-user-check'></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block">Santri Hadir Hari Ini:</span>
                        <h3 class="fw-bold mb-0 text-emerald" id="statAttendedCount">{{ $attendedCount }}</h3>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="tpq-card p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(59,130,246,0.12);color:#3b82f6;font-size:1.6rem;">
                        <i class='bx bx-group'></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block">Total Santri Aktif:</span>
                        <h3 class="fw-bold mb-0 text-primary" id="statTotalStudents">{{ $totalStudents }}</h3>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="tpq-card p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:rgba(245,158,11,0.12);color:#f59e0b;font-size:1.6rem;">
                        <i class='bx bx-calendar-event'></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block">Tanggal Presensi:</span>
                        <h5 class="fw-bold mb-0 text-warning" style="font-size:1.1rem;">{{ now()->translatedFormat('l, d F Y') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Left Column: Camera Scanner & Manual Input -->
    <div class="col-12 col-lg-7">
        <div class="tpq-card h-100">
            <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class='icon-qr text-emerald fs-4'></i>
                    <h6 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Scanner Kamera QR Santri</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btnToggleCamera" class="btn btn-sm btn-tpq-primary d-inline-flex align-items-center gap-1 shadow-sm">
                        <i class='bx bx-camera'></i> <span id="cameraBtnText">Nyalakan Kamera</span>
                    </button>
                </div>
            </div>

            <div class="tpq-card-body p-3">
                <!-- Camera Viewport Box -->
                <div class="scanner-viewport-wrapper position-relative rounded-3 overflow-hidden mb-3" style="background:#000000;min-height:300px;display:flex;align-items:center;justify-content:center;">
                    <!-- Video rendering target for html5-qrcode -->
                    <div id="qrReader" style="width:100%;max-width:500px;"></div>

                    <!-- Placeholder when camera is off -->
                    <div id="cameraPlaceholder" class="text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;background:rgba(16,185,129,0.15);color:#10b981;font-size:2.2rem;">
                            <i class='icon-qr' style="font-size:2.4rem;"></i>
                        </div>
                        <h6 class="text-white fw-bold mb-1">Kamera Siap Digunakan</h6>
                        <p class="text-secondary small mb-3">Klik tombol "Nyalakan Kamera" untuk mengarahkan kamera ke Kartu QR Santri.</p>
                        <button type="button" class="btn btn-sm btn-tpq-gold fw-bold px-3 py-2 shadow" onclick="startScanner()">
                            <i class='bx bx-play-circle fs-5 me-1'></i> Mulai Scan Sekarang
                        </button>
                    </div>

                    <!-- Audio toggle button -->
                    <div class="position-absolute top-0 end-0 m-2 z-3">
                        <button type="button" id="btnAudioToggle" class="btn btn-sm btn-dark bg-opacity-75 text-white border-0 py-1 px-2" title="Suara Beep Scan" onclick="toggleAudio()">
                            <i class='bx bx-volume-full' id="audioIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Camera Select Dropdown (Visible when camera running) -->
                <div class="row g-2 align-items-center mb-3" id="cameraControlsRow" style="display:none;">
                    <div class="col-sm-8">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-transparent border-end-0" style="color:var(--tpq-text-secondary);"><i class='bx bx-video'></i></span>
                            <select id="cameraSelect" class="form-select form-select-sm tpq-form-control border-start-0" onchange="switchCamera(this.value)">
                                <option value="">Pilih Kamera...</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="stopScanner()">
                            <i class='bx bx-stop-circle'></i> Hentikan Kamera
                        </button>
                    </div>
                </div>

                <!-- Live Status / Result Banner -->
                <div id="scanResultAlert" class="p-3 rounded-3 mb-3" style="display:none;">
                    <div class="d-flex align-items-center gap-3">
                        <img id="scanResultPhoto" src="{{ asset('assets/images/avatars/avatar-1.png') }}" class="rounded-circle border" style="width:52px;height:52px;object-fit:cover;" alt="Foto Santri">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="fw-bold mb-0" id="scanResultName" style="color:var(--tpq-text-primary);">Nama Santri</h6>
                                <span class="badge" id="scanResultBadge">Hadir</span>
                            </div>
                            <span class="small d-block text-secondary" id="scanResultInfo">NIS: 001 • Kelas 1</span>
                            <p class="mb-0 small fw-bold mt-1" id="scanResultMessage" style="color:var(--tpq-text-primary);">Pesan status</p>
                        </div>
                    </div>
                </div>

                <!-- Alternative: Manual NIS / Barcode Gun Reader Input -->
                <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.025);border:1px dashed var(--tpq-border);">
                    <label class="form-label small fw-bold mb-1" style="color:var(--tpq-text-primary);">
                        <i class='bx bx-barcode-reader me-1 text-info'></i> Input NIS Manual / USB Barcode Scanner:
                    </label>
                    <form id="manualScanForm" onsubmit="handleManualSubmit(event)" class="d-flex gap-2">
                        <input type="text" id="manualNisInput" class="form-control form-control-sm tpq-form-control" placeholder="Contoh: TPQ-2026-001 atau tempel barcode scanner..." autocomplete="off">
                        <button type="submit" class="btn btn-sm btn-tpq-primary px-3 text-nowrap">
                            <i class='bx bx-check-double'></i> Catat Hadir
                        </button>
                    </form>
                    <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">
                        <i class='bx bx-info-circle me-1'></i> Jika kamera laptop/HP bermasalah atau santri tidak membawa kartu, ustadz dapat mengetikkan NIS santri.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Attendance List Today -->
    <div class="col-12 col-lg-5">
        <div class="tpq-card h-100 d-flex flex-column">
            <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class='bx bx-list-check text-emerald fs-4'></i>
                    <h6 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Kehadiran Santri Hari Ini</h6>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <a href="{{ route('tpq.students.all-cards') }}" target="_blank" class="btn btn-sm btn-tpq-outline text-warning" title="Cetak Seluruh Kartu Santri">
                        <i class='bx bx-id-card'></i> Cetak Kartu QR
                    </a>
                    <button type="button" class="btn btn-sm btn-tpq-outline text-secondary" onclick="fetchTodayLogs()" title="Segarkan Data">
                        <i class='bx bx-refresh'></i>
                    </button>
                </div>
            </div>

            <div class="tpq-card-body p-0 flex-grow-1 overflow-auto" style="max-height: 480px;">
                <div id="attendanceLogsList" class="divide-y">
                    @forelse($todayAttendances as $att)
                        <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2" style="border-color:var(--tpq-border)!important;">
                            <div class="d-flex align-items-center gap-3">
                                @if($att->student->photo)
                                    <img src="{{ $att->student->photo_url }}" class="rounded-circle border" style="width:40px;height:40px;object-fit:cover;" alt="Foto {{ $att->student->name }}">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary bg-opacity-25" style="width:40px;height:40px;color:var(--tpq-text-primary);">
                                        <i class='bx bx-user'></i>
                                    </div>
                                @endif
                                <div>
                                    <strong class="d-block text-truncate" style="color:var(--tpq-text-primary);max-width:180px;">{{ $att->student->name }}</strong>
                                    <span class="small text-secondary">{{ $att->student->nis }} • {{ $att->student->level }}</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-emerald-subtle text-emerald border border-emerald-subtle px-2 py-1">
                                    <i class='bx bx-check'></i> Hadir
                                </span>
                                <small class="d-block text-secondary mt-1">{{ $att->formatted_time }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-secondary" id="emptyLogsState">
                            <i class='bx bx-user-x fs-1 opacity-50 mb-2'></i>
                            <p class="mb-0">Belum ada santri yang tercatat hadir hari ini.</p>
                            <small>Arahkan kamera ke Kartu QR Santri untuk mulai merekam.</small>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Include HTML5-QRCode Scanner Library (Local Offline) -->
<script src="{{ asset('assets/js/html5-qrcode.min.js') }}"></script>

<script>
    let html5QrCode = null;
    let isCameraRunning = false;
    let soundEnabled = true;
    let scanProcessing = false;
    let lastScannedCode = '';
    let lastScanTime = 0;

    // Web Audio API Sound Chime (No external mp3 required)
    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();

    function playBeep(type = 'success') {
        if (!soundEnabled) return;
        try {
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.connect(gain);
            gain.connect(audioCtx.destination);

            if (type === 'success') {
                // Happy high double-chime (880Hz -> 1320Hz)
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, audioCtx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1320, audioCtx.currentTime + 0.12);
                gain.gain.setValueAtTime(0.25, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.28);
                osc.start(audioCtx.currentTime);
                osc.stop(audioCtx.currentTime + 0.28);
            } else if (type === 'duplicate') {
                // Info chime (660Hz -> 660Hz pulse)
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(660, audioCtx.currentTime);
                gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.25);
                osc.start(audioCtx.currentTime);
                osc.stop(audioCtx.currentTime + 0.25);
            } else {
                // Low error buzz (300Hz)
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(260, audioCtx.currentTime);
                gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);
                osc.start(audioCtx.currentTime);
                osc.stop(audioCtx.currentTime + 0.35);
            }
        } catch (e) {
            console.warn('Audio play error:', e);
        }
    }

    function toggleAudio() {
        soundEnabled = !soundEnabled;
        const icon = document.getElementById('audioIcon');
        icon.className = soundEnabled ? 'bx bx-volume-full' : 'bx bx-volume-mute text-danger';
    }

    // Toggle Camera Start/Stop
    document.getElementById('btnToggleCamera').addEventListener('click', function() {
        if (isCameraRunning) {
            stopScanner();
        } else {
            startScanner();
        }
    });

    // Start Scanner
    function startScanner(preferredCameraId = null) {
        if (isCameraRunning) return;

        // Cek apakah dibuka di konteks tidak aman (HTTP biasa di HP)
        if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
            alert("⚠️ Akses Kamera Membutuhkan HTTPS:\n\nBrowser HP memblokir akses kamera jika dibuka melalui alamat HTTP biasa (http://" + location.host + ").\n\nSolusi:\nSilakan buka website ini melalui link HTTPS (seperti link Localtunnel https://... atau domain HTTPS) agar izin kamera di HP dapat diaktifkan.");
            return;
        }

        const readerElem = document.getElementById('qrReader');
        const placeholder = document.getElementById('cameraPlaceholder');

        placeholder.style.display = 'none';
        readerElem.style.display = 'block';

        html5QrCode = new Html5Qrcode("qrReader");

        // Camera config
        const config = {
            fps: 15,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        const cameraIdOrConfig = preferredCameraId 
            ? { deviceId: { exact: preferredCameraId } }
            : { facingMode: "environment" };

        html5QrCode.start(
            cameraIdOrConfig,
            config,
            onScanSuccess,
            onScanFailure
        ).then(() => {
            isCameraRunning = true;
            document.getElementById('cameraBtnText').innerText = "Matikan Kamera";
            document.getElementById('btnToggleCamera').classList.replace('btn-tpq-primary', 'btn-outline-danger');
            document.getElementById('cameraControlsRow').style.display = 'flex';

            // Populate Camera Devices List
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    const select = document.getElementById('cameraSelect');
                    select.innerHTML = '<option value="">Pilih Kamera...</option>';
                    devices.forEach(dev => {
                        const opt = document.createElement('option');
                        opt.value = dev.id;
                        opt.text = dev.label || `Kamera ${select.length}`;
                        if (preferredCameraId === dev.id) opt.selected = true;
                        select.appendChild(opt);
                    });
                }
            }).catch(err => console.warn(err));

        }).catch(err => {
            console.error("Gagal memulai scanner:", err);
            placeholder.style.display = 'block';
            readerElem.style.display = 'none';
            
            let errMsg = err.message || err;
            if (!window.isSecureContext || errMsg.includes('not supported')) {
                alert("⚠️ Kamera HP Membutuhkan HTTPS:\nBrowser HP otomatis memblokir kamera jika dibuka lewat alamat HTTP (http://" + location.host + ").\n\nSilakan buka melalui tautan HTTPS (seperti Localtunnel https://...) agar kamera HP dapat digunakan.");
            } else {
                alert("Tidak dapat mengakses kamera: " + errMsg + "\nSilakan periksa izin kamera pada browser Anda atau gunakan input NIS manual.");
            }
        });
    }

    // Stop Scanner
    function stopScanner() {
        if (!html5QrCode || !isCameraRunning) return;

        html5QrCode.stop().then(() => {
            isCameraRunning = false;
            document.getElementById('qrReader').style.display = 'none';
            document.getElementById('cameraPlaceholder').style.display = 'block';
            document.getElementById('cameraControlsRow').style.display = 'none';
            document.getElementById('cameraBtnText').innerText = "Nyalakan Kamera";
            document.getElementById('btnToggleCamera').classList.replace('btn-outline-danger', 'btn-tpq-primary');
        }).catch(err => console.error("Error stopping scanner:", err));
    }

    function switchCamera(camId) {
        if (!camId) return;
        stopScanner();
        setTimeout(() => {
            startScanner(camId);
        }, 300);
    }

    // On Scan Callback
    function onScanSuccess(decodedText, decodedResult) {
        const now = Date.now();
        // Debounce scan of same code within 4 seconds
        if (decodedText === lastScannedCode && (now - lastScanTime < 4000)) {
            return;
        }

        if (scanProcessing) return;
        scanProcessing = true;
        lastScannedCode = decodedText;
        lastScanTime = now;

        processAttendanceCode(decodedText, 'qr_scan');
    }

    function onScanFailure(error) {
        // Continuous scanning frame errors are normal, do nothing
    }

    // Process Attendance via AJAX
    function processAttendanceCode(code, method = 'qr_scan') {
        const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '{{ csrf_token() }}';

        fetch("{{ route('tpq.attendance.scan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                qr_code: code,
                method: method
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            scanProcessing = false;

            if (status === 200 && body.success) {
                // Success
                playBeep('success');
                showResultBanner('success', body.student, body.message, 'Hadir');
                if (body.total_today !== undefined) {
                    document.getElementById('statAttendedCount').innerText = body.total_today;
                }
                fetchTodayLogs();
            } else if (body.already_scanned) {
                // Already checked in today
                playBeep('duplicate');
                showResultBanner('warning', body.student, body.message, 'Sudah Hadir');
            } else {
                // Not found or error
                playBeep('error');
                showErrorBanner(body.message || 'Santri tidak ditemukan.');
            }
        })
        .catch(err => {
            scanProcessing = false;
            playBeep('error');
            showErrorBanner('Gagal memproses presensi: ' + err.message);
        });
    }

    function showResultBanner(type, student, message, badgeText) {
        const banner = document.getElementById('scanResultAlert');
        const photo = document.getElementById('scanResultPhoto');
        const name = document.getElementById('scanResultName');
        const info = document.getElementById('scanResultInfo');
        const badge = document.getElementById('scanResultBadge');
        const msg = document.getElementById('scanResultMessage');

        banner.style.display = 'block';
        if (type === 'success') {
            banner.style.background = 'rgba(16, 185, 129, 0.12)';
            banner.style.border = '1px solid rgba(16, 185, 129, 0.35)';
            badge.className = 'badge bg-success text-white px-2 py-1';
        } else {
            banner.style.background = 'rgba(245, 158, 11, 0.12)';
            banner.style.border = '1px solid rgba(245, 158, 11, 0.35)';
            badge.className = 'badge bg-warning text-dark px-2 py-1';
        }

        if (student) {
            photo.src = student.photo || "{{ asset('assets/images/avatars/avatar-1.png') }}";
            name.innerText = student.name;
            info.innerText = `NIS: ${student.nis} • ${student.level} (${student.class})`;
        }
        badge.innerText = badgeText;
        msg.innerText = message;

        // Auto dismiss after 8s
        clearTimeout(banner.dismissTimeout);
        banner.dismissTimeout = setTimeout(() => {
            banner.style.display = 'none';
        }, 8000);
    }

    function showErrorBanner(message) {
        const banner = document.getElementById('scanResultAlert');
        banner.style.display = 'block';
        banner.style.background = 'rgba(239, 68, 68, 0.12)';
        banner.style.border = '1px solid rgba(239, 68, 68, 0.35)';

        document.getElementById('scanResultName').innerText = "Presensi Tidak Berhasil";
        document.getElementById('scanResultBadge').className = 'badge bg-danger text-white px-2 py-1';
        document.getElementById('scanResultBadge').innerText = "Gagal";
        document.getElementById('scanResultInfo').innerText = "Periksa kembali QR Code santri";
        document.getElementById('scanResultMessage').innerText = message;

        clearTimeout(banner.dismissTimeout);
        banner.dismissTimeout = setTimeout(() => {
            banner.style.display = 'none';
        }, 7000);
    }

    // Manual Submit
    function handleManualSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('manualNisInput');
        const val = input.value.trim();
        if (!val) return;

        processAttendanceCode(val, 'manual');
        input.value = '';
    }

    // Refresh Today's Logs
    function fetchTodayLogs() {
        fetch("{{ route('tpq.attendance.today-logs') }}")
            .then(res => res.json())
            .then(data => {
                if (!data.success) return;
                const container = document.getElementById('attendanceLogsList');
                document.getElementById('statAttendedCount').innerText = data.count;

                if (data.logs.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-5 text-secondary" id="emptyLogsState">
                            <i class='bx bx-user-x fs-1 opacity-50 mb-2'></i>
                            <p class="mb-0">Belum ada santri yang tercatat hadir hari ini.</p>
                            <small>Arahkan kamera ke Kartu QR Santri untuk mulai merekam.</small>
                        </div>`;
                    return;
                }

                let html = '';
                data.logs.forEach(log => {
                    html += `
                        <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2" style="border-color:var(--tpq-border)!important;">
                            <div class="d-flex align-items-center gap-3">
                                <img src="${log.photo}" class="rounded-circle border" style="width:40px;height:40px;object-fit:cover;" alt="Foto">
                                <div>
                                    <strong class="d-block text-truncate" style="color:var(--tpq-text-primary);max-width:180px;">${log.name}</strong>
                                    <span class="small text-secondary">${log.nis} • ${log.level}</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-emerald-subtle text-emerald border border-emerald-subtle px-2 py-1">
                                    <i class='bx bx-check'></i> Hadir
                                </span>
                                <small class="d-block text-secondary mt-1">${log.time}</small>
                            </div>
                        </div>`;
                });
                container.innerHTML = html;
            })
            .catch(err => console.error("Error fetching logs:", err));
    }
</script>
@endpush
