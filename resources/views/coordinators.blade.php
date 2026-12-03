<style>
/* ── page layout ── */
/* ── Coordinators page ── */
.coordinators-page { padding: 0 0 2rem; }

/* Header */
.page-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 1.25rem 1.5rem;
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
}
.page-header a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #888;
    text-decoration: none;
    padding: 6px 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    transition: background .15s;
    white-space: nowrap;
}
.page-header a:hover { background: #f5f5f5; color: #444; }
.page-header h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 500;
    color: #222;
    flex: 1;
}

/* Search bar */
.search-bar-wrap {
    padding: 1rem 1.5rem 0;
    max-width: 640px;
}
.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 0 14px;
    transition: border-color .2s, box-shadow .2s;
    margin-left:119px;
}
.search-box:focus-within {
    border-color: #aaa;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
}
.search-icon {
    font-size: 16px;
    color: #bbb;
    display: flex;
    align-items: center;
    flex-shrink: 0;
}
.search-box input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: 14px;
    color: #333;
    padding: 11px 0;
}
.search-box input::placeholder { color: #bbb; }
.clear-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: #bbb;
    font-size: 13px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s, color .15s;
    flex-shrink: 0;
}
.clear-btn:hover { background: #f0f0f0; color: #555; }
.search-meta {
    font-size: 12px;
    color: #aaa;
    padding: 5px 2px 0;
    min-height: 20px;
}
.search-spinner {
    display: none;
    font-size: 12px;
    color: #4a2cc7;
    padding: 5px 2px 0;
}

/* ── Responsive ── */
@media (max-width: 600px) {
    .page-header { padding: 1rem; gap: 10px; }
    .page-header h3 { font-size: 16px; }
    .search-bar-wrap { padding: 0.75rem 1rem 0; }
}
/* ── 4 cards per row ── */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(4, 226px);
    gap: 32px 49px;
    justify-content: center;
}

