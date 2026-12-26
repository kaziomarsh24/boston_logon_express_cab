@extends('frontend.app')
@section('title', 'Select Vehicle & Fare | Boston Express Cab')

@section('content')
@php
    $assetBase = rtrim(asset(''), '/');
    $fallbackImg = asset('images/home1.jpeg');
    $safeOptions = array_values($vehicleOptions ?? []);
    $initialVehicle = $defaultVehicle ?? ($safeOptions[0] ?? null);
    $reqPax = (int) ($reqPassengers ?? 1);
    $reqLug = (int) ($request['luggage'] ?? 0);
    $reqAdults = (int) ($request['adults'] ?? 0);
    $reqChildren = (int) ($request['children'] ?? 0);
    $reqChildSeats = (int) ($child_seat ?? ($request['infant_seat'] ?? 0) + ($request['booster_seat'] ?? 0) + ($request['front_seat'] ?? 0));
    $serviceLabel = $trip_type === 'fromAirport'
        ? 'From Airport'
        : ($trip_type === 'toAirport' ? 'To Airport' : 'Door-to-Door');
    $displayDate = $formattedDate ?? ($request['date'] ?? '');
    $displayTime = $formattedTime ?? ($request['time'] ?? '');
    if (!empty($request['time']) && !isset($formattedTime)) {
        try {
            $displayTime = \Carbon\Carbon::parse($request['time'])->format('g:i A');
        } catch (\Throwable $e) {
            $displayTime = $request['time'];
        }
    }
    if (!empty($request['date']) && !isset($formattedDate)) {
        try {
            $displayDate = \Carbon\Carbon::parse($request['date'])->format('M d, Y');
        } catch (\Throwable $e) {
            $displayDate = $request['date'];
        }
    }
