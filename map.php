<?php include('../header.php'); ?>

<div class="top-bar">
    <div class="floor-switch">
        <button class="floor-btn" data-floor="piwnica">
            <span class="short">-1</span>
            <span class="full">-1. piętro</span>
        </button>
        <button class="floor-btn active" data-floor="parter">
            <span class="short">0</span>
            <span class="full">Parter</span>
        </button>
        <button class="floor-btn" data-floor="ppietro">
            <span class="short">1</span>
            <span class="full">1. piętro</span>
        </button>
        <button class="floor-btn" data-floor="dpietro">
            <span class="short">2</span>
            <span class="full">2. piętro</span>
        </button>
    </div>


    <div class="room-search-wrapper">
        <div class="search-box" id="search-box">
            <span class="search-icon">
                <svg viewBox="0 0 24 24" class="search-svg">
                    <circle cx="10" cy="10" r="6"></circle>
                    <line x1="14.5" y1="14.5" x2="20" y2="20"></line>
                </svg>
            </span>
            <input type="text" id="room-search" placeholder="Wpisz numer sali">
            <button id="room-search-btn">Szukaj</button>
        </div>
    </div>
    <div class="legend-inline" id="legend">
    </div>
</div>
<br>
<!-- SVG -->
<div id="svg-container">
    <?php echo file_get_contents('0.svg'); ?>
</div>

<!-- Modal -->
<div id="room-modal">
    <div class="room-modal-card" role="dialog" aria-modal="true" aria-labelledby="room-modal-title">
        <button id="room-modal-close" class="room-modal-close" type="button" aria-label="Zamknij">&times;</button>

        <div id="room-modal-content-wrapper">
            <div id="room-modal-content">Ładowanie...</div>
        </div>

        <div class="room-modal-actions">
            <button id="room-route-btn" class="room-action-btn room-action-route" type="button">

                Jak dojść do sali
            </button>

            <button id="room-show-btn" class="room-action-btn room-action-show" type="button">

                Pokaż salę
            </button>

            <button id="room-accessible-btn" class="room-action-btn room-action-accessible" type="button">
                Wersja dla osób niepełnosprawnych
            </button>
            <img src="https://images.intellishop.cloud/639cbc0e3b473a6b/C-faWbXOBwEmj4XIbWmMM-zTwGoFBzp3cocVcpKKYeg/rs:fit:1000:750:true/czM6Ly9pbnRlbGxpc2hvcC1oZXdpLWxpdmUtcHVibGljL2FwcC9tZWRpYS1saWJyYXJ5LzgxL2E3LzgxYTc4NWIxZjFkYWM0YjAzM2U1NDdmMWI5OWVlNTY4YjYwMzMwMmIuanBn.webp?v=1769625999" id="accessible-icon" alt="Dostępność">

            <button id="room-back-btn" class="room-action-btn room-action-back" type="button">
                Powrót
            </button>
        </div>
    </div>
</div>

<div id="map-zoom-btn" style="display: none;">🔍 Przybliż mapę</div>

