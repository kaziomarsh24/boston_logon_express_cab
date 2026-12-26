@extends('frontend.app')
@section('title', 'Passenger Information | Boston Express Cab')

@section('content')
@php
    use Carbon\Carbon;
    $rawDate = request('date') ?? now()->toDateString();
    $rawTime = request('time') ?? '12:00';
    try {
        $bostonDateTime = Carbon::createFromFormat('Y-m-d H:i', $rawDate . ' ' . $rawTime, 'America/New_York');
    } catch (\Throwable $e) {
        $bostonDateTime = Carbon::now('America/New_York');
    }
    $formattedDate = $bostonDateTime->format('l, F j, Y');
    $formattedTime = $bostonDateTime->format('g:i A');

    $fare = request('fare', []);
    $tripType = request('trip_type') ?? request('tripType') ?? 'fromAirport';
    $isAirportTrip = in_array($tripType, ['fromAirport', 'toAirport'], true);
    $isFlightRequired = $tripType === 'fromAirport';
    $serviceLabel = $tripType === 'fromAirport'
        ? 'From Airport'
        : ($tripType === 'toAirport' ? 'To Airport' : 'Door-to-Door');

    $totalFare = (float) ($fare['total'] ?? 0);
    $cashFare = (float) (request('pay_cash') ?? ($totalFare * 0.9));
    $vehicleDisplay = $fare['name'] ?? 'Luxury Vehicle';
    if (strtolower(trim($vehicleDisplay)) === 'luxury vehicle') {
        $vehicleDisplay = 'Luxury Vehicle';
    }
    $excludedKeys = [
        '_token', 'is_traveler', 'passenger_name', 'passenger_email',
        'airline_name', 'flight_number', 'phone_country_code',
        'phone_number', 'alternate_phone', 'mailing_address', 'special_needs',
        'booker_name', 'booker_email', 'booker_phone',
    ];
    $renderHiddenInputs = function ($data, $prefix = '') use (&$renderHiddenInputs) {
        foreach ($data as $key => $value) {
            $name = $prefix === '' ? $key : $prefix . '[' . $key . ']';
            if (is_array($value)) {
                $renderHiddenInputs($value, $name);
            } else {
                echo '<input type="hidden" name="' . e($name) . '" value="' . e((string) $value) . '">' . PHP_EOL;
            }
        }
    };