@endphp

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .s2-page {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f4f7fb;
        color: #0f172a;
        padding: 28px 0 96px;
        min-height: 80vh;
    }

    /* STEPPER */
    .s2-stepper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        max-width: 720px;
        margin: 0 auto 24px;
        padding: 0 12px;
    }
    .s2-step {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #64748b;
        white-space: nowrap;
    }
    .s2-step-num {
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
    .s2-step.done .s2-step-num {
        background: #10b981;
        color: #fff;
    }
    .s2-step.done { color: #059669; }
    .s2-step.active .s2-step-num {
        background: #1d6fa5;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(29, 111, 165, 0.16);
    }
    .s2-step.active { color: #0f172a; font-weight: 700; }
    .s2-step-line {
        flex: 1;
        height: 2px;
        background: #cbd5e1;
        margin: 0 10px;
        min-width: 18px;
    }
    .s2-step-line.done { background: #10b981; }

    /* LAYOUT */
    .s2-container {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 18px;
    }
    .s2-grid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* CARDS */
    .s2-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 18px;
    }
    .s2-card-head {
        background: linear-gradient(135deg, #1d6fa5, #15537d);
        color: #ffffff;
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .s2-card-head h2, .s2-card-head h3 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #fff;
    }
    .s2-card-body { padding: 16px 18px; }

    .s2-sidebar-sticky {
        position: sticky;
        top: 86px;
    }

    /* SELECTED VEHICLE */
    .s2-selected-img-wrap {
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 36px 14px 14px;
        text-align: center;
        margin-bottom: 12px;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease;
    }
    .s2-selected-img-wrap.pulse {
        animation: s2Pulse 0.4s ease;
    }
    @keyframes s2Pulse {
        0% { transform: scale(1); }
        45% { transform: scale(1.025); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25); }
        100% { transform: scale(1); }
    }
    .s2-selected-img-wrap img {
        max-height: 155px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        margin: 0 auto;
    }
    .s2-selected-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #0f172a;
        color: #FFD700;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 999px;
    }
    .s2-selected-title {
        text-align: center;
        font-size: 1.08rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .s2-cap-row {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .s2-cap-pill {
        background: #f1f5f9;
        color: #334155;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .s2-cap-pill i { color: #1d6fa5; }

    .s2-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        border: 1.5px solid #1d6fa5;
        color: #1d6fa5;
        background: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .s2-btn-outline:hover {
        background: #1d6fa5;
        color: #ffffff;
    }
    .s2-btn-change {
        background: #ef4444;
        color: #ffffff !important;
        border: none;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s ease;
    }
    .s2-btn-change:hover { background: #dc2626; }

    /* ITEMIZED PRICING */
    .s2-price-rows {
        border-top: 1px solid #e2e8f0;
        margin-top: 14px;
        padding-top: 10px;
    }
    .s2-price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 0.86rem;
        color: #334155;
        border-bottom: 1px dashed #e2e8f0;
    }
    .s2-price-row:last-child { border-bottom: none; }
    .s2-price-row strong { color: #0f172a; font-weight: 700; }
    .s2-price-row.total {
        margin-top: 6px;
        padding-top: 10px;
        border-top: 2px solid #cbd5e1;
        border-bottom: none;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
    }
    .s2-price-row.total strong { font-size: 1.15rem; color: #0f172a; }

    /* PAY CASH / CARD BOX */
    .s2-pay-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 14px;
    }
    .s2-pay-tile {
        border-radius: 10px;
        padding: 10px 8px;
        text-align: center;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        position: relative;
    }
    .s2-pay-tile.cash {
        border-color: #10b981;
        background: #ecfdf5;
    }
    .s2-off-tag {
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
        letter-spacing: 0.03em;
    }
    .s2-pay-lbl {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        margin-top: 4px;
    }
    .s2-pay-amt {
        display: block;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin: 2px 0;
    }
    .s2-pay-tile.cash .s2-pay-amt { color: #047857; }
    .s2-pay-sub {
        display: block;
        font-size: 0.67rem;
        color: #64748b;
    }

    /* BOOK NOW BUTTON */
    .s2-btn-book {
        width: 100%;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 13px 16px;
        font-size: 1.05rem;
        font-weight: 800;
        margin-top: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.28);
        transition: transform 0.15s ease, box-shadow 0.2s ease;
    }
    .s2-btn-book:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(16, 185, 129, 0.35);
    }
    .s2-btn-book:disabled { opacity: 0.85; cursor: wait; }

    .s2-trust-line {
        text-align: center;
        font-size: 0.74rem;
        color: #475569;
        margin-top: 8px;
        line-height: 1.4;
    }
    .s2-trust-line i { color: #059669; }

    /* MOBILE SCROLL TO MORE CARS */
    .s2-mobile-more-btn {
        display: none;
        width: 100%;
        margin-top: 10px;
        padding: 10px;
        border-radius: 8px;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #92400e;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
    }

    /* ROUTE MAP */
    .s2-map-box {
        width: 100%;
        height: 210px;
        background: #e2e8f0;
    }

    /* BOOKING DETAILS TABLE */
    .s2-detail-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        font-size: 0.83rem;
        border-bottom: 1px dashed #e2e8f0;
    }
    .s2-detail-row:last-child { border-bottom: none; }
    .s2-detail-lbl { color: #64748b; font-weight: 600; flex-shrink: 0; }
    .s2-detail-val { color: #0f172a; font-weight: 600; text-align: right; word-break: break-word; }

    /* RIGHT COLUMN — VEHICLE GRID */
    .s2-right-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    .s2-right-head h1 {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 3px;
    }
    .s2-right-head p {
        font-size: 0.88rem;
        color: #64748b;
        margin: 0;
    }
    .s2-filter-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .s2-filter-pill {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .s2-filter-pill.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #FFD700;
    }

    .s2-cars-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .s2-car-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        position: relative;
    }
    .s2-car-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
        border-color: #1d6fa5;
    }
    .s2-car-card.is-selected {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16), 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .s2-car-img-wrap {
        position: relative;
        background: #f8fafc;
        border-radius: 10px;
        padding: 36px 10px 10px;
        height: 158px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        overflow: hidden;
    }
    .s2-car-img-wrap img {
        max-height: 112px;
        max-width: 100%;
        width: auto;
        object-fit: contain;
        position: relative;
        z-index: 1;
        transition: transform 0.25s ease;
    }
    .s2-car-card:hover .s2-car-img-wrap img { transform: scale(1.04); }
    .s2-price-pill {
        position: absolute;
        top: 8px;
        right: 8px;
        z-index: 5;
        background: #dcfce7;
        color: #166534;
        font-size: 0.88rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 8px;
        border: 1px solid #86efac;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    .s2-active-chip {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 5;
        background: #10b981;
        color: #fff;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
    }
    .s2-small-chip {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 5;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
        font-size: 0.66rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
    }
    .s2-car-card.is-undersized {
        opacity: 0.72;
        background: #f8fafc;
    }
    .s2-car-name {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px;
        line-height: 1.3;
    }
    .s2-car-caps {
        display: flex;
        gap: 10px;
        font-size: 0.76rem;
        color: #475569;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .s2-car-caps i { color: #1d6fa5; }
    .s2-car-breakdown {
        border-top: 1px dashed #e2e8f0;
        padding-top: 8px;
        margin-bottom: 12px;
        font-size: 0.78rem;
    }
    .s2-cb-row {
        display: flex;
        justify-content: space-between;
        padding: 3px 0;
        color: #475569;
        border-bottom: 1px dashed #f1f5f9;
    }
    .s2-cb-row:last-child { border-bottom: none; }
    .s2-cb-row.cash { color: #059669; font-weight: 700; }
    .s2-cb-row.card-row { color: #0f172a; font-weight: 700; }

    .s2-card-actions {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .s2-btn-select {
        width: 100%;
        padding: 9px 12px;
        border-radius: 8px;
        border: none;
        background: #1d6fa5;
        color: #fff;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .s2-btn-select:hover { background: #15537d; }
    .s2-btn-select.selected {
        background: #10b981;
        cursor: default;
    }
    .s2-btn-feat-link {
        background: transparent;
        border: none;
        color: #1d6fa5;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
        padding: 2px;
    }
    .s2-btn-feat-link:hover { text-decoration: underline; }

    /* MODAL */
    .s2-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.78);
        z-index: 10050;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .s2-modal {
        background: #ffffff !important;
        opacity: 1 !important;
        position: relative;
        z-index: 10051;
        border-radius: 16px;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
    }
    .s2-modal-head {
        background: #0f172a;
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .s2-modal-head h4 { margin: 0; font-size: 1rem; font-weight: 700; color: #fff; }
    .s2-modal-close {
        background: transparent;
        border: none;
        color: #cbd5e1;
        font-size: 1.35rem;
        line-height: 1;
        cursor: pointer;
    }
    .s2-modal-body { padding: 18px; }
    .s2-feat-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 999px;
    }

    /* MOBILE STICKY BOTTOM BAR */
    .s2-mobile-bar { display: none; }

    @media (max-width: 1199px) {
        .s2-cars-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 991px) {
        body { padding-bottom: 78px !important; }
        .s2-grid { grid-template-columns: 1fr; }
        .s2-sidebar-sticky { position: static; }
        .s2-mobile-more-btn { display: block; }
        .s2-mobile-bar {
            display: flex;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: #0f172a;
            color: #fff;
            padding: 10px 16px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 -6px 20px rgba(0, 0, 0, 0.2);
        }
        .s2-mobile-bar .m-info { min-width: 0; }
        .s2-mobile-bar .m-name { font-size: 0.76rem; color: #cbd5e1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .s2-mobile-bar .m-price { font-size: 1.08rem; font-weight: 800; color: #FFD700; }
        .s2-mobile-bar .m-btn {
            background: #10b981;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.9rem;
            white-space: nowrap;
        }
    }
    @media (max-width: 600px) {
        .s2-cars-grid { grid-template-columns: 1fr; }
        .s2-step span.lbl { display: none; }
        .s2-step.active span.lbl { display: inline; }
    }
</style>

@if(!$initialVehicle)
    <div class="s2-page">
        <div class="s2-container text-center py-5">
            <h2 class="fw-bold mb-2">No Vehicles Available</h2>
            <p class="text-muted mb-3">Please adjust your trip details or call us at <a href="tel:+16172306362" class="fw-bold">617-230-6362</a>.</p>
            <a href="{{ route('home') }}" class="s2-btn-outline">Back to Reservation</a>
        </div>
    </div>
@else
<div class="s2-page"
     x-data="step2App({
        vehicles: @js($safeOptions),
        initialId: {{ (int) $initialVehicle['vehicle_id'] }},
        reqPassengers: {{ $reqPax }},
        assetBase: @js($assetBase),
        fallbackImg: @js($fallbackImg)
     })"
     @keydown.escape.window="featureModal = null"
     @pageshow.window="submitting = false">

    {{-- STEPPER --}}
    <nav class="s2-stepper" aria-label="Booking progress">
        <div class="s2-step done">
            <span class="s2-step-num"><i class="fas fa-check"></i></span>
            <span class="lbl">Trip Details</span>
        </div>
        <div class="s2-step-line done"></div>
        <div class="s2-step active">
            <span class="s2-step-num">2</span>
            <span class="lbl">Select Vehicle</span>
        </div>
        <div class="s2-step-line"></div>
        <div class="s2-step">
            <span class="s2-step-num">3</span>
            <span class="lbl">Passenger Info</span>
        </div>
        <div class="s2-step-line"></div>
        <div class="s2-step">
            <span class="s2-step-num">4</span>
            <span class="lbl">Confirm</span>
        </div>
    </nav>

    <div class="s2-container">
        <form id="bookingForm" action="{{ route('step3') }}" method="GET" @submit="submitting = true">
            {{-- Pass-through request data (100% compatible with Step 3 & Step 4) --}}
            @foreach($request as $key => $value)
                @if(!is_array($value) && $key !== 'fare')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <input type="hidden" name="distance_miles" value="{{ $distance_miles }}">
            <input type="hidden" name="trip_type" value="{{ $trip_type }}">
            <input type="hidden" name="pickup" value="{{ $pickup }}">
            <input type="hidden" name="dropoff" value="{{ $dropoff }}">
            <input type="hidden" name="vehicles_used" value="1">
            <input type="hidden" name="reqPassengers" value="{{ $reqPax }}">

            {{-- Dynamic Vehicle Fare Inputs (bound reactively via Alpine) --}}
            <input type="hidden" name="vehicle_id" :value="selected.vehicle_id">
            <input type="hidden" name="fare[name]" :value="displayName(selected)">
            <input type="hidden" name="fare[estimatedFare]" :value="selected.estimated_fare">
            <input type="hidden" name="fare[gratuity]" :value="selected.gratuity_fee">
            <input type="hidden" name="fare[surcharge_fee]" :value="selected.surcharge_fee">
            <input type="hidden" name="fare[extra_luggage_fee]" :value="selected.extra_luggage_fee">
            <input type="hidden" name="fare[total]" :value="selected.total_fare">
            <input type="hidden" name="pay_cash" :value="selected.pay_cash">

            {{-- Common Static Fees --}}
            <input type="hidden" name="fare[pickup_tax]" :value="selected.pickup_tax">
            <input type="hidden" name="fare[dropoff_tax]" :value="selected.dropoff_tax">
            <input type="hidden" name="fare[parking_fee]" :value="selected.parking_fee">
            <input type="hidden" name="fare[stopover_fee]" :value="selected.stopover_fee">
            <input type="hidden" name="fare[pet_fee]" :value="selected.pet_fee">
            <input type="hidden" name="fare[child_seat_fee]" :value="selected.child_seat_fee">
            <input type="hidden" name="fare[booster_seat_fee]" :value="selected.booster_seat_fee">
            <input type="hidden" name="fare[front_seat_fee]" :value="selected.front_seat_fee">
            <input type="hidden" name="fare[extra_charges]" :value="selected.extra_charges">
            <input type="hidden" name="fare[toll_fee]" :value="selected.toll_fee">
            @foreach(($extra_charge_details ?? []) as $i => $ec)
                <input type="hidden" name="extra_charge_details[{{ $i }}][name]" value="{{ $ec['name'] ?? '' }}">
                <input type="hidden" name="extra_charge_details[{{ $i }}][amount]" value="{{ $ec['amount'] ?? 0 }}">
            @endforeach

            <div class="s2-grid">
                {{-- LEFT SIDEBAR: Selected Vehicle & Pricing + Map + Trip Details --}}
                <aside class="s2-sidebar-sticky">
                    <div class="s2-card">
                        <div class="s2-card-head">
                            <h2><i class="fas fa-car-side me-2"></i>Vehicle &amp; Pricing</h2>
                            <span style="font-size:0.78rem; opacity:0.9;">{{ number_format((float) $distance_miles, 2) }} mi</span>
                        </div>
                        <div class="s2-card-body">
                            <div class="s2-selected-img-wrap" :class="{ 'pulse': justSwitched }">
                                <span class="s2-selected-badge">Selected</span>
                                <img :src="imgUrl(selected.image)" :alt="selected.name" x-on:error="$event.target.src = fallbackImg">
                            </div>

                            <div class="s2-selected-title" x-text="displayName(selected)"></div>

                            <div class="s2-cap-row">
                                <span class="s2-cap-pill"><i class="fas fa-users"></i> <span x-text="selected.capacity_passenger"></span> Pax</span>
                                <span class="s2-cap-pill"><i class="fas fa-suitcase-rolling"></i> <span x-text="selected.capacity_luggage"></span> Bags</span>
                                @if($reqChildSeats > 0)
                                    <span class="s2-cap-pill"><i class="fas fa-baby-carriage"></i> {{ $reqChildSeats }} Seat(s)</span>
                                @endif
                            </div>

                            <div class="text-center">
                                <button type="button" class="s2-btn-outline" @click="featureModal = selected">
                                    <i class="fas fa-circle-info"></i> View Car Features
                                </button>
                                <button type="button" class="s2-mobile-more-btn" @click="document.getElementById('moreCarsSection').scrollIntoView({ behavior: 'smooth' })">
                                    <i class="fas fa-cars me-1"></i> See More Car Options ({{ count($safeOptions) }})
                                </button>
                            </div>

                            {{-- Itemized Price Breakdown (including Parking & Extra Luggage above Total) --}}
                            <div class="s2-price-rows">
                                <div class="s2-price-row">
                                    <span>Distance Covered</span>
                                    <strong>{{ number_format((float) $distance_miles, 2) }} Miles</strong>
                                </div>
                                <div class="s2-price-row">
                                    <span>Estimated Fare</span>
                                    <strong x-text="money(selected.estimated_fare)"></strong>
                                </div>
                                <div class="s2-price-row">
                                    <span>Gratuity (20%)</span>
                                    <strong x-text="money(selected.gratuity_fee)"></strong>
                                </div>

                                <template x-if="Number(selected.pickup_tax) > 0">
                                    <div class="s2-price-row"><span>Airport Pickup Tax</span><strong x-text="money(selected.pickup_tax)"></strong></div>
                                </template>
                                <template x-if="Number(selected.dropoff_tax) > 0">
                                    <div class="s2-price-row"><span>Airport Drop-Off Tax</span><strong x-text="money(selected.dropoff_tax)"></strong></div>
                                </template>
                                <template x-if="Number(selected.parking_fee) > 0">
                                    <div class="s2-price-row"><span>Airport Parking Fee</span><strong x-text="money(selected.parking_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.toll_fee) > 0">
                                    <div class="s2-price-row"><span>Toll Fee</span><strong x-text="money(selected.toll_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.extra_charges) > 0">
                                    <div class="s2-price-row"><span>Area Surcharge</span><strong x-text="money(selected.extra_charges)"></strong></div>
                                </template>
                                <template x-if="Number(selected.stopover_fee) > 0">
                                    <div class="s2-price-row"><span>Stopover Fee</span><strong x-text="money(selected.stopover_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.pet_fee) > 0">
                                    <div class="s2-price-row"><span>Pet Fee</span><strong x-text="money(selected.pet_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.child_seat_fee) > 0">
                                    <div class="s2-price-row"><span>Infant Seat Fee</span><strong x-text="money(selected.child_seat_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.front_seat_fee) > 0">
                                    <div class="s2-price-row"><span>Front Facing Seat Fee</span><strong x-text="money(selected.front_seat_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.booster_seat_fee) > 0">
                                    <div class="s2-price-row"><span>Booster Seat Fee</span><strong x-text="money(selected.booster_seat_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.surcharge_fee) > 0">
                                    <div class="s2-price-row"><span>Night / Peak Surcharge</span><strong x-text="money(selected.surcharge_fee)"></strong></div>
                                </template>
                                <template x-if="Number(selected.extra_luggage_fee) > 0">
                                    <div class="s2-price-row" style="color:#b45309;">
                                        <span>Extra Luggage (<span x-text="selected.extra_luggage_count"></span>)</span>
                                        <strong style="color:#b45309;" x-text="money(selected.extra_luggage_fee)"></strong>
                                    </div>
                                </template>

                                <div class="s2-price-row total">
                                    <span>Total Payable</span>
                                    <strong x-text="money(selected.total_fare)"></strong>
                                </div>
                            </div>

                            {{-- Cash vs Card Comparison --}}
                            <div class="s2-pay-split">
                                <div class="s2-pay-tile cash">
                                    <span class="s2-off-tag">10% OFF</span>
                                    <span class="s2-pay-lbl">Pay by Cash</span>
                                    <span class="s2-pay-amt" x-text="money(selected.pay_cash)"></span>
                                    <span class="s2-pay-sub">$1 reserve fee now</span>
                                </div>
                                <div class="s2-pay-tile">
                                    <span class="s2-pay-lbl">Pay by Card</span>
                                    <span class="s2-pay-amt" x-text="money(selected.total_fare)"></span>
                                    <span class="s2-pay-sub">Standard online rate</span>
                                </div>
                            </div>

                            <button type="submit" class="s2-btn-book" :disabled="submitting">
                                <template x-if="!submitting">
                                    <span>Book Now <i class="fas fa-arrow-right ms-1"></i></span>
                                </template>
                                <template x-if="submitting">
                                    <span><i class="fas fa-circle-notch fa-spin me-1"></i> Continuing...</span>
                                </template>
                            </button>

                            <p class="s2-trust-line">
                                <i class="fas fa-shield-halved me-1"></i>
                                Pay only <strong>$1.00</strong> now to confirm &bull; Balance payable after ride
                            </p>
                        </div>
                    </div>

                    {{-- Probable Route Map --}}
                    <div class="s2-card" id="routeMapCard">
                        <div class="s2-card-head">
                            <h3><i class="fas fa-route me-2"></i>Probable Route Map</h3>
                            <a href="https://www.google.com/maps/dir/?api=1&origin={{ urlencode($pickup) }}&destination={{ urlencode($dropoff) }}&travelmode=driving"
                               target="_blank"
                               rel="noopener noreferrer"
                               style="color:#FFD700; font-size:0.74rem; font-weight:700; text-decoration:none;">
                                <i class="fas fa-up-right-from-square me-1"></i>Full Map
                            </a>
                        </div>
                        <div id="step2RouteMap" class="s2-map-box"></div>
                    </div>

                    {{-- Booking Details Summary --}}
                    <div class="s2-card">
                        <div class="s2-card-head">
                            <h3><i class="fas fa-receipt me-2"></i>Booking Details</h3>
                            <a href="{{ route('home') }}"
                               @click.prevent="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ route('home') }}')"
                               class="s2-btn-change">
                                <i class="fas fa-pen me-1"></i>Change
                            </a>
                        </div>
                        <div class="s2-card-body">
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Service</span><span class="s2-detail-val">{{ $serviceLabel }}</span></div>
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Date</span><span class="s2-detail-val">{{ $displayDate }}</span></div>
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Time</span><span class="s2-detail-val">{{ $displayTime }}</span></div>
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Pick-Up</span><span class="s2-detail-val">{{ $pickup }}</span></div>
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Drop-Off</span><span class="s2-detail-val">{{ $dropoff }}</span></div>
                            <div class="s2-detail-row">
                                <span class="s2-detail-lbl">Passengers</span>
                                <span class="s2-detail-val">{{ $reqPax }} <small class="text-muted">({{ $reqAdults }}A + {{ $reqChildren }}C)</small></span>
                            </div>
                            <div class="s2-detail-row"><span class="s2-detail-lbl">Luggage</span><span class="s2-detail-val">{{ $reqLug }} Bags</span></div>
                            @if(($request['stopover'] ?? 0) > 0)
                                <div class="s2-detail-row"><span class="s2-detail-lbl">Stopover</span><span class="s2-detail-val">{{ $request['stopover'] }}</span></div>
                            @endif
                            @if(($request['pets'] ?? 0) > 0)
                                <div class="s2-detail-row"><span class="s2-detail-lbl">Pets</span><span class="s2-detail-val">{{ $request['pets'] }}</span></div>
                            @endif
                            @if(($request['infant_seat'] ?? 0) > 0)
                                <div class="s2-detail-row"><span class="s2-detail-lbl">Infant Seat</span><span class="s2-detail-val">{{ $request['infant_seat'] }}</span></div>
                            @endif
                            @if(($request['front_seat'] ?? 0) > 0)
                                <div class="s2-detail-row"><span class="s2-detail-lbl">Front Facing</span><span class="s2-detail-val">{{ $request['front_seat'] }}</span></div>
                            @endif
                            @if(($request['booster_seat'] ?? 0) > 0)
                                <div class="s2-detail-row"><span class="s2-detail-lbl">Booster Seat</span><span class="s2-detail-val">{{ $request['booster_seat'] }}</span></div>
                            @endif
                        </div>
                    </div>
                </aside>

                {{-- RIGHT COLUMN: More Car Options 3-Column Grid --}}
                <section id="moreCarsSection">
                    <div class="s2-right-head">
                        <div>
                            <h1>Choose Your Vehicle</h1>
                            <p>Compare instant prices side-by-side and switch vehicles with zero page reload.</p>
                        </div>
                        <div class="s2-filter-pills">
                            <button type="button" class="s2-filter-pill" :class="{ 'active': filter === 'fit' }" @click="filter = 'fit'">
                                Fits My Group (<span x-text="fittingCount"></span>)
                            </button>
                            <button type="button" class="s2-filter-pill" :class="{ 'active': filter === 'all' }" @click="filter = 'all'">
                                Show All (<span x-text="vehicles.length"></span>)
                            </button>
                        </div>
                    </div>

                    <div class="s2-cars-grid">
                        <template x-for="car in filteredVehicles" :key="car.vehicle_id">
                            <article class="s2-car-card" :class="{ 'is-selected': car.vehicle_id === selected.vehicle_id, 'is-undersized': Number(car.capacity_passenger) < reqPassengers }">
                                <div class="s2-car-img-wrap">
                                    <span class="s2-active-chip" x-show="car.vehicle_id === selected.vehicle_id" x-cloak>
                                        <i class="fas fa-check me-1"></i>Selected
                                    </span>
                                    <span class="s2-small-chip" x-show="car.vehicle_id !== selected.vehicle_id && Number(car.capacity_passenger) < reqPassengers" x-cloak>
                                        Max <span x-text="car.capacity_passenger"></span> Pax
                                    </span>
                                    <span class="s2-price-pill" x-text="money(car.total_fare)"></span>
                                    <img :src="imgUrl(car.image)" :alt="displayName(car)" loading="lazy" x-on:error="$event.target.src = fallbackImg">
                                </div>

                                <h3 class="s2-car-name" x-text="displayName(car)"></h3>

                                <div class="s2-car-caps">
                                    <span><i class="fas fa-users"></i> <span x-text="car.capacity_passenger"></span> Pax</span>
                                    <span><i class="fas fa-suitcase"></i> <span x-text="car.capacity_luggage"></span> Bags</span>
                                </div>

                                <div class="s2-car-breakdown">
                                    <div class="s2-cb-row"><span>Estimated Fare</span><span x-text="money(car.estimated_fare)"></span></div>
                                    <div class="s2-cb-row"><span>Gratuity (20%)</span><span x-text="money(car.gratuity_fee)"></span></div>
                                    <template x-if="airportTaxTotal(car) > 0">
                                        <div class="s2-cb-row"><span>Airport Tax &amp; Parking</span><span x-text="money(airportTaxTotal(car))"></span></div>
                                    </template>
                                    <template x-if="extrasSum(car) > 0">
                                        <div class="s2-cb-row"><span>Extras &amp; Seats</span><span x-text="money(extrasSum(car))"></span></div>
                                    </template>
                                    <template x-if="Number(car.extra_luggage_fee) > 0">
                                        <div class="s2-cb-row" style="color:#b45309;"><span>Extra Luggage</span><span x-text="money(car.extra_luggage_fee)"></span></div>
                                    </template>
                                    <div class="s2-cb-row cash"><span>By Cash (10% OFF)</span><span x-text="money(car.pay_cash)"></span></div>
                                    <div class="s2-cb-row card-row"><span>By Card</span><span x-text="money(car.total_fare)"></span></div>
                                </div>

                                <div class="s2-card-actions">
                                    <button type="button"
                                            class="s2-btn-select"
                                            :class="{ 'selected': car.vehicle_id === selected.vehicle_id }"
                                            :disabled="Number(car.capacity_passenger) < reqPassengers"
                                            :style="Number(car.capacity_passenger) < reqPassengers ? 'background:#94a3b8; cursor:not-allowed;' : ''"
                                            @click="if (Number(car.capacity_passenger) >= reqPassengers) selectVehicle(car)">
                                        <template x-if="car.vehicle_id === selected.vehicle_id">
                                            <span><i class="fas fa-check-circle"></i> Selected Vehicle</span>
                                        </template>
                                        <template x-if="car.vehicle_id !== selected.vehicle_id && Number(car.capacity_passenger) < reqPassengers">
                                            <span>Too Small for <span x-text="reqPassengers"></span> Pax</span>
                                        </template>
                                        <template x-if="car.vehicle_id !== selected.vehicle_id && Number(car.capacity_passenger) >= reqPassengers">
                                            <span>Ride With This Car</span>
                                        </template>
                                    </button>
                                    <button type="button" class="s2-btn-feat-link" @click="featureModal = car">
                                        <i class="fas fa-circle-info me-1"></i>View Features
                                    </button>
                                </div>
                            </article>
                        </template>
                    </div>
                </section>
            </div>
        </form>
    </div>

    {{-- MOBILE STICKY BOTTOM BAR --}}
    <div class="s2-mobile-bar">
        <div class="m-info">
            <div class="m-name" x-text="displayName(selected)"></div>
            <div class="m-price"><span x-text="money(selected.total_fare)"></span> <small style="font-size:0.7rem;color:#cbd5e1;font-weight:500;">(Cash: <span x-text="money(selected.pay_cash)"></span>)</small></div>
        </div>
        <button type="button" class="m-btn" @click="document.getElementById('bookingForm').requestSubmit()">
            Book Now <i class="fas fa-arrow-right ms-1"></i>
        </button>
    </div>

    {{-- VIEW CAR FEATURES MODAL (Alpine) --}}
    <div class="s2-modal-backdrop"
         x-show="featureModal !== null"
         x-cloak
         @click.self="featureModal = null">
        <div class="s2-modal" role="dialog" aria-modal="true" x-show="featureModal !== null">
            <div class="s2-modal-head">
                <h4 x-text="featureModal ? displayName(featureModal) : ''"></h4>
                <button type="button" class="s2-modal-close" @click="featureModal = null" aria-label="Close">&times;</button>
            </div>
            <div class="s2-modal-body">
                <div class="s2-selected-img-wrap mb-3">
                    <img :src="featureModal ? imgUrl(featureModal.image) : fallbackImg"
                         :alt="featureModal ? displayName(featureModal) : ''"
                         x-on:error="$event.target.src = fallbackImg">
                </div>
                <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
                    <span class="s2-cap-pill"><i class="fas fa-users"></i> Max <span x-text="featureModal ? featureModal.capacity_passenger : 0"></span> Passengers</span>
                    <span class="s2-cap-pill"><i class="fas fa-suitcase-rolling"></i> <span x-text="featureModal ? featureModal.capacity_luggage : 0"></span> Bags Capacity</span>
                </div>
                <div class="s2-price-rows mt-0 mb-3" style="border-top: 1px solid #e2e8f0; background:#f8fafc; border-radius:10px; padding:10px 14px;">
                    <div class="s2-price-row"><span>Estimated Fare</span><strong x-text="featureModal ? money(featureModal.estimated_fare) : ''"></strong></div>
                    <div class="s2-price-row"><span>Gratuity (20%)</span><strong x-text="featureModal ? money(featureModal.gratuity_fee) : ''"></strong></div>
                    <div class="s2-price-row" x-show="featureModal && airportTaxTotal(featureModal) > 0"><span>Airport Tax &amp; Parking</span><strong x-text="featureModal ? money(airportTaxTotal(featureModal)) : ''"></strong></div>
                    <div class="s2-price-row" x-show="featureModal && extrasSum(featureModal) > 0"><span>Extras &amp; Seats</span><strong x-text="featureModal ? money(extrasSum(featureModal)) : ''"></strong></div>
                    <div class="s2-price-row" style="color:#b45309;" x-show="featureModal && Number(featureModal.extra_luggage_fee) > 0"><span>Extra Luggage</span><strong style="color:#b45309;" x-text="featureModal ? money(featureModal.extra_luggage_fee) : ''"></strong></div>
                    <div class="s2-price-row" style="color:#059669;"><span>By Cash (10% OFF)</span><strong style="color:#059669;" x-text="featureModal ? money(featureModal.pay_cash) : ''"></strong></div>
                    <div class="s2-price-row total" style="padding-top:8px; margin-top:4px;"><span>By Card</span><strong x-text="featureModal ? money(featureModal.total_fare) : ''"></strong></div>
                </div>
                <div class="mb-3" x-show="featureModal && featureModal.features && featureModal.features.length">
                    <div class="fw-bold small text-uppercase text-muted mb-2">Vehicle Features</div>
                    <div class="d-flex flex-wrap gap-2">
                        <template x-for="feat in (featureModal ? featureModal.features : [])" :key="feat">
                            <span class="s2-feat-chip"><i class="fas fa-check"></i> <span x-text="feat"></span></span>
                        </template>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="s2-btn-book mt-0"
                            :disabled="featureModal && Number(featureModal.capacity_passenger) < reqPassengers"
                            :style="featureModal && Number(featureModal.capacity_passenger) < reqPassengers ? 'background:#94a3b8; cursor:not-allowed; box-shadow:none;' : ''"
                            @click="if (featureModal && Number(featureModal.capacity_passenger) >= reqPassengers) { selectVehicle(featureModal); featureModal = null; }">
                        <span x-text="featureModal ? (Number(featureModal.capacity_passenger) < reqPassengers ? 'Too Small for ' + reqPassengers + ' Passengers' : 'Select This Car (' + money(featureModal.total_fare) + ')') : ''"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function step2App(config) {
        return {
            vehicles: config.vehicles || [],
            reqPassengers: Number(config.reqPassengers || 1),
            assetBase: (config.assetBase || '').replace(/\/$/, ''),
            fallbackImg: config.fallbackImg,
            selected: (config.vehicles || []).find(v => Number(v.vehicle_id) === Number(config.initialId)) || (config.vehicles || [])[0] || {},
            filter: 'fit',
            featureModal: null,
            justSwitched: false,
            submitting: false,

            get fittingVehicles() {
                const fits = this.vehicles.filter(v => Number(v.capacity_passenger) >= this.reqPassengers);
                return fits.length ? fits : this.vehicles;
            },
            get fittingCount() {
                return this.fittingVehicles.length;
            },
            get filteredVehicles() {
                return this.filter === 'fit' ? this.fittingVehicles : this.vehicles;
            },
            imgUrl(path) {
                if (!path) return this.fallbackImg;
                if (/^https?:\/\//i.test(path)) return path;
                const clean = String(path).replace(/^\/+/, '');
                if (clean.startsWith('vehicles/')) {
                    return this.assetBase + '/storage/' + clean;
                }
                return this.assetBase + '/' + clean;
            },
            displayName(car) {
                if (!car || !car.name) return '';
                const raw = String(car.name).trim();
                const titled = raw.replace(/\b\w/g, c => c.toUpperCase());
                if (/\bpassenger\b/i.test(raw) || /^\d+\s/.test(raw)) {
                    return titled;
                }
                return `${car.capacity_passenger} Passenger ${titled}`;
            },
            money(val) {
                return '$' + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            airportTaxTotal(car) {
                return Number(car.pickup_tax || 0) + Number(car.dropoff_tax || 0) + Number(car.parking_fee || 0) + Number(car.toll_fee || 0);
            },
            extrasSum(car) {
                return Number(car.stopover_fee || 0) + Number(car.pet_fee || 0) + Number(car.child_seat_fee || 0) + Number(car.front_seat_fee || 0) + Number(car.booster_seat_fee || 0) + Number(car.surcharge_fee || 0) + Number(car.extra_charges || 0);
            },
            selectVehicle(car) {
                if (Number(car.vehicle_id) === Number(this.selected.vehicle_id)) return;
                this.selected = car;
                this.justSwitched = false;
                this.$nextTick(() => {
                    this.justSwitched = true;
                    setTimeout(() => { this.justSwitched = false; }, 450);
                });
                if (window.innerWidth < 992) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        };
    }

    // Probable Route Map using Google Maps JS Directions (graceful hide on error)
    window.initStep2Map = function() {
        const card = document.getElementById('routeMapCard');
        const mapEl = document.getElementById('step2RouteMap');
        if (!mapEl || typeof google === 'undefined' || !google.maps) {
            if (card) card.style.display = 'none';
            return;
        }
        try {
            const map = new google.maps.Map(mapEl, {
                zoom: 11,
                center: { lat: 42.3601, lng: -71.0589 },
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true
            });
            const directionsService = new google.maps.DirectionsService();
            const directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                polylineOptions: { strokeColor: '#1d6fa5', strokeWeight: 5 }
            });
            directionsService.route({
                origin: @js($pickup),
                destination: @js($dropoff),
                travelMode: google.maps.TravelMode.DRIVING
            }, function(result, status) {
                if (status === 'OK') {
                    directionsRenderer.setDirections(result);
                } else if (card) {
                    card.style.display = 'none';
                }
            });
        } catch (err) {
            if (card) card.style.display = 'none';
        }
    };
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initStep2Map" async defer></script>
@endif
@endsection
