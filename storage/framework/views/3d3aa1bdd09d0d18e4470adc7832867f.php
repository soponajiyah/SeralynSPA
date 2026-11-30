<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation | Seralyn</title>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f8f5ef;
            color: #40362f;
            font-family: Poppins, sans-serif;
            font-size: 13px;
        }

        .page {
            max-width: 1100px;
            margin: auto;
            padding: 45px 22px 80px;
        }

        .page-top {
            max-width: 1100px;
            margin: 0 auto;
            padding: 18px 22px 0;
            display: flex;
            align-items: center;
        }

        .home-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #806b57;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid #e9e2d9;
            border-radius: 30px;
            padding: 9px 16px;
            transition: .2s;
        }

        .home-link:hover {
            background: #f8f5ef;
            border-color: #806b57;
            color: #806b57;
        }

        h1, h2, h3 {
            font-family: "Cormorant Garamond", serif;
            font-weight: 500;
        }

        h1 {
            text-align: center;
            font-size: 46px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #94877c;
            margin-bottom: 35px;
        }

        .steps {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            background: #fff;
            border: 1px solid #e9e2d9;
            padding: 9px 15px;
            border-radius: 30px;
            color: #94877c;
        }

        .step-number.active {
            background: #806b57;
            color: #fff;
        }

        .panel {
            background: #fff;
            border: 1px solid #e9e2d9;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid #806b57;
        }

        .panel--step2 {
            background: #f6f2ec;
            border: 1px solid #e9e2d9;
            border-left: 4px solid #806b57;
            padding: 26px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(64, 54, 47, .07);
        }

        .panel h2 {
            font-size: 29px;
            margin-bottom: 7px;
        }

        .hint {
            color: #94877c;
            margin-bottom: 20px;
        }

        .step-content { display: none; }
        .step-content.active { display: block; }

        .treatment-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .treatment-card {
            position: relative;
            background: #fff;
            border: 1px solid #e9e2d9;
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            color: #40362f;
            text-align: left;
            transition: .25s;
        }

        .treatment-card:hover {
            border-color: #d6c3b2;
            transform: translateY(-4px);
            box-shadow: 0 14px 26px rgba(128, 107, 87, .14);
        }

        .treatment-card.selected {
            border-color: #806b57;
            background: #f8f5ef;
        }

        .treatment-card.selected:hover {
            box-shadow: 0 14px 26px rgba(128, 107, 87, .18);
        }

        .treatment-thumb {
            height: 120px;
            overflow: hidden;
            background: #efe6db;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .treatment-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: .5s ease;
        }

        .treatment-card:hover .treatment-thumb img {
            transform: scale(1.06);
        }

        .treatment-body {
            padding: 14px 16px 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .treatment-body h3 {
            font-size: 17px;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .treatment-body p {
            color: #94877c;
            font-size: 11px;
            margin-top: 4px;
        }

        .treatment-price {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .treatment-price strong {
            color: #806b57;
            font-size: 16px;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-weight: 500;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #e9e2d9;
            background: #fff;
            font: inherit;
            color: #40362f;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .choice-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .choice-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 75px;
            border: 1px solid #e9e2d9;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            transition: .2s;
            padding: 12px 14px;
            gap: 3px;
        }

        .choice-card:hover:not(:disabled) {
            border-color: #cdb9a6;
            background: #faf5ee;
        }

        .choice-card.selected {
            border: 2px solid #806b57;
            background: #f0e7dd;
            border-radius: 8px;
        }

        .choice-card:disabled {
            cursor: not-allowed;
            opacity: .45;
            background: #eee8df;
            border-color: #ddd;
        }

        .choice-card strong {
            display: block;
        }

        .choice-card.booked strong {
            color: #b54b4b;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            border: 0;
            background: #806b57;
            color: #fff;
            padding: 13px 25px;
            cursor: pointer;
            font: inherit;
        }

        .btn--step2 {
            background: #6d544a;
            font-weight: 600;
        }

        .btn.secondary {
            color: #806b57;
            background: #eee8df;
        }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .summary {
            background: #eee8df;
            padding: 22px;
            margin-top: 25px;
        }

        .summary h3 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 7px 0;
            border-bottom: 1px solid #ded5ca;
        }

        .summary-total {
            font-family: "Cormorant Garamond", serif;
            font-size: 32px;
            margin-top: 15px;
            color: #806b57;
        }

        .treat-details {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e9e2d9;
        }

        .treat-details .summary-row {
            padding: 10px 0;
            border-bottom: 1px solid #e9e2d9;
            font-size: 13px;
        }

        .treat-details .summary-row:last-child {
            border-bottom: none;
        }

        .treat-name {
            display: block;
            color: #40362f;
            font-weight: 500;
        }

        .treat-price {
            display: block;
            color: #806b57;
            font-weight: 600;
            margin-top: 4px;
            text-align: right;
        }

        .message {
            margin: 12px 0;
            color: #806b57;
        }

        .error {
            color: #b42318;
            margin: 10px 0;
        }

        @media(max-width: 768px) {
            .treatment-grid,
            .choice-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .step-number {
                padding: 7px 11px;
                min-height: 44px;
            }

            .panel { padding: 20px; }
        }

        @media(max-width: 480px) {
            .treatment-grid,
            .choice-grid {
                grid-template-columns: 1fr;
            }

            .steps { gap: 8px; margin-bottom: 28px; }

            .step-number {
                padding: 7px 10px;
                min-height: 44px;
            }

            .panel { padding: 16px; }
            .actions { gap: 10px; }
            .field { margin-bottom: 14px; }
            .page { padding: 26px 16px 52px; }
        }
    </style>
</head>

<body>

<div class="page-top">
    <a href="<?php echo e(route('home')); ?>" class="home-link">
        <span class="home-icon">←</span>
        Home
    </a>
</div>

<main class="page">

    <h1>Reserve Your Experience</h1>
    <p class="subtitle">
        Choose your preferred treatments and create your own moment of relaxation.
    </p>

    <div class="steps">
        <button type="button" class="step-number active" id="stepLabel1" onclick="showStep(1)">01 Treatment</button>
        <button type="button" class="step-number" id="stepLabel2" onclick="showStep(2)">02 Date & Time</button>
        <button type="button" class="step-number" id="stepLabel3" onclick="showStep(3)">03 Room</button>
        <button type="button" class="step-number" id="stepLabel4" onclick="showStep(4)">04 Additional Time</button>
        <button type="button" class="step-number" id="stepLabel5" onclick="showStep(5)">05 Details</button>
    </div>

    <form
        id="reservationForm"
        action="<?php echo e(route('customer.reservation.store')); ?>"
        method="POST"
    >
        <?php echo csrf_field(); ?>

        <input type="hidden" name="tanggal" id="tanggalInput">
        <input type="hidden" name="jam_mulai" id="jamInput">
        <input type="hidden" name="room_id" id="roomInput">
        <input type="hidden" name="additional_minutes" id="additionalInput" value="0">

        <!-- STEP 1: TREATMENT -->

        <section class="step-content active" id="step1">
            <div class="panel">
                <h2>Choose Your Treatment</h2>
                <p class="hint">You can choose more than one treatment.</p>

                <div class="treatment-grid" id="treatmentList">

                    <?php
                        $rebookTreatmentIds = isset($rebookTreatments) ? $rebookTreatments->pluck('id')->toArray() : [];
                    ?>
                    <?php $__currentLoopData = $treatments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $treatment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button
                            type="button"
                            class="treatment-card <?php echo e(in_array($treatment->treatment_id, $rebookTreatmentIds) ? 'selected' : ''); ?>"
                            data-id="<?php echo e($treatment->treatment_id); ?>"
                            data-name="<?php echo e($treatment->nama_treatment); ?>"
                            data-duration="<?php echo e($treatment->durasi); ?>"
                            data-price="<?php echo e($treatment->harga); ?>"
                        >
                            <div class="treatment-thumb">
                                <img
                                    src="<?php echo e(asset('assets/img/' . rawurlencode($treatment->foto))); ?>"
                                    alt="<?php echo e($treatment->nama_treatment); ?>"
                                    loading="lazy"
                                >
                            </div>
                            <div class="treatment-body">
                                <h3><?php echo e($treatment->nama_treatment); ?></h3>
                                <p><?php echo e($treatment->durasi); ?> minutes</p>
                                <div class="treatment-price">
                                    <strong>Rp<?php echo e(number_format($treatment->harga, 0, ',', '.')); ?></strong>
                                </div>
                            </div>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <?php $__errorArgs = ['treatment_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <div class="summary">
                    <div class="summary-row">
                        <span>Selected Treatment</span>
                        <strong id="treatmentCount">0</strong>
                    </div>
                    <div class="summary-row">
                        <span>Total Duration</span>
                        <strong id="treatmentDuration">0 minutes</strong>
                    </div>
                    <div class="summary-total" id="treatmentTotal">Rp0</div>
                </div>

                <div class="actions">
                    <span></span>
                    <button type="button" class="btn" onclick="goToDate()">
                        Continue
                    </button>
                </div>
            </div>
        </section>


        <!-- STEP 2: DATE & TIME (combined) -->

        <section class="step-content" id="step2">
            <div class="panel panel--step2">
                <h2>02 Date & Time</h2>
                <p class="hint">Select your preferred reservation date. Then choose an available time slot.</p>

                <div class="field">
                    <label for="reservationDate">Reservation Date</label>
                    <input
                        type="date"
                        id="reservationDate"
                        min="<?php echo e(now()->toDateString()); ?>"
                        required
                        onchange="goToTime()"
                    >
                </div>

                <p id="timeMessage" class="message">
                    Select your preferred date first.
                </p>
                <div class="choice-grid" id="timeList"></div>

                <div class="actions">
                    <button type="button" class="btn secondary" onclick="showStep(1)">
                        Back
                    </button>
                    <button type="button" class="btn btn--step2" onclick="goToTime()">
                        Continue
                    </button>
                </div>
            </div>
        </section>


        <!-- STEP 3: ROOM -->

        <section class="step-content" id="step3">
            <div class="panel">
                <h2>Choose Your Room</h2>
                <p class="hint">
                    Room availability follows your selected date and time.
                </p>

                <div id="selectedTimeText" class="message"></div>

                <div class="choice-grid" id="roomList"></div>

                <div class="actions">
                    <button type="button" class="btn secondary" onclick="showStep(2)">
                        Back
                    </button>

                    <button type="button" class="btn" onclick="goToAdditional()">
                        Continue
                    </button>
                </div>
            </div>
        </section>


        <!-- STEP 4: ADDITIONAL TIME -->

        <section class="step-content" id="step4">
            <div class="panel">
                <h2>Additional Time</h2>
                <p class="hint">
                    Add more relaxation time. Each additional 10 minutes costs Rp20.000.
                </p>

                <div class="field">
                    <label for="additionalSelect">Additional Duration</label>

                    <select id="additionalSelect">
                        <option value="0">No Additional Time — Rp0</option>
                        <option value="10">10 Minutes — Rp20.000</option>
                        <option value="20">20 Minutes — Rp40.000</option>
                        <option value="30">30 Minutes — Rp60.000</option>
                        <option value="40">40 Minutes — Rp80.000</option>
                        <option value="50">50 Minutes — Rp100.000</option>
                        <option value="60">60 Minutes — Rp120.000</option>
                    </select>
                </div>

                <p id="additionalMessage" class="message"></p>

                <div class="summary" id="priceSummary"></div>

                <div class="actions">
                    <button type="button" class="btn secondary" onclick="showStep(3)">
                        Back
                    </button>

                    <button type="button" class="btn" onclick="goToDetails()">
                        Continue
                    </button>
                </div>
            </div>
        </section>


        <!-- STEP 5: CUSTOMER DETAILS -->

        <section class="step-content" id="step5">
            <div class="panel">
                <h2>Complete Your Reservation</h2>
                <p class="hint">Please check your reservation and complete your details.</p>

                <div class="summary" id="finalSummary"></div>

                <div class="field">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="nama_pelanggan"
                        value="<?php echo e(old('nama_pelanggan', auth()->user()->nama)); ?>"
                        maxlength="200"
                        required
                    >
                </div>

                <div class="field">
                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="no_telepon"
                        value="<?php echo e(old('no_telepon', auth()->user()->no_telepon)); ?>"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="field">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email_pelanggan"
                        value="<?php echo e(old('email_pelanggan', auth()->user()->email)); ?>"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="field">
                    <label>Address</label>
                    <textarea
                        name="alamat"
                        maxlength="1000"
                        required
                    ><?php echo e(old('alamat', auth()->user()->alamat)); ?></textarea>
                </div>

                <div class="field">
                    <label>Notes (Optional)</label>
                    <textarea
                        name="catatan"
                        maxlength="1000"
                        placeholder="Write your additional notes here..."
                    ><?php echo e(old('catatan')); ?></textarea>
                </div>

                <div class="actions">
                    <button type="button" class="btn secondary" onclick="showStep(4)">
                        Back
                    </button>

                    <button type="submit" class="btn" id="submitButton">
                        Confirm Reservation
                    </button>
                </div>
            </div>
        </section>

    </form>
</main>


<script>
    const availabilityUrl = <?php echo json_encode(route('reservation.available'), 15, 512) ?>;

    const state = {
        selectedTreatments: [],
        date: '',
        time: '',
        room: null,
        slots: [],
        additional: 0
    };

    function rupiah(value) {
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function treatmentDuration() {
        return state.selectedTreatments.reduce(
            (sum, item) => sum + Number(item.duration), 0
        );
    }

    function treatmentPrice() {
        return state.selectedTreatments.reduce(
            (sum, item) => sum + Number(item.price), 0
        );
    }

    function additionalPrice() {
        return (state.additional / 10) * 20000;
    }

    function roomPrice() {
        return state.room ? Number(state.room.room_fee) : 0;
    }

    function totalPrice() {
        return treatmentPrice() + additionalPrice() + roomPrice();
    }

    function totalDuration() {
        return treatmentDuration() + state.additional;
    }

    function showStep(number) {
        document.querySelectorAll('.step-content').forEach(el => {
            el.classList.remove('active');
        });

        document.querySelectorAll('.step-number').forEach(el => {
            el.classList.remove('active');
        });

        document.getElementById('step' + number).classList.add('active');
        document.getElementById('stepLabel' + number).classList.add('active');

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }


    // TREATMENT SELECTION

    document.querySelectorAll('.treatment-card').forEach(card => {
        card.addEventListener('click', () => {
            const id = Number(card.dataset.id);

            const index = state.selectedTreatments.findIndex(
                item => item.id === id
            );

            if (index >= 0) {
                state.selectedTreatments.splice(index, 1);
                card.classList.remove('selected');
            } else {
                state.selectedTreatments.push({
                    id: id,
                    name: card.dataset.name,
                    duration: Number(card.dataset.duration),
                    price: Number(card.dataset.price)
                });

                card.classList.add('selected');
            }

            updateTreatmentSummary();
        });
    });


    function updateTreatmentSummary() {
        document.getElementById('treatmentCount').textContent =
            state.selectedTreatments.length + ' treatment(s)';

        document.getElementById('treatmentDuration').textContent =
            treatmentDuration() + ' minutes';

        document.getElementById('treatmentTotal').textContent =
            rupiah(treatmentPrice());
    }


    function goToDate() {
        if (state.selectedTreatments.length === 0) {
            alert('Please select at least one treatment.');
            return;
        }

        showStep(2);
    }


    // DATE AND TIME

    async function goToTime() {
        const date = document.getElementById('reservationDate').value;

        if (!date) {
            alert('Please select a date.');
            return;
        }

        state.date = date;
        state.time = '';
        state.room = null;
        state.additional = 0;

        document.getElementById('additionalSelect').value = '0';

        document.getElementById('tanggalInput').value = date;

        await loadAvailableTimes();
    }


    async function loadAvailableTimes() {
        const container = document.getElementById('timeList');
        const message = document.getElementById('timeMessage');

        container.innerHTML = '';
        message.textContent = 'Checking room availability...';

        const params = new URLSearchParams({
            tanggal: state.date,
            durasi: totalDuration()
        });

        try {
            const response = await fetch(
                availabilityUrl + '?' + params.toString(),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to check availability.');
            }

            state.slots = await response.json();

            if (state.slots.length === 0) {
                message.textContent =
                    'No available time for this date. Please choose another date.';
                return;
            }

            message.textContent = 'Select your preferred time.';

            state.slots.forEach(slot => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'choice-card';

                button.innerHTML = `
                    <strong>${slot.jam_mulai} - ${slot.jam_selesai}</strong>
                    <span>${slot.rooms.filter(room => room.available).length} room(s) available</span>
                `;

                button.addEventListener('click', () => {
                    state.time = slot.jam_mulai;
                    state.room = null;

                    document.getElementById('jamInput').value = state.time;

                    renderRooms(slot);
                    showStep(3);
                });

                container.appendChild(button);
            });

        } catch (error) {
            message.textContent = error.message;
        }
    }


    // ROOM SELECTION

    function renderRooms(slot) {
        const container = document.getElementById('roomList');

        container.innerHTML = '';

        document.getElementById('selectedTimeText').textContent =
            'Selected time: ' + slot.jam_mulai + ' - ' + slot.jam_selesai;

        slot.rooms.forEach(room => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'choice-card';

            if (!room.available) {
                button.disabled = true;
                button.classList.add('booked');
            }

            button.innerHTML = `
                <strong>${room.nomor_kamar}</strong>
                <span>${room.available ? 'Available' : 'Already Booked'}</span>
                <span>${room.room_fee === 0 ? 'Free' : rupiah(room.room_fee)}</span>
            `;

            if (room.available) {
                button.addEventListener('click', () => {
                    state.room = room;

                    document.getElementById('roomInput').value =
                        room.room_id;

                    container.querySelectorAll('button').forEach(item => {
                        item.classList.remove('selected');
                    });

                    button.classList.add('selected');
                });
            }

            container.appendChild(button);
        });
    }


    function goToAdditional() {
        if (!state.room) {
            alert('Please select an available room.');
            return;
        }

        renderPriceSummary();
        showStep(4);
    }


    // ADDITIONAL TIME

    document.getElementById('additionalSelect').addEventListener(
        'change',
        async function () {
            const oldValue = state.additional;

            state.additional = Number(this.value);

            const message = document.getElementById('additionalMessage');

            message.textContent = 'Checking the extended reservation time...';

            const params = new URLSearchParams({
                tanggal: state.date,
                durasi: totalDuration()
            });

            try {
                const response = await fetch(
                    availabilityUrl + '?' + params.toString(),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to check the new duration.');
                }

                const slots = await response.json();

                const matchingSlot = slots.find(
                    slot => slot.jam_mulai === state.time
                );

                const matchingRoom = matchingSlot?.rooms.find(
                    room =>
                        Number(room.room_id) === Number(state.room.room_id) &&
                        room.available
                );

                if (!matchingRoom) {
                    state.additional = oldValue;
                    this.value = String(oldValue);

                    message.textContent =
                        'This room is not available for the extended duration. Choose another time or room.';

                    return;
                }

                state.room = matchingRoom;

                message.textContent =
                    'Your room is available for the selected additional duration.';

                renderPriceSummary();

            } catch (error) {
                state.additional = oldValue;
                this.value = String(oldValue);
                message.textContent = error.message;
            }
        }
    );


    function renderPriceSummary() {
        document.getElementById('priceSummary').innerHTML = `
            <h3>Booking Summary</h3>

            <div class="treat-details">
                ${state.selectedTreatments.map(item => `
                    <div class="summary-row">
                        <span class="treat-name">${item.name}</span>
                        <strong class="treat-price">${rupiah(item.price)}</strong>
                    </div>
                `).join('')}
            </div>

            <div class="summary-row">
                <span>Treatment Total</span>
                <strong>${rupiah(treatmentPrice())}</strong>
            </div>

            <div class="summary-row">
                <span>Additional Time (${state.additional} minutes)</span>
                <strong>${rupiah(additionalPrice())}</strong>
            </div>

            <div class="summary-row">
                <span>Room (${state.room.nomor_kamar})</span>
                <strong>${state.room.room_fee === 0 ? 'Free' : rupiah(state.room.room_fee)}</strong>
            </div>

            <div class="summary-row">
                <span>Total Duration</span>
                <strong>${totalDuration()} minutes</strong>
            </div>

            <div class="summary-total">${rupiah(totalPrice())}</div>
        `;
    }


    // CUSTOMER DETAILS

    function goToDetails() {
        if (!state.room || !state.time) {
            alert('Please select a time and room.');
            showStep(2);
            return;
        }

        renderFinalSummary();
        showStep(5);
    }


    function renderFinalSummary() {
        document.getElementById('finalSummary').innerHTML = `
            <h3>Reservation Summary</h3>

            <div class="treat-details">
                ${state.selectedTreatments.map(item => `
                    <div class="summary-row">
                        <span class="treat-name">${item.name}</span>
                        <strong class="treat-price">${rupiah(item.price)}</strong>
                    </div>
                `).join('')}
            </div>

            <div class="summary-row">
                <span>Date</span>
                <strong>${state.date}</strong>
            </div>

            <div class="summary-row">
                <span>Time</span>
                <strong>${state.time}</strong>
            </div>

            <div class="summary-row">
                <span>Room</span>
                <strong>${state.room.nomor_kamar}</strong>
            </div>

            <div class="summary-row">
                <span>Additional Time</span>
                <strong>${state.additional} minutes</strong>
            </div>

            <div class="summary-row">
                <span>Total Duration</span>
                <strong>${totalDuration()} minutes</strong>
            </div>

            <div class="summary-row">
                <span>Room Fee</span>
                <strong>${state.room.room_fee === 0 ? 'Free' : rupiah(state.room.room_fee)}</strong>
            </div>

            <div class="summary-total">${rupiah(totalPrice())}</div>
        `;
    }


    // SUBMIT RESERVATION

    document.getElementById('reservationForm').addEventListener(
        'submit',
        function (event) {
            if (
                state.selectedTreatments.length === 0 ||
                !state.date ||
                !state.time ||
                !state.room
            ) {
                event.preventDefault();
                alert('Please complete all reservation steps.');
                return;
            }

            document.getElementById('tanggalInput').value = state.date;
            document.getElementById('jamInput').value = state.time;
            document.getElementById('roomInput').value = state.room.room_id;
            document.getElementById('additionalInput').value = state.additional;

            state.selectedTreatments.forEach(item => {
                const input = document.createElement('input');

                input.type = 'hidden';
                input.name = 'treatment_ids[]';
                input.value = item.id;

                this.appendChild(input);
            });

            document.getElementById('submitButton').disabled = true;
            document.getElementById('submitButton').textContent =
                'Saving Reservation...';
        }
    );

<?php if(isset($rebook)): ?>
    <script>
        (function() {
            const rebookData = <?php echo json_encode($rebookTreatments ?? [], 15, 512) ?>;
            const rebook = <?php echo json_encode($rebook ?? null, 15, 512) ?>;

            if (rebookData.length > 0 && rebook?.user_id === <?php echo e(Auth::id()); ?>) {
                state.selectedTreatments = rebookData.map(function(item) {
                    return {
                        id: Number(item.id),
                        name: item.name,
                        duration: Number(item.duration),
                        price: Number(item.price)
                    };
                });

                // Tandai card yang terpilih di DOM
                rebookData.forEach(function(item) {
                    const card = document.querySelector('.treatment-card[data-id="' + item.id + '"]');
                    if (card) {
                        card.classList.add('selected');
                    }
                });

                // Update summary
                updateTreatmentSummary();
            }
        })();
    </script>
    <?php endif; ?>
</script>

</body>
</html><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/reservation.blade.php ENDPATH**/ ?>