@endphp

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .s3-page {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f4f7fb;
        color: #0f172a;
        padding: 28px 0 64px;
        min-height: 80vh;
    }

    /* STEPPER (Matches Step 2) */
    .s3-stepper {
        display: flex;
        align-items: center;
        justify-content: center;
        max-width: 720px;
        margin: 0 auto 24px;
        padding: 0 12px;
    }
    .s3-step {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #64748b;
        white-space: nowrap;
    }
    .s3-step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
        flex-shrink: 0;
    }
    .s3-step.done .s3-step-num { background: #10b981; color: #fff; }
    .s3-step.done { color: #059669; }
    .s3-step.active .s3-step-num {
        background: #1d6fa5;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(29, 111, 165, 0.16);
    }
    .s3-step.active { color: #0f172a; font-weight: 700; }
    .s3-step-line { flex: 1; height: 2px; background: #cbd5e1; margin: 0 10px; min-width: 18px; }
    .s3-step-line.done { background: #10b981; }

    .s3-container { max-width: 1240px; margin: 0 auto; padding: 0 18px; }
    .s3-grid {
        display: grid;
        grid-template-columns: 1fr 370px;
        gap: 24px;
        align-items: start;
    }

    .s3-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .s3-card-head {
        background: linear-gradient(135deg, #1d6fa5, #15537d);
        color: #fff;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .s3-card-head h1, .s3-card-head h2 {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        color: #fff;
    }
    .s3-card-body { padding: 22px; }

    /* TRAVELER TOGGLE */
    .s3-traveler-bar {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .s3-traveler-bar > span { font-weight: 700; font-size: 0.92rem; color: #0f172a; }
    .s3-radio-group { display: flex; gap: 10px; }
    .s3-radio-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1.5px solid #cbd5e1;
        background: #fff;
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .s3-radio-pill.active {
        border-color: #1d6fa5;
        background: #eff6ff;
        color: #1d4ed8;
    }
    .s3-radio-pill input { accent-color: #1d6fa5; margin: 0; }

    /* BOOKER BOX */
    .s3-booker-box {
        background: #f8fafc;
        border: 1px dashed #94a3b8;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 18px;
    }

    /* ERROR BANNER */
    .s3-error-banner {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.86rem;
        font-weight: 600;
        margin-bottom: 18px;
    }

    /* FIELDS */
    .s3-label {
        display: block;
        font-size: 0.84rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    .s3-req { color: #dc2626; margin-left: 2px; }
    .s3-input, .s3-select, .s3-textarea {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 0.92rem;
        color: #0f172a;
        background: #fff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .s3-input:focus, .s3-select:focus, .s3-textarea:focus {
        outline: none;
        border-color: #1d6fa5;
        box-shadow: 0 0 0 3px rgba(29, 111, 165, 0.14);
    }
    .s3-input.is-invalid, .s3-select.is-invalid, .s3-textarea.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.14);
    }
    .s3-err {
        font-size: 0.76rem;
        color: #dc2626;
        font-weight: 500;
        margin-top: 4px;
    }

    .s3-phone-group { display: flex; }
    .s3-phone-code {
        width: 146px;
        flex-shrink: 0;
        white-space: nowrap;
        border-radius: 8px 0 0 8px;
        border-right: 0;
        background: #f1f5f9;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .s3-phone-input { border-radius: 0 8px 8px 0; }

    /* ACTIONS */
    .s3-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 10px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }
    .s3-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .s3-btn-back:hover { background: #e2e8f0; color: #0f172a; }
    .s3-btn-next {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border: none;
        padding: 12px 26px;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.25);
        transition: transform 0.15s ease, box-shadow 0.2s ease;
    }
    .s3-btn-next:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(16, 185, 129, 0.34);
    }
    .s3-btn-next:disabled { opacity: 0.85; cursor: wait; }

    /* SIDEBAR */
    .s3-sidebar { position: sticky; top: 86px; }
    .s3-sum-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 6px 0;
        font-size: 0.84rem;
        border-bottom: 1px dashed #e2e8f0;
    }
    .s3-sum-row:last-child { border-bottom: none; }
    .s3-sum-lbl { color: #64748b; font-weight: 600; flex-shrink: 0; }
    .s3-sum-val { color: #0f172a; font-weight: 600; text-align: right; word-break: break-word; }
    .s3-sum-section {
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #1d6fa5;
        margin: 12px 0 6px;
        padding-top: 10px;
        border-top: 1px solid #e2e8f0;
    }
    .s3-sum-total {
        margin-top: 8px;
        padding-top: 10px;
        border-top: 2px solid #cbd5e1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
    }
    .s3-sum-total strong { font-size: 1.2rem; color: #0f172a; }

    .s3-pay-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 14px;
    }
    .s3-pay-tile {
        border-radius: 10px;
        padding: 10px 8px;
        text-align: center;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        position: relative;
    }
    .s3-pay-tile.cash { border-color: #10b981; background: #ecfdf5; }
    .s3-off-tag {
        position: absolute;
        top: -9px;
        left: 50%;
        transform: translateX(-50%);
        background: #059669;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .s3-pay-lbl { display: block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: #475569; margin-top: 4px; }
    .s3-pay-amt { display: block; font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 2px 0; }
    .s3-pay-tile.cash .s3-pay-amt { color: #047857; }
    .s3-pay-sub { display: block; font-size: 0.67rem; color: #64748b; }

    @media (max-width: 991px) {
        .s3-grid { grid-template-columns: 1fr; }
        .s3-sidebar { position: static; }
    }
    @media (max-width: 600px) {
        .s3-step span.lbl { display: none; }
        .s3-step.active span.lbl { display: inline; }
        .s3-card-body { padding: 16px; }
        .s3-next-wrap { width: 100%; text-align: center !important; }
        .s3-btn-next, .s3-btn-back { width: 100%; justify-content: center; }
    }
</style>

<div class="s3-page"
     x-data="step3App({
        isFlightRequired: {{ $isFlightRequired ? 'true' : 'false' }},
        initialTraveler: @js(request('is_traveler', 'yes'))
     })"
     @pageshow.window="submitting = false">

    {{-- STEPPER --}}
    <nav class="s3-stepper" aria-label="Booking progress">
        <div class="s3-step done">
            <span class="s3-step-num"><i class="fas fa-check"></i></span>
            <span class="lbl">Trip Details</span>
        </div>
        <div class="s3-step-line done"></div>
        <div class="s3-step done">
            <span class="s3-step-num"><i class="fas fa-check"></i></span>
            <span class="lbl">Select Vehicle</span>
        </div>
        <div class="s3-step-line done"></div>
        <div class="s3-step active">
            <span class="s3-step-num">3</span>
            <span class="lbl">Passenger Info</span>
        </div>
        <div class="s3-step-line"></div>
        <div class="s3-step">
            <span class="s3-step-num">4</span>
            <span class="lbl">Confirm</span>
        </div>
    </nav>

    <div class="s3-container">
        <form action="{{ route('step4') }}" method="GET" novalidate @submit.prevent="submitForm($el)">
            @php
                $renderHiddenInputs(request()->except($excludedKeys));
            @endphp

            <div class="s3-grid">
                {{-- LEFT: PASSENGER FORM --}}
                <div class="s3-card">
                    <div class="s3-card-head">
                        <h1><i class="fas fa-user-check me-2"></i>Passenger Information</h1>
                        <span style="font-size:0.78rem; opacity:0.9;">Step 3 of 4</span>
                    </div>

                    <div class="s3-card-body">
                        <div class="s3-error-banner" x-show="banner" x-cloak role="alert" aria-live="polite">
                            <i class="fas fa-exclamation-circle mt-1"></i>
                            <span x-text="banner"></span>
                        </div>

                        {{-- Are you also the traveler? --}}
                        <div class="s3-traveler-bar">
                            <span>Are you also the traveler?</span>
                            <div class="s3-radio-group">
                                <label class="s3-radio-pill" :class="{ 'active': isTraveler === 'yes' }">
                                    <input type="radio" name="is_traveler" value="yes" x-model="isTraveler">
                                    Yes
                                </label>
                                <label class="s3-radio-pill" :class="{ 'active': isTraveler === 'no' }">
                                    <input type="radio" name="is_traveler" value="no" x-model="isTraveler">
                                    No, booking for someone else
                                </label>
                            </div>
                        </div>

                        {{-- Optional Booker Info when booking for someone else --}}
                        <div class="s3-booker-box" x-show="isTraveler === 'no'" x-cloak x-transition>
                            <div class="fw-bold small text-uppercase text-muted mb-2">Your Details (Person Booking)</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="s3-label">Your Name</label>
                                    <input type="text" class="s3-input" name="booker_name" value="{{ request('booker_name') }}" placeholder="Full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="s3-label">Your Phone / Email</label>
                                    <input type="text" class="s3-input" name="booker_phone" value="{{ request('booker_phone') }}" placeholder="Optional contact">
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="s3-label" for="passenger_name">Passenger Name <span class="s3-req">*</span></label>
                                <input type="text" id="passenger_name" name="passenger_name" class="s3-input"
                                       :class="{ 'is-invalid': errors.passenger_name }"
                                       value="{{ request('passenger_name') }}"
                                       placeholder="Full name"
                                       @input="clearError('passenger_name')">
                                <div class="s3-err" x-show="errors.passenger_name" x-text="errors.passenger_name" x-cloak></div>
                            </div>

                            <div class="col-md-6">
                                <label class="s3-label" for="passenger_email">Passenger Email <span class="s3-req">*</span></label>
                                <input type="email" id="passenger_email" name="passenger_email" class="s3-input"
                                       :class="{ 'is-invalid': errors.passenger_email }"
                                       value="{{ request('passenger_email') }}"
                                       placeholder="name@example.com"
                                       @input="clearError('passenger_email')">
                                <div class="s3-err" x-show="errors.passenger_email" x-text="errors.passenger_email" x-cloak></div>
                            </div>

                            @if($isAirportTrip)
                                <div class="col-md-6">
                                    <label class="s3-label" for="airline_name">Airline Name @if($isFlightRequired)<span class="s3-req">*</span>@else<span class="text-muted fw-normal">(Optional)</span>@endif</label>
                                    <input type="text" id="airline_name" name="airline_name" class="s3-input"
                                           :class="{ 'is-invalid': errors.airline_name }"
                                           value="{{ request('airline_name') }}"
                                           placeholder="e.g. Delta, JetBlue, American"
                                           @input="clearError('airline_name')">
                                    <div class="s3-err" x-show="errors.airline_name" x-text="errors.airline_name" x-cloak></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="s3-label" for="flight_number">Flight No. @if($isFlightRequired)<span class="s3-req">*</span>@else<span class="text-muted fw-normal">(Optional)</span>@endif</label>
                                    <input type="text" id="flight_number" name="flight_number" class="s3-input"
                                           :class="{ 'is-invalid': errors.flight_number }"
                                           value="{{ request('flight_number') }}"
                                           placeholder="e.g. DL 1420"
                                           @input="clearError('flight_number')">
                                    <div class="s3-err" x-show="errors.flight_number" x-text="errors.flight_number" x-cloak></div>
                                </div>
                            @endif

                            <div class="col-md-6">
                                <label class="s3-label" for="phone_number">Passenger Phone <span class="s3-req">*</span></label>
                                <div class="s3-phone-group">
                                    <select name="phone_country_code" class="s3-select s3-phone-code" aria-label="Country code">
                                        <option value="+1" selected>USA (+1)</option>
                                    </select>
                                    <input type="tel" id="phone_number" name="phone_number" class="s3-input s3-phone-input"
                                           :class="{ 'is-invalid': errors.phone_number }"
                                           value="{{ request('phone_number') }}"
                                           placeholder="(617) 555-0199"
                                           @input="clearError('phone_number')">
                                </div>
                                <div class="s3-err" x-show="errors.phone_number" x-text="errors.phone_number" x-cloak></div>
                            </div>

                            <div class="col-md-6">
                                <label class="s3-label" for="alternate_phone">Alternate Phone Number</label>
                                <input type="tel" id="alternate_phone" name="alternate_phone" class="s3-input"
                                       value="{{ request('alternate_phone') }}"
                                       placeholder="Optional backup number">
                            </div>

                            <div class="col-12">
                                <label class="s3-label" for="mailing_address">Mailing Address</label>
                                <textarea id="mailing_address" class="s3-textarea" name="mailing_address" rows="2" placeholder="Optional street address, city, ZIP">{{ request('mailing_address') }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="s3-label" for="special_needs">Special Needs / Pickup Notes</label>
                                <textarea id="special_needs" class="s3-textarea" name="special_needs" rows="2" placeholder="Optional (wheelchair, extra luggage details, gate notes)">{{ request('special_needs') }}</textarea>
                            </div>
                        </div>

                        <div class="s3-actions">
                            <button type="button" class="s3-btn-back" onclick="history.back()">
                                <i class="fas fa-arrow-left"></i> Back to Vehicles
                            </button>
                            <div class="text-end s3-next-wrap">
                                <button type="submit" class="s3-btn-next" :disabled="submitting">
                                    <template x-if="!submitting">
                                        <span>Continue to Payment <i class="fas fa-arrow-right ms-1"></i></span>
                                    </template>
                                    <template x-if="submitting">
                                        <span><i class="fas fa-circle-notch fa-spin me-1"></i> Loading Payment...</span>
                                    </template>
                                </button>
                                <div class="text-muted mt-1" style="font-size:0.74rem;">
                                    <i class="fas fa-shield-halved text-success me-1"></i>Pay only $1 now &bull; Balance payable after ride
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: BOOKING SUMMARY SIDEBAR --}}
                <aside class="s3-sidebar">
                    <div class="s3-card">
                        <div class="s3-card-head">
                            <h2><i class="fas fa-receipt me-2"></i>Booking Details</h2>
                        </div>
                        <div class="s3-card-body">
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Service</span><span class="s3-sum-val">{{ $serviceLabel }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Date</span><span class="s3-sum-val">{{ $formattedDate }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Time</span><span class="s3-sum-val">{{ $formattedTime }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Pick-Up</span><span class="s3-sum-val">{{ request('pickup') }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Drop-Off</span><span class="s3-sum-val">{{ request('dropoff') }}</span></div>
                            <div class="s3-sum-row">
                                <span class="s3-sum-lbl">Passengers</span>
                                <span class="s3-sum-val">{{ request('reqPassengers') }} <small class="text-muted">({{ request('adults', 0) }}A + {{ request('children') ?: 0 }}C)</small></span>
                            </div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Luggage</span><span class="s3-sum-val">{{ request('luggage', 0) }} Bags</span></div>

                            <div class="s3-sum-section">Vehicle &amp; Price Breakdown</div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Vehicle</span><span class="s3-sum-val">{{ $vehicleDisplay }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Distance</span><span class="s3-sum-val">{{ number_format((float) request('distance_miles', 0), 2) }} Miles</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Base Fare</span><span class="s3-sum-val">${{ number_format((float) ($fare['estimatedFare'] ?? 0), 2) }}</span></div>
                            <div class="s3-sum-row"><span class="s3-sum-lbl">Gratuity (20%)</span><span class="s3-sum-val">${{ number_format((float) ($fare['gratuity'] ?? 0), 2) }}</span></div>

                            @if(($fare['pickup_tax'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Airport Pickup Tax</span><span class="s3-sum-val">${{ number_format((float) $fare['pickup_tax'], 2) }}</span></div>
                            @endif
                            @if(($fare['dropoff_tax'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Airport Drop-Off Tax</span><span class="s3-sum-val">${{ number_format((float) $fare['dropoff_tax'], 2) }}</span></div>
                            @endif
                            @if(($fare['parking_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Airport Parking Fee</span><span class="s3-sum-val">${{ number_format((float) $fare['parking_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['toll_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Toll Fee</span><span class="s3-sum-val">${{ number_format((float) $fare['toll_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['extra_charges'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Area Surcharge</span><span class="s3-sum-val">${{ number_format((float) $fare['extra_charges'], 2) }}</span></div>
                            @endif
                            @if(($fare['surcharge_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Night / Peak Surcharge</span><span class="s3-sum-val">${{ number_format((float) $fare['surcharge_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['stopover_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Stopover Fee</span><span class="s3-sum-val">${{ number_format((float) $fare['stopover_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['pet_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Pet Fee</span><span class="s3-sum-val">${{ number_format((float) $fare['pet_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['child_seat_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Infant Seat Fee</span><span class="s3-sum-val">${{ number_format((float) $fare['child_seat_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['front_seat_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Front Facing Seat</span><span class="s3-sum-val">${{ number_format((float) $fare['front_seat_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['booster_seat_fee'] ?? 0) > 0)
                                <div class="s3-sum-row"><span class="s3-sum-lbl">Booster Seat</span><span class="s3-sum-val">${{ number_format((float) $fare['booster_seat_fee'], 2) }}</span></div>
                            @endif
                            @if(($fare['extra_luggage_fee'] ?? 0) > 0)
                                <div class="s3-sum-row" style="color:#b45309;"><span class="s3-sum-lbl" style="color:#b45309;">Extra Luggage</span><span class="s3-sum-val" style="color:#b45309;">${{ number_format((float) $fare['extra_luggage_fee'], 2) }}</span></div>
                            @endif

                            <div class="s3-sum-total">
                                <span>Total Payable</span>
                                <strong>${{ number_format($totalFare, 2) }}</strong>
                            </div>

                            <div class="s3-pay-split">
                                <div class="s3-pay-tile cash">
                                    <span class="s3-off-tag">10% OFF</span>
                                    <span class="s3-pay-lbl">Pay Cash</span>
                                    <span class="s3-pay-amt">${{ number_format($cashFare, 2) }}</span>
                                    <span class="s3-pay-sub">$1 reserve fee</span>
                                </div>
                                <div class="s3-pay-tile">
                                    <span class="s3-pay-lbl">Pay Card</span>
                                    <span class="s3-pay-amt">${{ number_format($totalFare, 2) }}</span>
                                    <span class="s3-pay-sub">Full price</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>

<script>
    function step3App(config) {
        return {
            isFlightRequired: Boolean(config.isFlightRequired),
            isTraveler: config.initialTraveler === 'no' ? 'no' : 'yes',
            errors: {},
            banner: '',
            submitting: false,

            clearError(field) {
                if (this.errors[field]) {
                    delete this.errors[field];
                    if (Object.keys(this.errors).length === 0) {
                        this.banner = '';
                    }
                }
            },

            submitForm(formEl) {
                this.errors = {};
                this.banner = '';
                const missing = [];
                let firstField = null;
                const fail = (id, msg, label) => {
                    this.errors[id] = msg;
                    missing.push(label);
                    if (!firstField) firstField = id;
                };

                const name = (formEl.passenger_name?.value || '').trim();
                const email = (formEl.passenger_email?.value || '').trim();
                const phone = (formEl.phone_number?.value || '').trim();
                const phoneDigits = phone.replace(/\D/g, '');

                if (!name) fail('passenger_name', 'Please enter the passenger name.', 'Passenger Name');
                if (!email) {
                    fail('passenger_email', 'Please enter an email address.', 'Passenger Email');
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    fail('passenger_email', 'Please enter a valid email address.', 'Valid Email');
                }

                if (this.isFlightRequired) {
                    if (!(formEl.airline_name?.value || '').trim()) {
                        fail('airline_name', 'Please enter your airline name.', 'Airline Name');
                    }
                    if (!(formEl.flight_number?.value || '').trim()) {
                        fail('flight_number', 'Please enter your flight number.', 'Flight No.');
                    }
                }

                if (!phone) {
                    fail('phone_number', 'Please enter a phone number.', 'Passenger Phone');
                } else if (phoneDigits.length < 7) {
                    fail('phone_number', 'Please enter a valid phone number (at least 7 digits).', 'Valid Phone');
                }

                if (missing.length > 0) {
                    this.banner = 'Please complete: ' + missing.join(', ');
                    const target = document.getElementById(firstField);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        target.focus({ preventScroll: true });
                    }
                    return;
                }

                this.submitting = true;
                formEl.submit();
            }
        };
    }
</script>
@endsection
