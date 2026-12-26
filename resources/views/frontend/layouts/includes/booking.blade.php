<style>
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* HERO SECTION */
    .hero-section {
        margin-top: 16px;
        padding-top: 12px;
        padding-bottom: 36px;
        height: auto;
        min-height: 520px;
        position: relative;
    }

    .reservation-card {
        background: #0f1412;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.32);
        border: 1px solid #1f2b26;
        border-top: 5px solid #0f1412;
        width: 100%;
        z-index: 20;
        position: relative;
        height: auto;
        overflow: visible;
        animation: slideInUp 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* INPUTS & SELECTS */
    .reservation-card .form-control,
    .reservation-card .form-select {
        background-color: #1a221f;
        border: 1px solid #2d3833;
        color: #ffffff !important;
        font-weight: 500;
        height: 40px;
        padding: 0 12px !important;
        font-size: 0.9rem;
        line-height: 38px;
        scroll-margin-top: 110px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .reservation-card .form-select {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        padding-right: 30px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%23FFD700' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M4 6l4 4 4-4'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 9px center !important;
        background-size: 13px 13px !important;
    }

    .reservation-card .form-select option {
        background-color: #1a221f;
        color: #ffffff;
    }

    /* Solid crisp Flatpickr calendar (prevents bleed-through) */
    .flatpickr-calendar {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 12px !important;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.24) !important;
        z-index: 9999 !important;
    }

    .reservation-card .form-control:focus,
    .reservation-card .form-select:focus {
        background-color: #1e2924;
        border-color: #FFD700;
        box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.16);
        color: #fff;
    }

    /* INLINE VALIDATION STATES */
    .field-error-target.is-invalid,
    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18) !important;
    }

    .form-control.is-invalid {
        background-image: none !important;
    }

    .input-group.has-error .input-group-text {
        border-color: #ef4444 !important;
        color: #fca5a5 !important;
    }

    .field-error-msg {
        display: none;
        font-size: 0.72rem;
        line-height: 1.3;
        color: #fca5a5;
        margin-top: 4px;
        font-weight: 500;
    }

    .field-error-msg.visible {
        display: block;
        animation: fadeIn 0.2s ease;
    }

    .field-error-msg a {
        color: #FFD700;
        text-decoration: underline;
        font-weight: 600;
    }

    .form-error-banner {
        display: none;
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.45);
        color: #fecaca;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 0.78rem;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .form-error-banner.visible {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        animation: fadeIn 0.2s ease;
    }

    .form-error-banner i {
        color: #f87171;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .seat-match-pill {
        display: none;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        margin-bottom: 8px;
        align-items: center;
        justify-content: space-between;
    }

    .seat-match-pill.visible { display: flex; }
    .seat-match-pill.pending {
        background: rgba(255, 215, 0, 0.16);
        border: 1px solid rgba(255, 215, 0, 0.55);
        color: #fef08a;
    }
    .seat-match-pill.matched {
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(34, 197, 94, 0.4);
        color: #86efac;
    }
    .seat-match-pill.over {
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.45);
        color: #fca5a5;
    }

    .extra-price-tag {
        color: #FFD700;
        font-size: 0.7rem;
        font-weight: 600;
        margin-left: 4px;
    }

    .extras-subtotal-badge {
        margin-left: auto;
        font-size: 0.72rem;
        font-weight: 700;
        color: #000;
        background: #FFD700;
        border-radius: 999px;
        padding: 1px 8px;
        display: none;
    }

    .extras-subtotal-badge.visible { display: inline-block; }

    #extrasSection {
        display: block;
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        background: #151d1a;
        padding: 0 10px;
        border-radius: 10px;
        border: 1px solid transparent;
        margin-top: 0;
        transition: max-height 0.28s ease, opacity 0.22s ease, padding 0.28s ease, margin-top 0.28s ease, border-color 0.28s ease;
    }

    #extrasSection.is-open {
        max-height: 540px;
        opacity: 1;
        padding: 10px;
        border-color: #26332e;
        margin-top: 6px;
    }

    @media (min-width: 992px) {
        .form-column { position: relative; }
        .reservation-card {
            position: relative;
            top: auto;
            left: auto;
            width: 100%;
        }
        .reservation-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.3);
        }
    }

    .form-header {
        background: #FFD700;
        color: #000;
        padding: 12px 10px;
        text-align: center;
        border-radius: 10px 10px 0 0;
    }
    .form-header h2, .form-header h3 { margin: 0; font-size: 1.2rem; font-weight: 700; color: #000; }
    .form-header p { margin: 0; font-size: 0.75rem; opacity: 0.8; color: #000; }

    /* --- SWAP LOCATIONS BUTTON --- */
    .locations-swap-wrap {
        position: relative;
    }
    .swap-locations-btn {
        position: absolute;
        right: 36px;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1.5px solid #f5d042;
        background: #1c1c1c;
        color: #f5d042;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        cursor: pointer;
        z-index: 6;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
        transition: background-color 0.2s, border-color 0.2s, color 0.2s;
    }
    .swap-locations-btn:hover {
        background: #f5d042;
        color: #111111;
        border-color: #f5d042;
    }
    .swap-locations-btn svg {
        transition: transform 0.25s ease;
    }
    .swap-locations-btn.is-rotated svg {
        transform: rotate(180deg);
    }

    /* ICONS */
    .input-group-text { width: 38px; justify-content: center; background: #2d3833; color: #FFD700; border: 1px solid #2d3833; height: 40px; transition: border-color 0.2s ease, color 0.2s ease; }

    /* TRIP TYPE */
    .trip-type-container { display: flex; gap: 6px; margin: 10px 0; }
    .trip-option { flex: 1; }
    .trip-option input { display: none; }

    .trip-card {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        padding: 6px;
        border: 1px solid #2d3833;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        height: 100%;
        background: #1a221f;
        gap: 6px;
        font-weight: 500;
        color: #a0a0a0;
        font-size: 0.85rem;
    }

    .trip-option input:checked+.trip-card {
        background-color: #FFD700;
        border-color: #FFD700;
        color: #000;
        box-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        font-weight: 700;
    }

    .mini-label { font-size: 0.7rem; color: #ffffff; margin-left: 2px; font-weight: 600; display: block; margin-bottom: 2px; }

    /* EXTRAS TOGGLE - কালার আপডেট করা হয়েছে */
    .extras-toggle {
        color: #ffffff; /* আপনার চাহিদা অনুযায়ী পুনরায় সাদা করা হলো */
        font-weight: 600;
        cursor: pointer;
        padding: 5px 0;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .extras-toggle i {
        color: #FFD700; /* প্লাস আইকনটি গোল্ডেন রাখা হয়েছে হাইলাইটের জন্য */
    }

    /* EXTRAS ROW DESIGN */
    .extra-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        padding-bottom: 6px;
        border-bottom: 1px solid #2d3833;
    }

    .extra-label {
        font-size: 0.8rem;
        color: #e0e0e0;
        font-weight: 500;
        flex-grow: 1;
    }

    .extra-row .form-select {
        width: 68px !important;
        height: 34px !important;
        line-height: 32px !important;
        font-size: 0.8rem !important;
        padding: 0 24px 0 10px !important;
        background-position: right 7px center !important;
        background-size: 12px 12px !important;
        margin-left: 10px;
    }

    .total-price-display {
        font-weight: bold;
        color: #FFD700;
        font-size: 0.85rem;
        min-width: 40px;
        text-align: right;
    }

    /* BUTTON */
    .btn-get-fare {
        width: 100%;
        background: #FFD700;
        color: #000;
        border: none;
        padding: 11px 14px;
        font-size: 0.98rem;
        font-weight: 700;
        border-radius: 8px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: transform 0.15s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-get-fare:hover:not(:disabled) {
        background: #f5c800;
        box-shadow: 0 6px 16px rgba(255, 215, 0, 0.28);
        transform: translateY(-1px);
    }

    .btn-get-fare:active:not(:disabled) { transform: translateY(0); }

    .btn-get-fare:disabled {
        opacity: 0.85;
        cursor: wait;
    }

    .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2.5px solid rgba(0, 0, 0, 0.25);
        border-top-color: #000;
        border-radius: 50%;
        animation: becSpin 0.65s linear infinite;
        display: none;
    }

    .btn-get-fare.is-loading .btn-spinner { display: inline-block; }

    @keyframes becSpin {
        to { transform: rotate(360deg); }
    }

    .footer-note { text-align: center; font-size: 0.72rem; color: #cbd5d1; margin-top: 8px; margin-bottom: 0; }

    ::placeholder { color: #ffffff !important; opacity: 0.9; }

    /* MOBILE OPTIMIZATION */
    @media (max-width: 991px) {
        .hero-section { height: auto; padding-bottom: 20px; }
        .reservation-card { position: static !important; width: 100% !important; min-height: 450px !important; }

        .trip-type-container {
            flex-wrap: nowrap;
            gap: 4px;
        }

        .trip-option { flex: 1; min-width: 0; }

        .trip-card {
            padding: 8px 2px;
            font-size: 0.65rem;
            flex-direction: row;
            gap: 4px;
            white-space: nowrap;
        }
    }
    @media (max-width: 575px) {
        .reservation-card .input-group-text {
            width: 32px;
            font-size: 0.82rem;
        }
        .reservation-card .form-control,
        .reservation-card .form-select {
            font-size: 0.82rem;
            padding-left: 8px !important;
        }
        .reservation-card .form-select {
            padding-right: 24px !important;
            background-position: right 6px center !important;
            background-size: 12px 12px !important;
        }
    }
</style>

<section class="hero-section">
    <div class="container">

        {{-- <h1 class="mb-3 text-primary fw-bold d-flex justify-content-center text-center w-100">
            Logan Airport Car Service
        </h1> --}}
        @if (url()->current() == url('/'))
            <h1 class="mb-3 text-primary fw-bold d-flex justify-content-center text-center w-100">
                Logan Airport Car Service
            </h1>
        @endif

        <div class="row hero-row justify-content-center">
            {{-- FORM COLUMN --}}
            <div class="col-lg-5 form-column mb-4 mb-lg-0">
                <div class="reservation-card" id="floatingCard">
                    <div class="form-header">
                        <h2>Booking Reservation</h2>
                        <p>Instant EMAIL Confirmation</p>
                    </div>

                    <form id="reservationForm" action="{{ route('step2') }}" method="GET" novalidate>
                        <input type="hidden" name="extras_total" id="extrasTotalInput" value="0">

                        <div class="p-2 px-3 pb-3">
                            {{-- SPECIFIC ERROR SUMMARY BANNER --}}
                            <div id="formErrorBanner" class="form-error-banner" role="alert" aria-live="polite">
                                <i class="fas fa-exclamation-circle"></i>
                                <span id="formErrorBannerText"></span>
                            </div>

                            {{-- DATE & TIME --}}
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <div class="input-group" id="dateGroup">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="text" id="date" name="date" aria-label="Pickup Date" class="form-control flatpickr-input" placeholder="Date" readonly required>
                                    </div>
                                    <div id="dateError" class="field-error-msg"></div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group" id="timeGroup">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                        <select id="time" name="time" aria-label="Pickup Time" class="form-select" required>
                                            <option value="">Time</option>
                                        </select>
                                    </div>
                                    <div id="timeError" class="field-error-msg"></div>
                                </div>
                            </div>

                            {{-- TRIP TYPE --}}
                            <div class="trip-type-container">
                                <div class="trip-option">
                                    <input type="radio" name="tripType" id="type_from" value="fromAirport" checked>
                                    <label class="trip-card" for="type_from"><i class="fas fa-plane-arrival"></i><span>From Airport</span></label>
                                </div>
                                <div class="trip-option">
                                    <input type="radio" name="tripType" id="type_to" value="toAirport">
                                    <label class="trip-card" for="type_to"><i class="fas fa-plane-departure"></i><span>To Airport</span></label>
                                </div>
                                <div class="trip-option">
                                    <input type="radio" name="tripType" id="type_ptp" value="doorToDoor">
                                    <label class="trip-card" for="type_ptp"><i class="fas fa-map-marker-alt"></i><span>Door-to-Door</span></label>
                                </div>
                            </div>

                            {{-- LOCATIONS --}}
                            <div class="locations-swap-wrap mb-2">
                                <div class="mb-2">
                                    <div id="fromLocation"></div>
                                    <div id="fromError" class="field-error-msg"></div>
                                </div>
                                <button type="button" id="swapLocationsBtn" class="swap-locations-btn" title="Swap pickup &amp; drop-off" aria-label="Swap pickup and drop-off locations">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 16V4m0 0L3 8m4-4 4 4M17 8v12m0 0 4-4m-4 4-4-4"/>
                                    </svg>
                                </button>
                                <div>
                                    <div id="toLocation"></div>
                                    <div id="toError" class="field-error-msg"></div>
                                </div>
                            </div>

                            {{-- PASSENGERS --}}
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <span class="mini-label">Adults (6+)</span>
                                    <div class="input-group" id="adultsGroup">
                                        <span class="input-group-text"><i class="fas fa-users"></i></span>
                                        <select name="adults" id="adults" aria-label="Number of Adults" class="form-select" required>
                                            <option value="">Select</option>
                                            @for ($i = 1; $i <= 12; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                        </select>
                                    </div>
                                    <div id="adultsError" class="field-error-msg"></div>
                                </div>
                                <div class="col-6">
                                    <span class="mini-label">Children (&lt;7)</span>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-child"></i></span>
                                        <select name="children" id="children" aria-label="Number of Children" class="form-select">
                                            <option value="">0</option>
                                            @for ($i = 1; $i <= 4; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- LUGGAGE --}}
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <span class="mini-label">Luggage</span>
                                    <div class="input-group" id="luggageGroup">
                                        <span class="input-group-text"><i class="fas fa-suitcase"></i></span>
                                        <select name="luggage" id="luggage" aria-label="Number of Luggage" class="form-select" required>
                                            <option value="">Select</option>
                                            @for ($i = 0; $i <= 12; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                        </select>
                                    </div>
                                    <div id="luggageError" class="field-error-msg"></div>
                                </div>
                                <div class="col-6">
                                    <span class="mini-label">Child Seats</span>
                                    <div class="input-group" id="childSeatsGroup">
                                        <span class="input-group-text"><i class="fas fa-chair"></i></span>
                                        <select name="seats_dummy" id="childSeatsTrigger" aria-label="Number of Child Seats" class="form-select">
                                            <option value="0">None</option>
                                            @for ($i = 1; $i <= 4; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- EXTRAS SECTION --}}
                            <div>
                                <div class="extras-toggle" id="toggleExtrasBtn" role="button" tabindex="0" aria-expanded="false">
                                    <i class="fas fa-plus-circle" id="extrasToggleIcon"></i>
                                    <span>Add Stops &amp; Specific Seats/Pets</span>
                                    <span id="extrasSubtotalBadge" class="extras-subtotal-badge">+$0</span>
                                </div>

                                <div id="extrasSection">
                                    <div id="seatMatchPill" class="seat-match-pill" aria-live="polite">
                                        <span id="seatMatchText"></span>
                                    </div>
                                    <div id="seatsError" class="field-error-msg mb-2"></div>

                                    <div class="extra-row">
                                        <div class="extra-label">Stopover <span class="extra-price-tag">+${{ $settings->stopover_fee ?? 0 }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <select id="stopover" name="stopover" data-price="{{ $settings->stopover_fee ?? 0 }}" class="form-select form-select-sm">
                                                <option value="0">0</option><option value="1">1</option><option value="2">2</option>
                                            </select>
                                            <div id="stopoverDisplay" class="total-price-display">$0</div>
                                        </div>
                                    </div>
                                    <div class="extra-row">
                                        <div class="extra-label">Pets <span class="extra-price-tag">+${{ $settings->stopover_fee ?? 0 }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <select id="pets" name="pets" data-price="{{ $settings->stopover_fee ?? 0 }}" class="form-select form-select-sm">
                                                <option value="0">0</option><option value="1">1</option><option value="2">2</option>
                                            </select>
                                            <div id="petsDisplay" class="total-price-display">$0</div>
                                        </div>
                                    </div>
                                    <div class="extra-row">
                                        <div class="extra-label">Infant Seat <span class="extra-price-tag">+${{ $settings->child_seat_fee ?? 0 }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <select id="infantSeat" name="infant_seat" data-price="{{ $settings->child_seat_fee ?? 0 }}" class="form-select form-select-sm">
                                                <option value="0">0</option><option value="1">1</option><option value="2">2</option>
                                            </select>
                                            <div id="infantSeatDisplay" class="total-price-display">$0</div>
                                        </div>
                                    </div>
                                    <div class="extra-row">
                                        <div class="extra-label">Front Facing <span class="extra-price-tag">+${{ $settings->regular_Seat_rules ?? 0 }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <select id="frontSeat" name="front_seat" data-price="{{ $settings->regular_Seat_rules ?? 0 }}" class="form-select form-select-sm">
                                                <option value="0">0</option><option value="1">1</option><option value="2">2</option>
                                            </select>
                                            <div id="frontSeatDisplay" class="total-price-display">$0</div>
                                        </div>
                                    </div>
                                    <div class="extra-row" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                                        <div class="extra-label">Booster Seat <span class="extra-price-tag">+${{ $settings->booster_seat_fee ?? 0 }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <select id="boosterSeat" name="booster_seat" data-price="{{ $settings->booster_seat_fee ?? 0 }}" class="form-select form-select-sm">
                                                <option value="0">0</option><option value="1">1</option><option value="2">2</option>
                                            </select>
                                            <div id="boosterSeatDisplay" class="total-price-display">$0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" id="submitFareBtn" class="btn-get-fare">
                                <span class="btn-spinner" aria-hidden="true"></span>
                                <span id="submitFareText">Get Fare &amp; Reserve</span>
                            </button>
                            <p class="footer-note">Pay $1 to confirm &bull; Balance after service &bull; 24/7 support</p>
                        </div>
                    </form>
                </div>
            </div>

            {{-- DESCRIPTION / IMAGE --}}
            <div class="col-lg-7 ">
                <div class="description-column">
                    <p class="mb-1">
                       Boston Express Cab – Seamless Airport Transfers & Luxury City Rides
                    </p>
                    <div class="hero-img-wrapper">
                        @if (isset($defaultVehicle['image']) && !empty($defaultVehicle['image']))
                            <img src="{{ asset($defaultVehicle['image']) }}" alt="Vehicle" class="hero-img">
                        @else
                            <img src="{{ asset('images/home1.jpeg') }}" alt="Default Car" class="hero-img">
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- SCRIPTS (Zero jQuery — native fetch + Alpine.js ready) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    const bostonNow = {
        year: {{ now()->setTimezone('America/New_York')->year }},
        month: {{ now()->setTimezone('America/New_York')->month }} - 1,
        day: {{ now()->setTimezone('America/New_York')->day }},
        hour: {{ now()->setTimezone('America/New_York')->hour }},
        minute: {{ now()->setTimezone('America/New_York')->minute }}
    };
</script>

{{-- LOGIC SCRIPT --}}
<script>
    let mapInitialized = false;
    let placesLib = null;

    async function initMap() {
        try {
            placesLib = await google.maps.importLibrary("places");
            mapInitialized = true;
            if (typeof window.updateTrip === 'function') { window.updateTrip(); }
        } catch (error) { console.error("Google Maps Error:", error); }
    }

    async function initAutocomplete(id) {
        if (!placesLib) { setTimeout(() => initAutocomplete(id), 500); return; }
        const input = document.getElementById(id);
        if (!input) return;
        new placesLib.Autocomplete(input, { types: ["geocode"], componentRestrictions: { country: "us" }, fields: ["address_components", "geometry", "icon", "name"] });
        input.addEventListener('keydown', (e) => { if(e.key === "Enter") e.preventDefault(); });
    }

    document.addEventListener("DOMContentLoaded", () => {
        flatpickr("#date", { minDate: "today", dateFormat: "Y-m-d", disableMobile: true, theme: "light", allowInput: true });

        const adultsSelect = document.getElementById('adults');
        const childrenSelect = document.getElementById('children');
        const luggageSelect = document.getElementById('luggage');

   function updateLuggageOption() {
    const valAdults = parseInt(adultsSelect.value) || 0;
    const valChildren = parseInt(childrenSelect.value) || 0;
    const totalPax = valAdults + valChildren;

    // ইউজার বর্তমানে যেটা সিলেক্ট করে রেখেছে সেটা আগে সেভ করে রাখা হচ্ছে
    const savedValue = luggageSelect.value;

    if (totalPax === 0) return;

    fetch(`/capacity-luggage?passenger=${encodeURIComponent(totalPax)}`, {
        headers: { 'Accept': 'application/json' }
    })
        .then(res => res.ok ? res.json() : Promise.reject(res.status))
        .then(response => {
            const maxLuggage = (response && response.capacity_luggage !== undefined) ? parseInt(response.capacity_luggage) : 12;

            let html = '<option value="">Select</option>';
            for (let i = 0; i <= maxLuggage; i++) {
                html += `<option value="${i}">${i}</option>`;
            }

            luggageSelect.innerHTML = html;

            if (savedValue !== "" && parseInt(savedValue) <= maxLuggage) {
                luggageSelect.value = savedValue;
            } else if (savedValue !== "" && parseInt(savedValue) > maxLuggage) {
                luggageSelect.value = maxLuggage;
            }
        })
        .catch(() => {
            let html = '<option value="">Select</option>';
            for (let i = 0; i <= 12; i++) { html += `<option value="${i}">${i}</option>`; }
            luggageSelect.innerHTML = html;
            if (savedValue !== "") luggageSelect.value = savedValue;
        });
}
        if (adultsSelect) adultsSelect.addEventListener('change', updateLuggageOption);
        if (childrenSelect) childrenSelect.addEventListener('change', updateLuggageOption);

        const fromLoc = document.getElementById("fromLocation");
        const toLoc = document.getElementById("toLocation");
        let airports = [];
        fetch("/airports", { headers: { 'Accept': 'application/json' } })
            .then(res => res.ok ? res.json() : [])
            .then(data => { if (Array.isArray(data)) { airports = data; window.updateTrip(); } })
            .catch(() => { window.updateTrip(); });

        function buildAirportSelect(name) {
            let html = `<select name="${name}" id="${name}" aria-label="${name === 'from_airport' ? 'Pickup Airport' : 'Drop-Off Airport'}" class="form-select" required><option value="">Select Airport</option>`;
            airports.forEach(airport => {
                let isSelected = (airport.name.trim() === "Boston Logan International Airport") ? "selected" : "";
                html += `<option value="${airport.id}" data-address="${airport.address}" ${isSelected}>${airport.name}</option>`;
            });
            html += `</select>`;
            return html;
        }

        window.updateTrip = function() {
            const tEl = document.querySelector('input[name="tripType"]:checked');
            if (!tEl) return;
            const t = tEl.value;
            if (t === 'fromAirport') {
                fromLoc.innerHTML = buildAirportSelect("from_airport");
                toLoc.innerHTML = `<input type="text" name="to_address" id="toAddress" aria-label="Drop Off Address" class="form-control" placeholder="Drop Off Address" required>`;
                initAutocomplete("toAddress");
                attachAirportSelectEvent("from_airport", "fromAddress");
            } else if (t === 'toAirport') {
                fromLoc.innerHTML = `<input type="text" name="from_address" id="fromAddress" aria-label="Pick Up Address" class="form-control" placeholder="Pick Up Address" required>`;
                toLoc.innerHTML = buildAirportSelect("to_airport");
                initAutocomplete("fromAddress");
                attachAirportSelectEvent("to_airport", "toAddress");
            } else {
                fromLoc.innerHTML = `<input type="text" name="from_address" id="fromAddress" aria-label="Pick Up Address" class="form-control" placeholder="Pick Up Address" required>`;
                toLoc.innerHTML = `<input type="text" name="to_address" id="toAddress" aria-label="Drop Off Address" class="form-control" placeholder="Drop Off Address" required>`;
                initAutocomplete("fromAddress");
                initAutocomplete("toAddress");
            }
        }

        function attachAirportSelectEvent(selectName, inputId) {
            const sel = document.querySelector(`select[name="${selectName}"]`);
            if (!sel) return;
            sel.addEventListener("change", () => {
                const selectedOption = sel.options[sel.selectedIndex];
                if (!selectedOption || !selectedOption.value) return;
                const address = selectedOption.getAttribute("data-address") || "";
                let input = document.getElementById(inputId);
                if (!input) { input = document.createElement("input"); input.type = "hidden"; input.id = inputId; input.name = inputId; sel.parentElement.appendChild(input); }
                input.value = address;
            });
            if (sel.value) sel.dispatchEvent(new Event('change'));
        }
        document.querySelectorAll('input[name="tripType"]').forEach(r => r.addEventListener('change', window.updateTrip));

        // Swap pickup & drop-off locations cleanly without losing typed addresses
        const swapBtn = document.getElementById("swapLocationsBtn");
        if (swapBtn) {
            swapBtn.addEventListener("click", () => {
                swapBtn.classList.toggle("is-rotated");
                const checked = document.querySelector('input[name="tripType"]:checked');
                const mode = checked ? checked.value : 'fromAirport';

                if (mode === 'fromAirport') {
                    const oldAirport = fromLoc.querySelector('select[name="from_airport"]')?.value || '';
                    const oldAddress = toLoc.querySelector('input[name="to_address"]')?.value || '';
                    const toRadio = document.getElementById('type_to');
                    if (toRadio) toRadio.checked = true;
                    window.updateTrip();
                    const newAddr = fromLoc.querySelector('input[name="from_address"]');
                    const newSel = toLoc.querySelector('select[name="to_airport"]');
                    if (newAddr) newAddr.value = oldAddress;
                    if (newSel && oldAirport) {
                        newSel.value = oldAirport;
                        newSel.dispatchEvent(new Event('change'));
                    }
                } else if (mode === 'toAirport') {
                    const oldAddress = fromLoc.querySelector('input[name="from_address"]')?.value || '';
                    const oldAirport = toLoc.querySelector('select[name="to_airport"]')?.value || '';
                    const fromRadio = document.getElementById('type_from');
                    if (fromRadio) fromRadio.checked = true;
                    window.updateTrip();
                    const newSel = fromLoc.querySelector('select[name="from_airport"]');
                    const newAddr = toLoc.querySelector('input[name="to_address"]');
                    if (newSel && oldAirport) {
                        newSel.value = oldAirport;
                        newSel.dispatchEvent(new Event('change'));
                    }
                    if (newAddr) newAddr.value = oldAddress;
                } else {
                    const f = fromLoc.querySelector('input[name="from_address"]');
                    const t = toLoc.querySelector('input[name="to_address"]');
                    if (f && t) {
                        const tmp = f.value;
                        f.value = t.value;
                        t.value = tmp;
                    }
                }
                clearFieldError(null, "fromError");
                clearFieldError(null, "toError");
            });
        }

        const timeSelect = document.getElementById("time");
        for (let h = 0; h < 24; h++) {
            for (let m = 0; m < 60; m += 15) {
                let hh = String(h).padStart(2, '0'); let mmStr = String(m).padStart(2, '0'); let ampm = h < 12 ? 'AM' : 'PM'; let dH = h % 12 || 12;
                timeSelect.innerHTML += `<option value="${hh}:${mmStr}">${dH}:${mmStr} ${ampm}</option>`;
            }
        }

        // ==========================================
        // EXTRAS, LIVE COUNTER & INLINE VALIDATION (Vanilla JS, Zero jQuery)
        // ==========================================
        const sectionEl = document.getElementById("extrasSection");
        const toggleBtn = document.getElementById("toggleExtrasBtn");
        const toggleIcon = document.getElementById("extrasToggleIcon");
        const childTrigger = document.getElementById("childSeatsTrigger");
        const errorBanner = document.getElementById("formErrorBanner");
        const errorBannerText = document.getElementById("formErrorBannerText");
        const seatMatchPill = document.getElementById("seatMatchPill");
        const seatMatchText = document.getElementById("seatMatchText");
        const extrasSubtotalBadge = document.getElementById("extrasSubtotalBadge");
        const submitBtn = document.getElementById("submitFareBtn");
        const submitText = document.getElementById("submitFareText");

        function setFieldError(inputEl, errorId, message, groupId = null) {
            const errEl = document.getElementById(errorId);
            if (inputEl) inputEl.classList.add("is-invalid");
            if (groupId) {
                const grp = document.getElementById(groupId);
                if (grp) grp.classList.add("has-error");
            }
            if (errEl) {
                errEl.innerHTML = message;
                errEl.classList.add("visible");
            }
        }

        function clearFieldError(inputEl, errorId, groupId = null) {
            const errEl = document.getElementById(errorId);
            if (inputEl) inputEl.classList.remove("is-invalid");
            if (groupId) {
                const grp = document.getElementById(groupId);
                if (grp) grp.classList.remove("has-error");
            }
            if (errEl) {
                errEl.innerHTML = "";
                errEl.classList.remove("visible");
            }
            if (errorBanner && document.querySelectorAll("#reservationForm .is-invalid").length === 0) {
                errorBanner.classList.remove("visible");
            }
        }

        function clearAllErrors() {
            document.querySelectorAll("#reservationForm .is-invalid").forEach(el => el.classList.remove("is-invalid"));
            document.querySelectorAll("#reservationForm .has-error").forEach(el => el.classList.remove("has-error"));
            document.querySelectorAll("#reservationForm .field-error-msg").forEach(el => {
                el.innerHTML = "";
                el.classList.remove("visible");
            });
            if (errorBanner) errorBanner.classList.remove("visible");
        }

        function showBanner(text) {
            if (!errorBanner || !errorBannerText) return;
            errorBannerText.textContent = text;
            errorBanner.classList.add("visible");
        }

        function isExtrasOpen() {
            return sectionEl && sectionEl.classList.contains("is-open");
        }

        function setExtrasOpen(open) {
            if (!sectionEl) return;
            sectionEl.classList.toggle("is-open", open);
            if (toggleBtn) toggleBtn.setAttribute("aria-expanded", open ? "true" : "false");
            if (toggleIcon) toggleIcon.className = open ? "fas fa-minus-circle" : "fas fa-plus-circle";
        }

        if (toggleBtn) {
            const handleToggle = (e) => {
                if (e.type === "keydown" && e.key !== "Enter" && e.key !== " ") return;
                if (e.type === "keydown") e.preventDefault();
                setExtrasOpen(!isExtrasOpen());
            };
            toggleBtn.addEventListener("click", handleToggle);
            toggleBtn.addEventListener("keydown", handleToggle);
        }

        function updateSeatMatchStatus() {
            const requiredSeats = parseInt(childTrigger.value) || 0;
            const vInfant = parseInt(document.getElementById("infantSeat").value) || 0;
            const vFront = parseInt(document.getElementById("frontSeat").value) || 0;
            const vBooster = parseInt(document.getElementById("boosterSeat").value) || 0;
            const assigned = vInfant + vFront + vBooster;

            if (requiredSeats === 0 && assigned === 0) {
                seatMatchPill.className = "seat-match-pill";
                clearFieldError(null, "seatsError");
                return true;
            }

            if (assigned === requiredSeats) {
                seatMatchPill.className = "seat-match-pill visible matched";
                seatMatchText.textContent = `✓ Child seats assigned: ${assigned} of ${requiredSeats}`;
                clearFieldError(null, "seatsError");
                return true;
            } else if (assigned < requiredSeats) {
                seatMatchPill.className = "seat-match-pill visible pending";
                seatMatchText.textContent = `Assign ${requiredSeats - assigned} more seat(s) below (${assigned}/${requiredSeats})`;
                return false;
            } else {
                seatMatchPill.className = "seat-match-pill visible over";
                seatMatchText.textContent = `Selected ${assigned} seats, but Child Seats is ${requiredSeats}`;
                return false;
            }
        }

        if (childTrigger) {
            childTrigger.addEventListener("change", function() {
                if (this.value !== "0" && !isExtrasOpen()) {
                    setExtrasOpen(true);
                }
                updateSeatMatchStatus();
            });
        }

        const items = [
            { id: 'stopover', price: {{ $settings->stopover_fee ?? 0 }} },
            { id: 'pets', price: {{ $settings->stopover_fee ?? 0 }} },
            { id: 'infantSeat', price: {{ $settings->child_seat_fee ?? 0 }} },
            { id: 'frontSeat', price: {{ $settings->regular_Seat_rules ?? 0 }} },
            { id: 'boosterSeat', price: {{ $settings->booster_seat_fee ?? 0 }} }
        ];

        items.forEach(item => {
            const el = document.getElementById(item.id);
            if (el) {
                el.addEventListener("change", () => {
                    const total = (parseInt(el.value) || 0) * item.price;
                    document.getElementById(item.id + "Display").innerText = "$" + total;
                    calculateTotalExtras();
                    updateSeatMatchStatus();
                });
            }
        });

        function calculateTotalExtras() {
            let total = 0;
            items.forEach(item => { const el = document.getElementById(item.id); if (el) total += (parseInt(el.value) || 0) * item.price; });
            document.getElementById("extrasTotalInput").value = total;
            if (extrasSubtotalBadge) {
                if (total > 0) {
                    extrasSubtotalBadge.textContent = `+$${total}`;
                    extrasSubtotalBadge.classList.add("visible");
                } else {
                    extrasSubtotalBadge.classList.remove("visible");
                }
            }
        }

        // Auto-clear field errors as user interacts
        const dateInput = document.getElementById("date");
        const timeInput = document.getElementById("time");
        if (dateInput) dateInput.addEventListener("change", () => clearFieldError(dateInput, "dateError", "dateGroup"));
        if (timeInput) timeInput.addEventListener("change", () => clearFieldError(timeInput, "timeError", "timeGroup"));
        if (adultsSelect) adultsSelect.addEventListener("change", () => clearFieldError(adultsSelect, "adultsError", "adultsGroup"));
        if (luggageSelect) luggageSelect.addEventListener("change", () => clearFieldError(luggageSelect, "luggageError", "luggageGroup"));

        fromLoc.addEventListener("input", () => clearFieldError(fromLoc.querySelector("input, select"), "fromError"));
        fromLoc.addEventListener("change", () => clearFieldError(fromLoc.querySelector("input, select"), "fromError"));
        toLoc.addEventListener("input", () => clearFieldError(toLoc.querySelector("input, select"), "toError"));
        toLoc.addEventListener("change", () => clearFieldError(toLoc.querySelector("input, select"), "toError"));
        document.querySelectorAll('input[name="tripType"]').forEach(r => r.addEventListener('change', () => {
            clearFieldError(null, "fromError");
            clearFieldError(null, "toError");
            if (errorBanner) errorBanner.classList.remove("visible");
        }));

        // Reset button if user returns via browser Back button (bfcache)
        window.addEventListener("pageshow", () => {
            if (submitBtn && submitText) {
                submitBtn.disabled = false;
                submitBtn.classList.remove("is-loading");
                submitText.textContent = "Get Fare & Reserve";
            }
        });

        const form = document.getElementById("reservationForm");
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            clearAllErrors();

            const missingLabels = [];
            let firstInvalid = null;

            const trackInvalid = (el) => { if (!firstInvalid && el) firstInvalid = el; };

            if (!dateInput.value) {
                setFieldError(dateInput, "dateError", "Select a pickup date.", "dateGroup");
                missingLabels.push("Pickup Date");
                trackInvalid(dateInput);
            }
            if (!timeInput.value) {
                setFieldError(timeInput, "timeError", "Select a pickup time.", "timeGroup");
                missingLabels.push("Pickup Time");
                trackInvalid(timeInput);
            }

            const fromEl = fromLoc.querySelector('[name="from_airport"]') || fromLoc.querySelector('[name="from_address"]');
            const toEl = toLoc.querySelector('[name="to_airport"]') || toLoc.querySelector('[name="to_address"]');
            const isFromAirport = Boolean(fromLoc.querySelector('[name="from_airport"]'));
            const isToAirport = Boolean(toLoc.querySelector('[name="to_airport"]'));

            if (!fromEl || !fromEl.value.trim()) {
                setFieldError(fromEl, "fromError", isFromAirport ? "Please select a pickup airport." : "Please enter your pickup address.");
                missingLabels.push(isFromAirport ? "Pickup Airport" : "Pickup Address");
                trackInvalid(fromEl);
            }
            if (!toEl || !toEl.value.trim()) {
                setFieldError(toEl, "toError", isToAirport ? "Please select a drop-off airport." : "Please enter your drop-off address.");
                missingLabels.push(isToAirport ? "Drop-Off Airport" : "Drop-Off Address");
                trackInvalid(toEl);
            }

            if (!adultsSelect.value) {
                setFieldError(adultsSelect, "adultsError", "Select number of adults.", "adultsGroup");
                missingLabels.push("Adults");
                trackInvalid(adultsSelect);
            }
            if (luggageSelect.value === "") {
                setFieldError(luggageSelect, "luggageError", "Select luggage count (0 if none).", "luggageGroup");
                missingLabels.push("Luggage");
                trackInvalid(luggageSelect);
            }

            if (missingLabels.length > 0) {
                showBanner("Please complete: " + missingLabels.join(", "));
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: "smooth", block: "center" });
                    if (firstInvalid !== dateInput) {
                        firstInvalid.focus({ preventScroll: true });
                    }
                }
                return;
            }

            // Max passenger check (largest vehicle holds 12)
            const totalPaxSubmit = (parseInt(adultsSelect.value) || 0) + (parseInt(childrenSelect.value) || 0);
            if (totalPaxSubmit > 12) {
                setFieldError(adultsSelect, "adultsError", 'Max 12 passengers online. For groups call <a href="tel:+16172306362">617-230-6362</a>.', "adultsGroup");
                showBanner(`Total passengers (${totalPaxSubmit}) exceeds the maximum limit of 12.`);
                adultsSelect.focus();
                return;
            }

            // Child seats mismatch check (inline inside extras panel)
            const requiredSeats = parseInt(childTrigger.value) || 0;
            const vInfant = parseInt(document.getElementById("infantSeat").value) || 0;
            const vFront = parseInt(document.getElementById("frontSeat").value) || 0;
            const vBooster = parseInt(document.getElementById("boosterSeat").value) || 0;
            const assignedSeats = vInfant + vFront + vBooster;

            if (requiredSeats !== assignedSeats) {
                if (!isExtrasOpen()) setExtrasOpen(true);
                updateSeatMatchStatus();
                setFieldError(null, "seatsError", `Please match your selection: you chose ${requiredSeats} Child Seat(s) above, and assigned ${assignedSeats} specific seat(s) below.`);
                showBanner(`Child seat selection mismatch (${assignedSeats} of ${requiredSeats} assigned).`);
                sectionEl.scrollIntoView({ behavior: "smooth", block: "center" });
                return;
            }

            // Date/Time validation (Boston time)
            const [selYear, selMonth, selDay] = dateInput.value.split('-').map(Number);
            const [selHour, selMin] = timeInput.value.split(':').map(Number);
            const selectedDateTime = new Date(selYear, selMonth - 1, selDay, selHour, selMin);
            const nowBostonDate = new Date(bostonNow.year, bostonNow.month, bostonNow.day, bostonNow.hour, bostonNow.minute);

            if (selectedDateTime < nowBostonDate) {
                setFieldError(timeInput, "timeError", "Selected date/time is in the past.", "timeGroup");
                showBanner("Please choose a future pickup date and time.");
                timeInput.focus();
                return;
            }

            const minBookingTime = new Date(nowBostonDate.getTime() + 2 * 60 * 60 * 1000);
            if (selectedDateTime < minBookingTime) {
                setFieldError(timeInput, "timeError", 'Online bookings need 2h notice. Urgent? Call <a href="tel:+16172306362">617-230-6362</a>.', "timeGroup");
                showBanner("Bookings require at least 2 hours advance notice.");
                timeInput.focus();
                return;
            }

            // Instant loading state & submit (no artificial 1s popup delay)
            if (submitBtn && submitText) {
                submitBtn.disabled = true;
                submitBtn.classList.add("is-loading");
                submitText.textContent = "Checking Availability...";
            }
            form.submit();
        });
    });
</script>

{{-- GOOGLE MAPS API (Loaded LAST to ensure initMap is defined) --}}
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&loading=async&callback=initMap"
    async
    defer>
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
