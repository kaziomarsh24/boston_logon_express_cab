<style>
    /* --- SECTION STYLES --- */
    .cities-section {
        padding: 60px 0;
        background-color: #f8f9fa;
    }

    /* --- CUSTOM TITLE DESIGN --- */
    .custom-title {
        color: #007bff;
        font-weight: 800;
        font-size: 2.2rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 50px;
        text-align: center;
    }

    .custom-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background-color: #007bff;
        border-radius: 2px;
    }

    /* --- CITY SEARCH BOX --- */
    .city-search-wrap {
        max-width: 440px;
        margin: -26px auto 34px;
        position: relative;
    }

    .city-search-wrap .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.9rem;
        pointer-events: none;
    }

    .city-search-input {
        width: 100%;
        padding: 11px 40px 11px 42px;
        border: 1.5px solid #cbd5e1;
        border-radius: 50px;
        font-size: 0.95rem;
        background: #fff;
        color: #1e293b;
        outline: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .city-search-input:focus {
        border-color: #0056b3;
        box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.14);
    }

    .city-search-clear {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: #e2e8f0;
        color: #475569;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .city-search-empty {
        text-align: center;
        padding: 28px 16px;
        color: #475569;
        background: #fff;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
        margin-top: 8px;
    }

    /* --- CITIES GRID --- */
    .cities-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(4, 1fr);
    }

    /* --- CITY CARD DESIGN (FIXED) --- */
    .city-link {
        text-decoration: none !important;
        color: inherit;
        display: block;
        height: 100%; /* গ্রিডের সব কার্ড সমান রাখবে */
    }

    .city-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 15px;
        display: flex;
        align-items: center; /* লম্বালম্বিভাবে সব মাঝখানে থাকবে */
        gap: 12px;
        border-left: 4px solid #007bff;
        transition: all 0.3s ease;
        height: 100%;
        min-height: 70px; /* একটি স্ট্যান্ডার্ড হাইট */
        box-sizing: border-box;
        overflow: hidden; /* টেক্সট যাতে বাইরে না যায় */
    }

    .city-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.15);
    }

    .icon-box {
        width: 35px;
        height: 35px;
        background-color: #e3f2fd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0; /* আইকন চ্যাপ্টা হওয়া রোধ করবে */
    }

    .icon-box i {
        color: #007bff;
        font-size: 0.9rem;
    }

    .city-name {
        font-size: 0.95rem;
        font-weight: 600;
        color: #333;
        margin: 0;
        line-height: 1.3;
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: normal;
        flex: 1; /* নাম যাতে আইকনের পাশের পুরো জায়গা পায় */
        display: -webkit-box;
        -webkit-line-clamp: 2; /* ৩ লাইনের বেশি হলে ডট ডট (...) দেখাবে */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* --- BUTTON STYLES --- */
    .btn-wrapper {
        text-align: center;
        margin-top: 40px;
    }

    .show-more-btn {
        display: inline-block;
        padding: 12px 35px;
        background: #ffffff;
        border: 2px solid #0056b3;
        border-radius: 50px;
        color: #0056b3;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .show-more-btn:hover {
        background: #0056b3;
        color: #ffffff;
    }

    /* --- RESPONSIVE BREAKPOINTS --- */
    @media (max-width: 991px) {
        .cities-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
    }

    @media (max-width: 768px) {
        .cities-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .custom-title {
            font-size: 1.6rem;
            margin-bottom: 35px;
        }

        .city-card {
            padding: 10px 12px;
        }

        .city-name {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .city-card {
            gap: 8px;
        }
        .icon-box {
            width: 30px;
            height: 30px;
        }
    }
</style>
<section class="cities-section" x-data="{
    citySearch: '',
    matchCount: {{ $cities->count() }},
    filterCities() {
        const q = this.citySearch.trim().toLowerCase();
        const links = this.$refs.grid ? this.$refs.grid.querySelectorAll('a.city-link') : [];
        let n = 0;
        links.forEach(el => {
            const ok = !q || (el.dataset.city || '').includes(q);
            el.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        this.matchCount = n;
    }
}">
    <div class="container">
        <h2 class="custom-title">Popular Cities We Serve</h2>
        @if ($cities->count() > 4)
            <div class="city-search-wrap">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>
                <input type="text"
                    inputmode="search"
                    class="city-search-input"
                    x-model="citySearch"
                    @input="filterCities()"
                    placeholder="Search city or route (e.g. Cambridge, Logan)..."
                    aria-label="Search cities we serve">
                <button type="button"
                    class="city-search-clear"
                    x-show="citySearch"
                    x-cloak
                    @click="citySearch = ''; filterCities();"
                    aria-label="Clear city search">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
        @endif
        <div class="cities-grid" x-ref="grid">
            @foreach ($cities as $city)
                <a href="{{ route('dynamic.route', $city->url) }}" class="city-link" data-city="{{ strtolower($city->name) }}">
                    <div class="city-card">
                        <div class="icon-box">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <p class="city-name">{{ $city->name }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="city-search-empty" x-show="matchCount === 0" x-cloak>
            No matching city found for "<strong x-text="citySearch"></strong>".
            <button type="button" class="btn btn-sm btn-link p-0 ms-1" @click="citySearch = ''; filterCities();">Show all</button>
        </div>
        @if ($cities->count() >= 8)
            <div class="btn-wrapper">
                <a href="{{ route('area.we.serve') }}" class="show-more-btn">
                    Show More <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>