<style>
    /* ================= SVG ================= */
    #svg-container svg {
        width: 90%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    #svg-container text {
        pointer-events: none;
    }

    #svg-container g#pomieszczenia [id]:hover,
    #svg-container g[inkscape\:label="pomieszczenia"] [id]:hover {
        fill: orange !important;
        cursor: pointer;
        transition: 0.1s;
    }

    #svg-container.zoomed {
        min-height: 70vh;
    }

    #svg-container {
        transition: opacity 0.2s ease;
    }

    #svg-container.blink {
        opacity: 0;
    }

    /* ================= MODAL ================= */
    #room-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 16px;

        /* PERFORMANCE: blur/backdrop-filter potrafi mocno ciąć na telefonach */
        background: rgba(15, 23, 42, 0);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;

        transition:
            opacity 0.16s ease-out,
            background-color 0.16s ease-out;

        contain: layout paint style;
        isolation: isolate;
    }

    #room-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        background: rgba(15, 23, 42, 0.58);
    }

    #room-modal.is-closing {
        opacity: 0;
        visibility: visible;
        pointer-events: none;
        background: rgba(15, 23, 42, 0);
    }

    .room-modal-card {
        width: min(90vw, 520px);
        max-height: 82vh;
        overflow: hidden;
        position: relative;

        display: flex;
        flex-direction: column;

        /* PERFORMANCE: prostsze tło i lżejszy cień = mniej dropów klatek */
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 18px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.26);

        opacity: 0;
        transform: translate3d(0, 8px, 0) scale(0.985);
        transition:
            opacity 0.16s ease-out,
            transform 0.16s ease-out;

        will-change: transform, opacity;
        backface-visibility: hidden;
        transform-origin: center;
        contain: layout paint style;
    }

    #room-modal.is-open .room-modal-card {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }

    #room-modal.is-closing .room-modal-card {
        opacity: 0;
        transform: translate3d(0, 6px, 0) scale(0.99);
    }

    @media (prefers-reduced-motion: reduce) {

        #room-modal,
        .room-modal-card {
            transition: none;
        }
    }

    .room-modal-close {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;

        width: 34px;
        height: 34px;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: rgba(255, 255, 255, 0.78);
        color: #334155;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;

        transition: 0.18s ease;
    }

    .room-modal-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.04);
        background: #fff;
    }

    #room-modal-content-wrapper {
        max-height: calc(82vh - 92px);
        overflow-y: auto;
        padding: 26px 24px 18px;
    }

    #room-modal-content-wrapper::-webkit-scrollbar {
        width: 6px;
    }

    #room-modal-content-wrapper::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .room-details-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 120px;
        gap: 18px;
        align-items: start;
    }

    .room-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        padding-right: 34px;
    }

    .room-main-icon,
    .room-info-icon {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(145deg, #eef4ff, #f8fafc);
        color: #41689d;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .room-main-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
    }

    .room-info-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
    }

    .room-main-icon svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .room-info-icon svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .room-title {
        margin: 0;
        font-size: clamp(24px, 3vw, 32px);
        line-height: 1;
        letter-spacing: -0.035em;
        color: #08152e;
        font-weight: 800;
    }

    .room-info-list {
        display: flex;
        flex-direction: column;
    }

    .room-info-row {
        display: grid;
        grid-template-columns: 40px minmax(0, 1fr);
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.24);
    }

    .room-info-row:last-child {
        border-bottom: 0;
    }

    .room-info-label {
        margin: 0 0 3px;
        color: #5b7296;
        font-size: 13px;
        line-height: 1.15;
        font-weight: 700;
    }

    .room-info-value {
        margin: 0;
        color: #071226;
        font-size: 16px;
        line-height: 1.2;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .room-info-value.empty {
        color: #94a3b8;
        font-style: italic;
        font-size: 14px;
    }

    .room-floor-card {
        margin-top: 42px;
        min-height: 110px;
        border-radius: 14px;
        border: 1px solid rgba(65, 104, 157, 0.28);

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;

        background:
            radial-gradient(circle at top, rgba(59, 130, 246, 0.09), transparent 48%),
            rgba(248, 250, 252, 0.82);
        color: #123d78;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    }

    .room-floor-icon {
        font-size: 16px;
        line-height: 1;
        color: #41689d;
    }

    .room-floor-number {
        font-size: 34px;
        line-height: 0.9;
        letter-spacing: -0.06em;
        font-weight: 850;
        color: #0a3673;
    }

    .room-floor-label {
        font-size: 14px;
        letter-spacing: 0.02em;
        font-weight: 800;
        color: #2d5b99;
    }

    .room-modal-actions {
        min-height: auto;
        padding: 12px 24px;
        border-top: 1px solid rgba(148, 163, 184, 0.24);

        display: flex;
        gap: 12px;
        align-items: center;

        background: rgba(248, 250, 252, 0.78);
    }

    .room-action-btn {
        border: none;
        min-height: 40px;
        padding: 0 14px;
        border-radius: 12px;

        display: none;
        align-items: center;
        justify-content: center;
        gap: 8px;

        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: 0.18s ease;
    }

    .room-action-btn:hover {
        transform: translateY(-2px);
    }

    .room-action-route {
        flex: 1 1 0;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(34, 197, 94, 0.22);
    }

    .room-action-show {
        flex: 1 1 0;
        background: rgba(255, 255, 255, 0.9);
        color: #0b74e8;
        border: 2px solid #0b74e8;
    }

    .room-action-accessible {
        flex: 1 1 auto;
        background: #f59e0b;
        color: #ffffff;
    }

    .room-action-back {
        flex: 0 0 auto;
        background: #64748b;
        color: #ffffff;
    }

    .room-action-icon {
        font-size: 18px;
        line-height: 1;
    }

    #accessible-icon {
        display: none;
        width: 34px;
        height: 34px;
        object-fit: contain;
        opacity: 0.9;
        margin-left: auto;
        pointer-events: none;
    }

    body.modal-open {
        overflow: hidden;
    }

    html {
        scrollbar-gutter: stable;
    }

    /* ================= ANIMACJE ================= */
    @keyframes entryPulse {
        0% {
            transform: translateX(0);
            opacity: 1;
        }

        50% {
            transform: translateX(-3px);
            opacity: 1;
        }

        75% {
            transform: translateX(0);
            opacity: 1;
        }

        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes roomPulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.65;
        }

        100% {
            opacity: 1;
        }
    }

    /* ================= LEGENDA ================= */
    #legend p {
        margin-bottom: 0;
    }

    #legend h4 {
        margin-bottom: 2px;
    }

    .legend-inline {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        font-size: 11px;
        margin-top: 5px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 4px;
        background: rgba(255, 255, 255, 0.75);

        padding: 3px 7px;
        border-radius: 999px;

        backdrop-filter: blur(6px);
        line-height: 1;
    }

    .legend-item .color {
        width: 10px;
        height: 10px;
        border-radius: 2px;
    }

    .legend-item.active {
        background: #d4293d;
        color: white;
        transform: scale(1.05);
    }

    .legend-item.active .color {
        outline: 1px solid white;
    }

    /* ================= PODŚWIETLENIE ================= */
    .highlight-room {
        fill: #ffd700;
        transition: transform 0.3s ease, width 0.3s ease, opacity 0.3s ease;
    }

    .main-entry-marker {
        fill: #ef4444 !important;
        filter: drop-shadow(0 0 6px rgba(239, 68, 68, 0.8));
        animation: entryPulse 1.5s infinite;
    }

    .pulsing-room-text {
        animation: roomTextPulse 1s infinite;
    }

    @keyframes roomTextPulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.2;
        }

        100% {
            opacity: 1;
        }
    }

    .pulsing-room {
        animation: roomPulse 1s infinite;
    }

    /* ================= TOP BAR ================= */
    .top-bar {
        position: sticky;
        top: 0;
        z-index: 999;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 10px;
        padding: 12px;

        max-width: 500px;
        margin: 0 auto 15px;

        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(14px);

        border-radius: 14px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    /* ================= FLOOR BUTTONS ================= */
    .floor-switch {
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .floor-btn {
        position: relative;
        border: none;
        background: #d4293d;
        color: white;
        border-radius: 999px;
        cursor: pointer;

        width: 45px;
        height: 45px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-weight: 600;
        transition: transform 0.3s ease, width 0.3s ease, opacity 0.3s ease;
    }

    .floor-btn:hover {
        transform: scale(1.08);
    }

    .floor-btn .short {
        transition: opacity 0.2s;
    }

    .floor-btn .full {
        position: absolute;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(10px);
        transition: transform 0.25s ease, opacity 0.25s ease, width 0.25s ease;
        font-size: 14px;
    }

    .floor-btn.active {
        width: 130px;
    }

    .floor-btn.active .short {
        opacity: 0;
    }

    .floor-btn.active .full {
        opacity: 1;
        transform: translateX(0);
    }

    /* ================= SEARCH ================= */
    .room-search-wrapper {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .search-box {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;

        width: 45px;
        height: 45px;

        background: #d4293d;
        border-radius: 999px;
        cursor: pointer;

        transition: transform 0.3s ease, width 0.3s ease, opacity 0.3s ease;
        overflow: hidden;

        max-width: 100%;
    }

    .search-box:hover {
        transform: scale(1.05);
    }

    .search-box.active {
        width: 100%;
        max-width: 300px;
        justify-content: flex-start;
        padding-left: 40px;
    }

    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);

        display: flex;
        align-items: center;
        justify-content: center;

        transition: transform 0.25s ease, opacity 0.25s ease, width 0.25s ease;
    }

    .search-box.active .search-icon {
        opacity: 0;
        transform: translateY(-50%) scale(0.7);
    }

    .search-svg {
        width: 24px;
        height: 24px;

        stroke: white;
        stroke-width: 2.5;
        fill: none;

        opacity: 0.95;

        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .search-box:hover .search-svg {
        transform: scale(1.15);
        stroke-width: 3;
    }

    #room-search {
        position: absolute;
        left: 15px;

        width: 160px;
        height: 100%;

        border: none;
        outline: none;
        background: transparent;
        color: white;

        opacity: 0;
        pointer-events: none;

        transition: transform 0.25s ease, opacity 0.25s ease, width 0.25s ease;
    }

    #room-search::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    #room-search-btn {
        position: absolute;
        right: 10px;

        border: none;
        background: white;
        color: #d4293d;

        border-radius: 999px;
        padding: 5px 10px;
        font-size: 12px;

        opacity: 0;
        pointer-events: none;

        cursor: pointer;
    }

    .search-box.active #room-search,
    .search-box.active #room-search-btn {
        opacity: 1;
        pointer-events: auto;
    }

    /* ================= MOBILE ================= */
    @media (max-width: 720px) {
        #room-modal {
            /* MOBILE: bottom sheet — modal wysuwa się od dołu */
            padding: 0 8px max(8px, env(safe-area-inset-bottom));
            align-items: flex-end;
            justify-content: center;
        }

        .room-modal-card {
            width: min(100%, 520px);
            max-height: min(86dvh, 720px);
            border-radius: 18px 18px 0 0;

            transform: translate3d(0, 105%, 0) scale(1);
            opacity: 1;
            transform-origin: bottom center;
            transition: transform 0.22s cubic-bezier(.22, 1, .36, 1);
        }

        #room-modal.is-open .room-modal-card {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        #room-modal.is-closing .room-modal-card {
            opacity: 1;
            transform: translate3d(0, 105%, 0) scale(1);
        }

        #room-modal-content-wrapper {
            padding: 22px 18px 14px;
            max-height: calc(86dvh - 130px);
        }

        .room-modal-close {
            top: 8px;
            right: 8px;
            width: 32px;
            height: 32px;
            font-size: 22px;
        }

        .room-details-layout {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .room-header {
            gap: 10px;
            margin-bottom: 12px;
            padding-right: 28px;
        }

        .room-main-icon {
            width: 40px;
            height: 40px;
        }

        .room-main-icon svg {
            width: 16px;
            height: 16px;
        }

        .room-title {
            font-size: 22px;
        }

        .room-info-row {
            grid-template-columns: 36px minmax(0, 1fr);
            gap: 8px;
            padding: 9px 0;
        }

        .room-info-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
        }

        .room-info-icon svg {
            width: 16px;
            height: 16px;
        }

        .room-info-label {
            font-size: 12px;
        }

        .room-info-value {
            font-size: 15px;
        }

        .room-floor-card {
            margin-top: 0;
            min-height: 90px;
            border-radius: 12px;
            gap: 4px;
        }

        .room-floor-number {
            font-size: 28px;
        }

        .room-floor-label {
            font-size: 12px;
        }

        .room-modal-actions {
            padding: 10px 18px 14px;
            flex-direction: column;
            gap: 8px;
        }

        .room-action-btn {
            width: 100%;
            min-height: 38px;
            font-size: 13px;
        }

        .room-action-icon {
            font-size: 16px;
        }

        #accessible-icon {
            width: 30px;
            height: 30px;
            margin: 0 auto;
        }
    }

    @media (max-width: 600px) {
        .floor-switch {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .floor-btn {
            width: 36px;
            height: 36px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            transition: transform 0.25s ease, opacity 0.25s ease, width 0.25s ease;
            overflow: hidden;
        }

        .floor-btn .full {
            display: none;
        }

        .floor-btn.active {
            width: 140px;
            border-radius: 999px;
            padding: 0 10px;
        }

        .floor-btn.active .short {
            display: none;
        }

        .floor-btn.active .full {
            display: inline;
            font-size: 13px;
            white-space: nowrap;
        }

        #map-zoom-btn {
            display: flex !important;
            position: fixed;
            bottom: 20px;
            right: 15px;

            background: #d4293d;
            color: white;

            padding: 10px 14px;
            border-radius: 999px;

            font-size: 14px;
            font-weight: 500;

            z-index: 999;
            cursor: pointer;

            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        #svg-container {
            overflow: hidden;
            touch-action: none;
        }

        #svg-container svg {
            transition: transform 0.3s ease;
            transform-origin: top left;
        }
    }