/* ── each card slot ── */
.card-slot {
    width: 226px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* ── scale wrapper ── */
.card-scale-wrap {
    width: 226px;
    overflow: hidden;
    flex-shrink: 0;
}

/* ── card border wrapper ── */
.card-border {
    width: 226px;
    border: 2px solid #4a2cc7;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(74, 44, 199, 0.15);
}
.search-title {
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
}
/* ── ID card — full size, scaled down visually ── */
.id-card {
    width: 452px;
    background: #ffffff;
    border-radius: 0;
    text-align: left;
    padding: 0;
    margin: 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    overflow: hidden;
    font-family: 'Segoe UI', Arial, sans-serif;
    /* zoom (unlike transform) shrinks the layout box too, so the wrappers
       grow with the card's content instead of clipping it */
    zoom: 0.5;
    pointer-events: none;
}

.top-design    { height: 28px; width: 100%; display: block; }
.bottom-design { height: 28px; width: 100%; display: block; margin-top: 10px; }
.logo-title-img { height: 80px; width: auto; }

.logo-row {
    display: flex; align-items: center;
    padding: 14px 16px 12px 16px; gap: 12px;
}
.logo-img { height: 91px; width: auto; flex-shrink: 0; }
.logo-text-wrap { display: flex; flex-direction: column; justify-content: center; }
.logo-subtitle {
    font-size: 13px; color: #555; font-weight: 400;
    letter-spacing: 0.5px; margin-top: -19px; margin-bottom: -2px; margin-left: 25px;
}

.profile-wrap { text-align: center; margin: 14px 0 8px; }
.profile {
    width: 130px; height: 130px; border-radius: 50%;
    object-fit: cover; border: 5px solid #3a2fbf; display: inline-block;
}

.name {
    font-size: 18px; font-weight: 800; color: #111;
    text-align: center; margin: 8px 16px 4px; letter-spacing: 0.5px;
}

.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 4px 18px; font-size: 13px; font-weight: 700;
    color: #111; line-height: 1.5; gap: 8px;
}
.info-row .left  { white-space: nowrap; flex: 0 0 auto; }
.info-row .right { white-space: nowrap; flex: 0 0 auto; margin-left: auto; text-align: right; }
.info-row .mobile-val { color: #3a2fbf; font-weight: 800; }

/* District/Mandal row: wrap a long mandal name onto its own line */
.info-row.wrap-row { flex-wrap: wrap; row-gap: 2px; }
.info-row.wrap-row .left,
.info-row.wrap-row .right { white-space: normal; overflow-wrap: break-word; max-width: 100%; }
.info-row.wrap-row .right { margin-left: 0; text-align: left; }

.coordinator-label {
    font-size: 26px; font-weight: 900; color: #3a2fbf;
    text-align: center; padding: 2px 18px 4px;
    letter-spacing: 0.5px; text-transform: uppercase; line-height: 1.15;
}

/* Special Guest / Sevasamithi badges */
.special-guest-label { text-align: center; margin: 2px 18px 6px; }
.special-guest-badge,
.sevasamithi-badge {
    display: inline-block; color: #ffffff;
    font-size: 12px; font-weight: 800; letter-spacing: 0.5px;
    padding: 3px 14px; border-radius: 12px; text-transform: uppercase;
}
.special-guest-badge { background: #c0392b; }
.sevasamithi-badge   { background: #1a7a3c; }

.line { height: 2px; margin: 10px 18px 8px; border-radius: 2px; }

.bottom-section {
    display: flex; align-items: flex-end;
    justify-content: space-between; padding: 8px 16px 10px;
}
.kalady-logo-wrap { display: flex; flex-direction: column; align-items: center; align-self: flex-end; }
.kalady-logo { width: 80px; height: auto; }
.qr-wrap { display: flex; flex-direction: column; align-items: center; align-self: flex-end; }
.qr { width: 125px; height: 125px; display: block; margin: 0 auto; }
.helpline {
    font-size: 13px; font-weight: 900; color: #3a2fbf;
    text-align: center; margin-top: 6px; letter-spacing: 0.3px;
}

/* ── color themes (all devotee types) ── */
.peacock-color                { background: linear-gradient(135deg, #0a5c5c 0%, #0f7c7c 35%, #1a8fa3 65%, #3b1f6b 100%) !important; }
.profile.peacock-color        { border-color: #0f7c7c !important; }
.line.peacock-color           { background: linear-gradient(90deg, #0a5c5c, #1a8fa3, #3b1f6b) !important; }
.peacock-color-text           { color: #0f7c7c !important; }

.coordinator-color            { background: #4a2cc7 !important; }
.profile.coordinator-color    { border-color: #4a2cc7 !important; }
.line.coordinator-color       { background: #f4a7b9 !important; }
.coordinator-color-text       { color: #4a2cc7 !important; }

.ground-color                 { background: #1a1a1a !important; }
.profile.ground-color         { border-color: #1a1a1a !important; }
.line.ground-color            { background: #aaaaaa !important; }
.ground-color-text            { color: #1a1a1a !important; }

.gallery-color                { background: #edd14b !important; }
.profile.gallery-color        { border-color: #edd14b !important; }
.line.gallery-color           { background: #edd14b !important; }
.gallery-color-text           { color: #edd14b !important; }

.soundarya-color              { background: #8e44ad !important; }
.profile.soundarya-color      { border-color: #8e44ad !important; }
.line.soundarya-color         { background: #8e44ad !important; }
.soundarya-color-text         { color: #8e44ad !important; }

.sevadal-color                { background: #27ae60 !important; }
.profile.sevadal-color        { border-color: #27ae60 !important; }
.line.sevadal-color           { background: #27ae60 !important; }
.sevadal-color-text           { color: #27ae60 !important; }

.devotee-color                { background: #e74c3c !important; }
.profile.devotee-color        { border-color: #e74c3c !important; }
.line.devotee-color           { background: #e74c3c !important; }
.devotee-color-text           { color: #e74c3c !important; }

.default-color                { background: #1c6ea4 !important; }
.profile.default-color        { border-color: #1c6ea4 !important; }
.line.default-color           { background: #1c6ea4 !important; }
.default-color-text           { color: #1c6ea4 !important; }

/* ── download button — sits right below card-scale-wrap ── */
.download-btn {
    display: block;
    width: 226px;
    margin: 6px 0 0 0;
    padding: 7px 0;
    background: #4a2cc7;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    flex-shrink: 0;
}
.download-btn:hover { background: #3a1fa8; }

/* ── empty state ── */
.empty-state {
    text-align: center; padding: 60px 20px;
    color: #888; font-size: 16px;
}

/* ── search bar ── */
.search-bar-wrap { margin-bottom: 24px; }
.search-box {
    display: flex;
    align-items: center;
    background: #fff;
    border: 2px solid #4a2cc7;
    border-radius: 8px;
    padding: 0 14px;
    max-width: 500px;
    height: 46px;
    gap: 10px;
}
.search-box:focus-within { box-shadow: 0 0 0 3px rgba(74,44,199,0.15); }
.search-icon { font-size: 18px; color: #4a2cc7; flex-shrink: 0; }
.search-box input {
    flex: 1; border: none; outline: none; font-size: 14px;
    font-family: 'Segoe UI', Arial, sans-serif; color: #111; background: transparent;
}
.search-box input::placeholder { color: #aaa; }
.clear-btn { background: none; border: none; font-size: 16px; color: #999; cursor: pointer; padding: 0; line-height: 1; flex-shrink: 0; }
.clear-btn:hover { color: #4a2cc7; }
.search-meta { margin-top: 8px; font-size: 13px; color: #888; min-height: 18px; }
</style>
<div class="coordinators-page">

    {{-- Header --}}
    <div class="page-header" style="display:flex; flex-direction:column; align-items:center; padding: 16px 20px 10px; background:#1a1a2e; position:relative;">

        <a href="{{ route('welcome') }}"
           style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#f6a623; text-decoration:none; font-size:14px; font-weight:600; display:flex; align-items:center; gap:4px;">
            &#8592; Back
        </a>

        <div style="display:flex; align-items:center; gap:14px;">
            <img src="{{ asset('assets/img/ADWAITHA MURTHY.jpg') }}"
                 alt="Adwaitha Murthy"
                 style="width:52px; height:52px; object-fit:cover; border-radius:50%; border:2px solid #f6a623;">
            <div style="text-align:left;">
                <img src="{{ asset('assets/img/ADWITHA _SANGAMAM _NAME.png') }}"
                     alt="Adwaitha Sangamam"
                     style="height:28px; display:block; margin-bottom:2px;">
                <div style="font-size:11px; color:#c8a96e; letter-spacing:1px; font-style:italic;">
                    Many Voices · One Truth
                </div>
            </div>
        </div>

        <div style="margin-top:10px; text-align:center;">
         
            <div style="width:50px; height:3px; background:#f6a623; border-radius:2px; margin:6px auto 0;"></div>
        </div>

    </div>

    {{-- Search Bar --}}
   <div class="search-bar-wrap">

    <h4 class="search-title">Find Your Mandal Coordinator</h4>

    <div class="search-box">
        <span class="search-icon">&#128269;</span>
        <input type="text" id="coordinatorSearch" placeholder="Search by Name, Mobile, or Mandal...">
        <button class="clear-btn" id="clearBtn" onclick="clearSearch()" style="display:none;">&#10005;</button>
    </div>

        <div class="search-spinner" id="searchSpinner">Searching...</div>
        <div class="search-meta" id="searchMeta"></div>
    </div>

    {{-- Results container — replaced by AJAX on search --}}
    <div id="resultsContainer">
        @include('coordinators._cards', ['coordinators' => $coordinators])
    </div>

    <div class="d-flex justify-content-center mt-4" id="paginationWrap">
        {{ $coordinators->links() }}
    </div>

</div>

{{-- Scripts --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadCard(id, uniqueNumber) {
    const card = document.getElementById('idCard-' + id);
    html2canvas(card, { scale: 3, useCORS: true }).then(canvas => {
        const link = document.createElement('a');
        link.download = uniqueNumber + '-id-card.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}

const searchInput     = document.getElementById('coordinatorSearch');
const clearBtn         = document.getElementById('clearBtn');
const searchMeta       = document.getElementById('searchMeta');
const searchSpinner    = document.getElementById('searchSpinner');
const resultsContainer = document.getElementById('resultsContainer');
const paginationWrap   = document.getElementById('paginationWrap');
const headerCount      = document.getElementById('headerCount');

let debounceTimer = null;

searchInput.addEventListener('input', function () {
    const query = this.value.trim();
    clearBtn.style.display = query.length ? 'block' : 'none';

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => runSearch(query), 350);
});

function runSearch(query) {
    searchSpinner.style.display = 'block';
    searchMeta.textContent = '';

    fetch(`{{ route('coordinators.search') }}?q=` + encodeURIComponent(query))
        .then(res => res.json())
        .then(data => {
            searchSpinner.style.display = 'none';
            resultsContainer.innerHTML = data.html;
            headerCount.textContent = '(' + data.count + ')';

            // Pagination only makes sense for the default (unsearched) list
            paginationWrap.style.display = query.length ? 'none' : 'flex';

            if (query.length === 0) {
                searchMeta.textContent = '';
            } else if (data.type === 'mandal') {
                searchMeta.textContent = data.count
                    ? 'Showing mandal coordinator(s) for "' + query + '"'
                    : 'No coordinator found for that mandal.';
            } else {
                searchMeta.textContent = data.count
                    ? data.count + ' record(s) found.'
                    : 'No results found.';
            }
        })
        .catch(() => {
            searchSpinner.style.display = 'none';
            searchMeta.textContent = 'Search failed. Please try again.';
        });
}

function clearSearch() {
    searchInput.value = '';
    clearBtn.style.display = 'none';
    runSearch('');
}
</script>