</style>

<script>
    let activeLegendFilter = null;
    const COLOR_MAP = {
        "a02c2cff": "Sala lekcyjna",
        "4361eeff": "Toaleta",
        "4cc9f0ff": "Toaleta",
        "2ec4b6ff": "Hala sportowa",
        "118ab2ff": "Psycholog",
        "06d6a0ff": "Higienistka",
        "6a4c93ff": "Wicedyrektor",
        "deaa87ff": "Kierownik gospodarczy",
        "7b2cbfff": "Pokój nauczycielski",
        "152cbfff": "Pokój nauczycielski",
        "90dbf4ff": "Szatnia",
        "6c757dff": "Pokój gospodarczy",
        "9d4eddff": "Biuro Erasmus",
        "ff6600ff": "Winda",
        "f4a261ff": "Szkoła jazdy",
        "41993fff": "Biblioteka",
        "ffb703ff": "Sklepik szkolny",
        "23cfbfff": "Sala sportowa"
    };
    document.addEventListener("DOMContentLoaded", () => {
        function resetModalButtons() {
            backBtn.style.display = "none";
            showBtn.style.display = "none";
            routeBtn.style.display = "none";
            accessibleBtn.style.display = "none";
            document.getElementById("accessible-icon").style.display = "none";
        }
        const accessibleBtn = document.getElementById("room-accessible-btn");
        const backBtn = document.getElementById("room-back-btn");
        let lastRoomData = null;

        let accessibleRouteBlocked = false;

        function checkAccessibleRouteBlock() {
            return fetch("inw_block.txt?nocache=" + Date.now())
                .then(res => {
                    if (!res.ok) return false;
                    return res.text();
                })
                .then(text => {
                    accessibleRouteBlocked = text.trim() === "Yes";
                    return accessibleRouteBlocked;
                })
                .catch(() => {
                    accessibleRouteBlocked = false;
                    return false;
                });
        }

        checkAccessibleRouteBlock();
        const routeBtn = document.getElementById("room-route-btn");
        const svgContainer = document.getElementById("svg-container");
        const modal = document.getElementById("room-modal");
        const modalContent = document.getElementById("room-modal-content");
        const modalClose = document.getElementById("room-modal-close");
        const showBtn = document.getElementById("room-show-btn");

        let modalCloseTimeout = null;

        function openModal() {
            if (modalCloseTimeout) {
                clearTimeout(modalCloseTimeout);
                modalCloseTimeout = null;
            }

            modal.classList.remove("is-open", "is-closing");
            document.body.classList.add("modal-open");

            // PERFORMANCE: wymusza osobną klatkę przed animacją, żeby przeglądarka
            // nie robiła layoutu + animacji w tym samym momencie.
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    modal.classList.add("is-open");
                });
            });
        }

        function closeModal(afterClose = null) {
            if (!modal.classList.contains("is-open") && !modal.classList.contains("is-closing")) {
                if (typeof afterClose === "function") afterClose();
                return;
            }

            modal.classList.add("is-closing");
            modal.classList.remove("is-open");

            if (modalCloseTimeout) clearTimeout(modalCloseTimeout);

            modalCloseTimeout = setTimeout(() => {
                modal.classList.remove("is-closing");
                document.body.classList.remove("modal-open");
                resetModalButtons();
                document.getElementById("accessible-icon").style.display = "none";
                modalCloseTimeout = null;

                if (typeof afterClose === "function") afterClose();
            }, 170);
        }

        const searchInput = document.getElementById("room-search");
        const searchBtn = document.getElementById("room-search-btn");
        const searchBox = document.getElementById("search-box");

        let lastSearchedRoom = null;
        let lastSearchedFloor = null;

        // ===== MAPY =====
        const floorAlias = {
            "piwnica": "-1",
            "parter": "0",
            "ppietro": "1",
            "dpietro": "2",
            "pierwsze piętro": "1",
            "drugie piętro": "2"
        };

        const floorFiles = {
            "-1": "-1.svg",
            "0": "0.svg",
            "1": "1.svg",
            "2": "2.svg"
        };

        function highlightMainEntrance() {
            const svg = document.querySelector("#svg-container svg");
            if (!svg) return;

            svg.querySelectorAll("*").forEach(el => {
                let fill = el.getAttribute("fill");

                // 🔥 fallback na style inline (fill: ...)
                if (!fill || fill === "none") {
                    const style = el.getAttribute("style");
                    if (style && style.includes("fill")) {
                        const match = style.match(/fill:\s*([^;]+)/);
                        if (match) fill = match[1].trim();
                    }
                }

                // 🔥 fallback na computed style
                if (!fill || fill === "none") {
                    fill = window.getComputedStyle(el).fill;
                }

                if (!fill || fill === "none") return;

                // 🔥 rgb → hex
                if (fill.startsWith("rgb")) {
                    const rgb = fill.match(/\d+/g);
                    if (rgb) {
                        fill =
                            "#" +
                            rgb.map(x => (+x).toString(16).padStart(2, "0")).join("") +
                            "ff";
                    }
                }

                fill = fill.toLowerCase().replace("#", "");

                // 🎯 TWÓJ KOLOR WEJŚCIA
                if (fill.startsWith("005655")) {
                    console.log(fill);
                    el.classList.add("main-entry-marker");
                }
            });
        }

        // ===== FETCH ROOM =====
        const fetchRoom = room =>
            fetch("get_room.php?room=" + encodeURIComponent(room))
            .then(res => res.json());

        // ===== ŁADOWANIE PIĘTRA =====
        function loadFloor(floor, highlightRoom = null) {
            const file = floorFiles[floor];
            if (!file) return;

            // 🔴 mrugnięcie (zanik)
            svgContainer.classList.add("blink");

            setTimeout(() => {
                fetch(file)
                    .then(res => res.text())
                    .then(svgData => {
                        svgContainer.innerHTML = svgData;

                        activeLegendFilter = null;
                        attachRoomListeners();
                        generateLegend();
                        applyLegendFilter();
                        highlightMainEntrance();

                        if (highlightRoom) {
                            setTimeout(() => highlightAndFindRoom(highlightRoom), 100);
                        }

                        // 🟢 powrót (pojawienie)
                        svgContainer.classList.remove("blink");
                    });
            }, 150); // krótko = lepszy efekt "mrugnięcia"
        }

        // ===== PODŚWIETLENIE =====
        function highlightAndFindRoom(roomNumber) {
            const svg = svgContainer.querySelector("svg");
            if (!svg) return;

            // usuń stare podświetlenia i mruganie tekstów
            svg.querySelectorAll(".highlight-room").forEach(el =>
                el.classList.remove("highlight-room")
            );

            svg.querySelectorAll(".pulsing-room-text").forEach(el =>
                el.classList.remove("pulsing-room-text")
            );

            const selectors = [
                `#${CSS.escape(roomNumber)}`,
                `#sala${CSS.escape(roomNumber)}`,
                `[inkscape\\:label="${roomNumber}"]`
            ];

            const roomEl = selectors.map(s => svg.querySelector(s)).find(Boolean);
            if (!roomEl) return;

            // szukamy grupy sali
            const roomGroup = roomEl.closest("g[inkscape\\:label]") || roomEl;

            // szukamy tekstu tylko w tej sali
            const roomText = roomGroup.querySelector("text");

            // opcjonalnie zostaw delikatne podświetlenie kształtu bez mrugania
            roomEl.classList.add("highlight-room");

            roomEl.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

            // mruga tylko tekst
            if (roomText) {
                roomText.classList.add("pulsing-room-text");

                setTimeout(() => {
                    roomText.classList.remove("pulsing-room-text");
                }, 3000);
            }
        }

        // ===== SEARCH BOX UI =====
        searchBox.addEventListener("click", () => {
            if (!searchBox.classList.contains("active")) {
                searchBox.classList.add("active");
                searchInput.value = "";
                setTimeout(() => searchInput.focus(), 200);
            }
        });

        document.addEventListener("click", e => {
            if (!searchBox.contains(e.target)) {
                searchBox.classList.remove("active");
            }
        });

        // ===== WYSZUKIWANIE =====
        function searchRoom() {
            resetModalButtons();
            const query = searchInput.value.trim();
            if (!query) return;

            openModal();
            modalContent.innerHTML = "Szukam sali...";
            showBtn.style.display = "none";
            routeBtn.style.display = "none";

            fetchRoom(query)
                .then(data => {
                    if (data.error) {
                        modalContent.innerHTML = "<span style='color:red'>" + data.error + "</span>";
                        return;
                    }

                    lastSearchedRoom = data.nr_sali;
                    lastSearchedFloor = floorAlias[data.nazwa_pietra.toLowerCase()];

                    lastRoomData = data;
                    showRoom(data);
                    showBtn.style.display = "flex";
                    routeBtn.style.display = "flex";
                })
                .catch(() => modalContent.innerHTML = "Błąd wyszukiwania")
                .finally(() => searchBox.classList.remove("active"));
        }

        searchBtn.addEventListener("click", searchRoom);
        searchInput.addEventListener("keypress", e => {
            if (e.key === "Enter") searchRoom();
        });

        // ===== MODAL =====
        function showRoom(data) {
            const opiekunowie = data.opiekunowie && String(data.opiekunowie).trim() !== "" ?
                data.opiekunowie :
                "<span class='room-info-value empty'>brak danych</span>";

            modalContent.innerHTML = `
        <div class="room-details-layout">
            <div class="room-details-main">
                <div class="room-header">
                    <div class="room-main-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M5 21h14"></path>
                            <path d="M7 21V5a2 2 0 0 1 2-2h7a1 1 0 0 1 1 1v17"></path>
                            <path d="M13 11h.01"></path>
                        </svg>
                    </div>
                    <h3 class="room-title" id="room-modal-title">Sala ${data.nr_sali}</h3>
                </div>

                <div class="room-info-list">
                    <div class="room-info-row">
                        <div class="room-info-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 9h16"></path>
                                <path d="M4 15h16"></path>
                                <path d="M10 3 8 21"></path>
                                <path d="m16 3-2 18"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="room-info-label">Stary numer:</p>
                            <p class="room-info-value">${data.stary_numer || "—"}</p>
                        </div>
                    </div>

                    <div class="room-info-row">
                        <div class="room-info-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M20.59 13.41 12 22l-9-9V4h9l8.59 8.59a2 2 0 0 1 0 2.82Z"></path>
                                <path d="M7 8h.01"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="room-info-label">Nazwa:</p>
                            <p class="room-info-value">${data.nazwy || "—"}</p>
                        </div>
                    </div>

                    <div class="room-info-row">
                        <div class="room-info-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="room-info-label">Opiekunowie:</p>
                            <p class="room-info-value">${opiekunowie}</p>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="room-floor-card" aria-label="Piętro">
                
                <div class="room-floor-number">${data.pietro || "—"}</div>
                <div class="room-floor-label">PIĘTRO</div>
            </aside>
        </div>`;
            requestAnimationFrame(handleModalScroll);
        }

        function handleModalScroll() {
            const wrapper = document.getElementById("room-modal-content-wrapper");

            if (!wrapper) return;

            // PERFORMANCE: pomiar scrollHeight po renderze, nie w trakcie podmiany HTML.
            if (wrapper.scrollHeight > window.innerHeight * 0.7) {
                wrapper.style.overflowY = "auto";
            } else {
                wrapper.style.overflowY = "hidden";
            }
        }

        modalClose.addEventListener("click", () => closeModal());
        modal.addEventListener("click", e => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // ===== KLIKANIE W SVG =====
        function attachRoomListeners() {
            const svg = svgContainer.querySelector("svg");
            if (!svg) return;

            const roomsGroup = svg.querySelector('g#pomieszczenia, g[inkscape\\:label="pomieszczenia"]');
            if (!roomsGroup) return;

            roomsGroup.addEventListener("click", e => {
                const el = e.target.closest("[id], [inkscape\\:label]");
                if (!el || !roomsGroup.contains(el)) return;

                const roomId = el.parentNode.getAttribute("inkscape:label")?.trim();
                if (!roomId) return;

                openModal();
                modalContent.innerHTML = "Ładowanie...";
                showBtn.style.display = "none";
                routeBtn.style.display = "none";

                fetchRoom(roomId).then(data => {
                    if (data.error) {
                        modalContent.innerHTML = data.error;
                        return;
                    }

                    lastSearchedRoom = data.nr_sali;
                    lastSearchedFloor = floorAlias[data.pietro?.toLowerCase?.()] || data.pietro;

                    lastRoomData = data;
                    showRoom(data);
                    showBtn.style.display = "flex";
                    routeBtn.style.display = "flex";
                });
            });
        }

        // ===== POKAŻ SALĘ =====
        showBtn.addEventListener("click", () => {
            if (lastSearchedRoom && lastSearchedFloor) {
                closeModal(() => {
                    loadFloor(lastSearchedFloor, lastSearchedRoom);
                });
            }
        });

        // ===== PRZYCISKI PIĘTER =====
        document.querySelectorAll(".floor-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                document.querySelector(".floor-btn.active")?.classList.remove("active");
                this.classList.add("active");

                loadFloor(floorAlias[this.dataset.floor]);
            });
        });

        // START
        attachRoomListeners();
        generateLegend();
        highlightMainEntrance();

        routeBtn.addEventListener("click", () => {
            if (!lastSearchedRoom) return;

            modalContent.innerHTML = "Szukam drogi...";

            fetch("get_route.php?room=" + encodeURIComponent(lastSearchedRoom) + "&accessible=0")
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        modalContent.innerHTML = "<span style='color:red'>" + data.error + "</span>";
                        return;
                    }

                    const steps = data.instructions
                        .split("\n")
                        .filter(line => line.trim() !== "")
                        .map(line => {
                            let formattedLine = line;

                            // 🔴 "Uwaga:" na czerwono
                            formattedLine = formattedLine.replace(
                                "Uwaga:",
                                "<span style='color:red'>Uwaga:</span>"
                            );

                            // 🔹 jeśli zaczyna się od <strong>, NIE dodajemy numeru (czyli bez <li>)
                            if (formattedLine.trim().startsWith("<strong>")) {
                                return `<div style="margin:5px 0;">${formattedLine}</div>`;
                            }

                            // 🔹 normalne kroki jako lista numerowana
                            return `<li>${formattedLine}</li>`;
                        })
                        .join("");

                    modalContent.innerHTML = `
                <h3>Jak dojść do sali ${lastSearchedRoom}</h3> 
                <ol style="padding-left:20px; margin-top:10px;">
                    ${steps}
                </ol>
            `;
                    handleModalScroll();

                    // 🔴 ukryj stare przyciski
                    showBtn.style.display = "none";
                    routeBtn.style.display = "none";

                    // 🟢 pokaż powrót
                    backBtn.style.display = "flex";

                    if (!accessibleRouteBlocked) {
                        accessibleBtn.style.display = "flex";
                    } else {
                        accessibleBtn.style.display = "none";
                    }
                })
                .catch(() => {
                    modalContent.innerHTML = "Błąd pobierania trasy";
                });
        });

        backBtn.addEventListener("click", () => {
            if (!lastRoomData) return;

            showRoom(lastRoomData);

            // 🔴 schowaj powrót
            backBtn.style.display = "none";
            accessibleBtn.style.display = "none";
            document.getElementById("accessible-icon").style.display = "none";

            // 🟢 przywróć przyciski
            showBtn.style.display = "flex";
            routeBtn.style.display = "flex";
        });

        accessibleBtn.addEventListener("click", () => {
            if (accessibleRouteBlocked) return;

            document.getElementById("accessible-icon").style.display = "block";
            if (!lastSearchedRoom) return;

            modalContent.innerHTML = "Szukam drogi...";

            fetch("get_route.php?room=" + encodeURIComponent(lastSearchedRoom) + "&accessible=1")
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        modalContent.innerHTML = "<span style='color:red'>" + data.error + "</span>";
                        return;
                    }

                    const steps = data.instructions
                        .split("\n")
                        .filter(line => line.trim() !== "")
                        .map(line => {
                            let formattedLine = line;

                            // 🔴 "Uwaga:" na czerwono
                            formattedLine = formattedLine.replace(
                                "Uwaga:",
                                "<span style='color:red'>Uwaga:</span>"
                            );

                            // 🔹 jeśli zaczyna się od <strong>, NIE dodajemy numeru (czyli bez <li>)
                            if (formattedLine.trim().startsWith("<strong>")) {
                                return `<div style="margin:5px 0;">${formattedLine}</div>`;
                            }

                            // 🔹 normalne kroki jako lista numerowana
                            return `<li>${formattedLine}</li>`;
                        })
                        .join("");

                    modalContent.innerHTML = `
                <h3>Jak dojść do sali ${lastSearchedRoom}</h3> 
                <ol style="padding-left:20px; margin-top:10px;">
                    ${steps}
                </ol>
                
            `;
                    handleModalScroll();
                    accessibleBtn.style.display = "none";

                })
                .catch(() => {
                    modalContent.innerHTML = "Błąd pobierania trasy";
                });
        });
        // ===== CENTROWANIE TEKSTÓW =====
        function centerTextsInRooms() {
            const svg = document.querySelector("#svg-container svg");
            if (!svg) return;

            svg.querySelectorAll('g[inkscape\\:label]').forEach(room => {
                const shape = room.querySelector("path, rect, polygon");
                const text = room.querySelector("text");
                if (!shape || !text) return;

                const tspan = text.querySelector("tspan");
                if (tspan) text.textContent = tspan.textContent;

                text.removeAttribute("transform");

                const bbox = shape.getBBox();
                const center = svg.createSVGPoint();
                center.x = bbox.x + bbox.width / 2;
                center.y = bbox.y + bbox.height / 2;

                const screen = center.matrixTransform(shape.getScreenCTM());
                const final = screen.matrixTransform(text.getScreenCTM().inverse());

                text.setAttribute("x", final.x);
                text.setAttribute("y", final.y);
                text.setAttribute("text-anchor", "middle");
                text.setAttribute("dominant-baseline", "middle");

                const baseSize = 18;
                const maxWidth = bbox.width * 0.8;

                text.style.fontSize = baseSize + "px";

                const textBBox = text.getBBox();
                if (textBBox.width > maxWidth) {
                    text.style.fontSize = (baseSize * (maxWidth / textBBox.width)) + "px";
                }
            });
        }

        let isZoomed = false;
        let isDragging = false;
        let startX, startY;
        let translateX = 0;
        let translateY = 0;
        let scale = 1;

        const zoomBtn = document.getElementById("map-zoom-btn");

        function getSVG() {
            return document.querySelector("#svg-container svg");
        }

        zoomBtn.addEventListener("click", () => {
            const svg = getSVG();
            const container = document.getElementById("svg-container");
            if (!svg) return;

            isZoomed = !isZoomed;

            if (isZoomed) {
                scale = 3;
                zoomBtn.textContent = "Oddal mapę";
                container.classList.add("zoomed");
            } else {
                scale = 1;

                // ✅ KLUCZOWE — reset pozycji
                translateX = 0;
                translateY = 0;

                zoomBtn.textContent = "Przybliż mapę";
                container.classList.remove("zoomed");
            }

            applyTransform();
        });

        // 📱 DRAG (jak Google Maps)
        const container = document.getElementById("svg-container");

        container.addEventListener("touchstart", e => {
            if (!isZoomed) return;

            isDragging = true;
            startX = e.touches[0].clientX - translateX;
            startY = e.touches[0].clientY - translateY;
        }, {
            passive: true
        });

        container.addEventListener("touchmove", e => {
            if (!isDragging || !isZoomed) return;

            translateX = e.touches[0].clientX - startX;
            translateY = e.touches[0].clientY - startY;

            applyTransform();
        }, {
            passive: true
        });

        container.addEventListener("touchend", () => {
            isDragging = false;
        }, {
            passive: true
        });

        // 💻 fallback dla desktopa (opcjonalnie)
        container.addEventListener("mousedown", e => {
            if (!isZoomed) return;

            isDragging = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
        });

        container.addEventListener("mousemove", e => {
            if (!isDragging || !isZoomed) return;

            translateX = e.clientX - startX;
            translateY = e.clientY - startY;

            applyTransform();
        });

        container.addEventListener("mouseup", () => isDragging = false);

        function applyTransform() {
            const svg = getSVG();
            const container = document.getElementById("svg-container");
            if (!svg || !container) return;

            svg.style.transform = `
        translate(${translateX}px, ${translateY}px)
        scale(${scale})
    `;

            // 🔥 NOWE
            if (isZoomed) {
                container.style.minHeight = "70vh";
            } else {
                container.style.minHeight = "";
            }
        }

        function applyLegendFilter() {
            const svg = document.querySelector("#svg-container svg");
            if (!svg) return;

            svg.querySelectorAll("path, rect, polygon, circle, ellipse").forEach(el => {
                let fill = el.getAttribute("fill");

                if (!fill || fill === "none") {
                    fill = window.getComputedStyle(el).fill;
                }

                if (!fill || fill === "none") return;

                if (fill.startsWith("rgb")) {
                    const rgb = fill.match(/\d+/g);
                    if (rgb) {
                        fill =
                            "#" +
                            rgb.map(x => (+x).toString(16).padStart(2, "0")).join("") +
                            "ff";
                    }
                }

                fill = fill.toLowerCase().replace("#", "");

                // 🔥 USUŃ stare pulsowanie
                el.classList.remove("pulsing-room");

                if (!activeLegendFilter) {
                    el.style.opacity = "";
                } else if (fill === activeLegendFilter) {
                    el.style.opacity = "1";

                    // 🔥 DODAJ pulsowanie
                    el.classList.add("pulsing-room");

                } else if (COLOR_MAP[fill]) {
                    el.style.opacity = "0.15";
                }
            });
        }

        function generateLegend() {
            const svg = document.querySelector("#svg-container svg");
            const legend = document.getElementById("legend");

            if (!svg || !legend) return;

            legend.innerHTML = "";

            const foundColors = new Set();

            // zbieranie kolorów z SVG
            svg.querySelectorAll("*").forEach(el => {
                let fill = el.getAttribute("fill");

                // 🔥 jeśli brak – sprawdź styl
                if (!fill || fill === "none") {
                    fill = window.getComputedStyle(el).fill;
                }

                if (!fill || fill === "none") return;

                // konwersja rgb -> hex jeśli potrzeba
                if (fill.startsWith("rgb")) {
                    const rgb = fill.match(/\d+/g);
                    if (rgb) {
                        fill =
                            "#" +
                            rgb
                            .map(x => (+x).toString(16).padStart(2, "0"))
                            .join("") +
                            "ff";
                    }
                }

                fill = fill.toLowerCase().replace("#", "");

                if (COLOR_MAP[fill]) {
                    foundColors.add(fill);
                }
            });

            const sorted = Array.from(foundColors)
                .sort((a, b) => COLOR_MAP[a].localeCompare(COLOR_MAP[b], 'pl'));

            sorted.forEach(color => {
                const item = document.createElement("div");
                item.className = "legend-item";

                item.innerHTML = `
        <span class="color" style="background:#${color}"></span>
        ${COLOR_MAP[color]}
    `;

                item.addEventListener("click", () => {
                    // toggle (klik drugi raz = reset)
                    if (activeLegendFilter === color) {
                        activeLegendFilter = null;
                    } else {
                        activeLegendFilter = color;
                    }

                    // podświetlenie aktywnego elementu
                    document.querySelectorAll(".legend-item").forEach(el => {
                        el.classList.remove("active");
                    });

                    if (activeLegendFilter) {
                        item.classList.add("active");
                    }

                    applyLegendFilter();
                });

                legend.appendChild(item);
            });
        }
    });

</script>

<?php include('../footer.php'); ?>
