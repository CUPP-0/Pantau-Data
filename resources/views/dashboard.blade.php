@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <style>
        /* =========================================
                   BLACK & WHITE MINIMALIST THEME
                   ========================================= */
        :root {
            --bw-bg: #ffffff;
            --bw-surface: #ffffff;
            --bw-surface-alt: #f4f4f5;
            --bw-text: #000000;
            --bw-text-muted: #71717a;
            --bw-border: #000000;
            --bw-border-light: #e4e4e7;
            --bw-online: #000000;
            --bw-offline: #a1a1aa;
        }

        .bw-dashboard {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--bw-text);
            background: var(--bw-bg);
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            line-height: 1.5;
        }

        /* Header */
        .bw-header {
            border-bottom: 2px solid var(--bw-border);
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }

        .bw-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin: 0;
            color: var(--bw-text);
        }

        .bw-header p {
            color: var(--bw-text-muted);
            font-size: 1rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        /* Grid Layout */
        .bw-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .bw-col-1 {
            grid-column: span 1;
        }

        .bw-col-2 {
            grid-column: span 2;
        }

        .bw-col-4 {
            grid-column: span 4;
        }

        /* Cards */
        .bw-card {
            border: 1px solid var(--bw-border);
            background: var(--bw-surface);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .bw-card:hover {
            box-shadow: 4px 4px 0px var(--bw-border);
            transform: translate(-2px, -2px);
        }

        /* Card Header */
        .bw-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--bw-border-light);
        }

        .bw-card-title {
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Status Badges (Menjaga class asli untuk kompatibilitas JS) */
        .bw-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .bw-status .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-offline {
            color: var(--bw-offline);
        }

        .status-offline .status-dot {
            background-color: var(--bw-offline);
        }

        .status-online {
            color: var(--bw-online);
        }

        .status-online .status-dot {
            background-color: var(--bw-online);
        }

        /* Values */
        .bw-value {
            font-size: 3.5rem;
            font-weight: 800;
            font-family: 'Courier New', Courier, monospace;
            line-height: 1;
            margin: 1rem 0;
            letter-spacing: -0.05em;
        }

        .bw-unit {
            font-size: 1.5rem;
            font-weight: 400;
            color: var(--bw-text-muted);
        }

        .bw-info {
            font-size: 0.8rem;
            color: var(--bw-text-muted);
            margin: 0;
            line-height: 1.4;
        }

        /* Servo Slider */
        .bw-slider {
            -webkit-appearance: none;
            width: 100%;
            height: 4px;
            background: var(--bw-border-light);
            outline: none;
            margin: 1.5rem 0;
            border-radius: 0;
        }

        .bw-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 24px;
            height: 24px;
            background: var(--bw-border);
            cursor: pointer;
            border: 2px solid var(--bw-bg);
            border-radius: 0;
        }

        .bw-slider::-moz-range-thumb {
            width: 24px;
            height: 24px;
            background: var(--bw-border);
            cursor: pointer;
            border: 2px solid var(--bw-bg);
            border-radius: 0;
        }

        /* LCD Form */
        .bw-form {
            display: flex;
            gap: 0.75rem;
            margin-top: auto;
        }

        .bw-input {
            flex: 1;
            border: 1px solid var(--bw-border);
            padding: 0.875rem 1rem;
            font-family: inherit;
            font-size: 0.875rem;
            background: var(--bw-bg);
            color: var(--bw-text);
            outline: none;
            border-radius: 0;
            transition: background 0.2s;
        }

        .bw-input:focus {
            background: var(--bw-surface-alt);
        }

        .bw-input::placeholder {
            color: var(--bw-text-muted);
        }

        .bw-btn {
            background: var(--bw-border);
            color: var(--bw-bg);
            border: 1px solid var(--bw-border);
            padding: 0.875rem 1.5rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-radius: 0;
            transition: all 0.2s;
        }

        .bw-btn:hover {
            background: var(--bw-bg);
            color: var(--bw-border);
        }

        /* Device Table Container */
        .bw-table-container {
            border: 1px solid var(--bw-border);
            margin-bottom: 2rem;
            background: var(--bw-surface);
        }

        .bw-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--bw-border);
            background: var(--bw-surface-alt);
        }

        .bw-table-title {
            font-size: 1rem;
            font-weight: 800;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .bw-table-subtitle {
            font-size: 0.8rem;
            color: var(--bw-text-muted);
            margin: 0.25rem 0 0 0;
        }

        .bw-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bw-table th {
            text-align: left;
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--bw-border);
            background: #fafafa;
            color: var(--bw-text-muted);
        }

        .bw-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--bw-border-light);
            font-size: 0.875rem;
            font-family: 'Courier New', monospace;
        }

        .bw-table tr:last-child td {
            border-bottom: none;
        }

        .bw-table-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--bw-border);
            background: var(--bw-surface-alt);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bw-footer-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0;
        }

        .bw-footer-value {
            font-size: 0.8rem;
            color: var(--bw-text-muted);
            font-family: 'Courier New', monospace;
        }

        /* Activity List */
        .bw-activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .bw-activity-item {
            display: flex;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--bw-border-light);
            align-items: flex-start;
            transition: background 0.2s;
        }

        .bw-activity-item:last-child {
            border-bottom: none;
        }

        .bw-activity-item:hover {
            background: var(--bw-surface-alt);
        }

        .bw-activity-icon {
            width: 40px;
            height: 40px;
            border: 1px solid var(--bw-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            background: var(--bw-bg);
        }

        .bw-activity-content {
            flex: 1;
            min-width: 0;
        }

        .bw-activity-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .bw-activity-title {
            font-weight: 700;
            font-size: 0.875rem;
        }

        .bw-activity-desc {
            font-size: 0.875rem;
            color: var(--bw-text-muted);
            margin: 0;
            line-height: 1.4;
        }

        .bw-activity-time {
            font-size: 0.75rem;
            color: var(--bw-text-muted);
            margin-top: 0.5rem;
            display: inline-block;
            font-family: 'Courier New', monospace;
        }

        .bw-badge {
            display: inline-block;
            padding: 0.25rem 0.625rem;
            border: 1px solid var(--bw-border);
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            background: var(--bw-bg);
        }

        .bw-empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--bw-text-muted);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .bw-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bw-col-1,
            .bw-col-2,
            .bw-col-4 {
                grid-column: span 2;
            }
        }

        @media (max-width: 640px) {
            .bw-grid {
                grid-template-columns: 1fr;
            }

            .bw-col-1,
            .bw-col-2,
            .bw-col-4 {
                grid-column: span 1;
            }

            .bw-form {
                flex-direction: column;
            }

            .bw-table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .bw-table-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .bw-header h1 {
                font-size: 2rem;
            }

            .servo-visual-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                padding: 1rem 0;
            }

            .servo-arc-scale {
                cursor: pointer;
                user-select: none;
            }

            /* Angle Display */
            .servo-angle-display {
                display: flex;
                align-items: baseline;
                gap: 0.25rem;
                margin-top: -0.5rem;
            }

            .servo-angle-number {
                font-family: 'JetBrains Mono', monospace;
                font-size: 3rem;
                font-weight: 800;
                letter-spacing: -0.05em;
                color: #000;
                line-height: 1;
            }

            .servo-angle-unit {
                font-family: 'JetBrains Mono', monospace;
                font-size: 1.25rem;
                font-weight: 500;
                color: #71717a;
            }

            /* Preset Buttons */
            .servo-presets {
                display: flex;
                gap: 0.375rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .servo-preset-btn {
                padding: 0.375rem 0.75rem;
                background: #fff;
                color: #000;
                border: 1px solid #000;
                font-family: 'JetBrains Mono', monospace;
                font-size: 0.75rem;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.15s ease;
                text-transform: uppercase;
            }

            .servo-preset-btn:hover {
                background: #f4f4f5;
                transform: translate(-1px, -1px);
                box-shadow: 2px 2px 0 #000;
            }

            .servo-preset-btn.active {
                background: #000;
                color: #fff;
            }

            /* Fine Tune Slider */
            .servo-fine-tune {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                width: 100%;
                max-width: 340px;
                padding: 0.625rem 0.875rem;
                background: #f4f4f5;
                border: 1px solid #e4e4e7;
            }

            .servo-fine-label {
                font-family: 'JetBrains Mono', monospace;
                font-size: 0.625rem;
                font-weight: 700;
                letter-spacing: 0.1em;
                color: #71717a;
                white-space: nowrap;
            }

            /* Slider Styling */
            .bw-slider {
                -webkit-appearance: none;
                appearance: none;
                height: 4px;
                background: #e4e4e7;
                outline: none;
                cursor: pointer;
            }

            .bw-slider::-webkit-slider-thumb {
                -webkit-appearance: none;
                appearance: none;
                width: 16px;
                height: 16px;
                background: #000;
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 0 0 1px #000;
            }

            .bw-slider::-moz-range-thumb {
                width: 16px;
                height: 16px;
                background: #000;
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 0 0 1px #000;
                border-radius: 0;
            }

            /* Hover effect on servo */
            #servo-arm {
                cursor: grab;
            }

            #servo-arm:active {
                cursor: grabbing;
            }

            @media (max-width: 640px) {
                .servo-angle-number {
                    font-size: 2.5rem;
                }

                .servo-presets {
                    gap: 0.25rem;
                }

                .servo-preset-btn {
                    padding: 0.3rem 0.6rem;
                    font-size: 0.7rem;
                }
            }
        }
    </style>

    <div class="bw-dashboard">


        <!-- =========================================
                IOT PANEL (Bento Grid Layout)
                ========================================= -->
        <section>
            <div class="bw-grid">

                <!-- SUHU -->
                <article class="bw-card bw-col-1">
                    <div class="bw-card-header">
                        <span class="bw-card-title">🌡️ Suhu</span>
                        <div id="temperature-status" class="bw-status status-offline">
                            <span class="status-dot"></span> OFFLINE
                        </div>
                    </div>
                    <div class="bw-value">
                        <span id="temperature-value">-</span><span class="bw-unit">°C</span>
                    </div>
                    <p class="bw-info">Sensor membaca temperatur realtime dari MQTT broker.</p>
                </article>

                <!-- KELEMBAPAN -->
                <article class="bw-card bw-col-1">
                    <div class="bw-card-header">
                        <span class="bw-card-title">💧 Kelembapan</span>
                        <div id="humidity-status" class="bw-status status-offline">
                            <span class="status-dot"></span> OFFLINE
                        </div>
                    </div>
                    <div class="bw-value">
                        <span id="humidity-value">-</span><span class="bw-unit">%</span>
                    </div>
                    <p class="bw-info">Monitoring kelembapan ruangan berbasis sensor DHT.</p>
                </article>

                <!-- SERVO -->
                <article class="bw-card bw-col-2">
                    <div class="bw-card-header">
                        <span class="bw-card-title">⚙️ Servo Control</span>
                        <div class="bw-status status-online">
                            <span class="status-dot"></span> ACTIVE
                        </div>
                    </div>

                    <!-- ===== SERVO VISUALIZATION ===== -->
                    <div class="servo-visual-container">

                        <!-- Arc Scale (Background) -->
                        <svg class="servo-arc-scale" viewBox="0 0 300 200"
                            style="width: 100%; max-width: 340px; height: auto;">

                            <!-- Background Arc Track -->
                            <path d="M 40 170 A 110 110 0 0 1 260 170" fill="none" stroke="#e4e4e7" stroke-width="2"
                                stroke-dasharray="4 4" />

                            <!-- Active Arc (Progress) -->
                            <path id="servo-arc-progress" d="M 40 170 A 110 110 0 0 1 150 60" fill="none"
                                stroke="#000000" stroke-width="3" stroke-linecap="square" />

                            <!-- Tick Marks & Labels -->
                            <!-- 0° -->
                            <g transform="translate(40, 170)">
                                <line x1="0" y1="0" x2="-8" y2="8" stroke="#000"
                                    stroke-width="2" />
                                <text x="-18" y="22" font-family="JetBrains Mono, monospace" font-size="11"
                                    font-weight="700" fill="#000">0°</text>
                            </g>

                            <!-- 45° -->
                            <g transform="translate(72.2, 92.2)">
                                <line x1="0" y1="0" x2="-8" y2="-4" stroke="#000"
                                    stroke-width="1.5" />
                                <text x="-28" y="4" font-family="JetBrains Mono, monospace" font-size="10" font-weight="600"
                                    fill="#71717a">45°</text>
                            </g>

                            <!-- 90° (Top Center) -->
                            <g transform="translate(150, 60)">
                                <line x1="0" y1="0" x2="0" y2="-10" stroke="#000"
                                    stroke-width="2" />
                                <text x="-10" y="-16" font-family="JetBrains Mono, monospace" font-size="11"
                                    font-weight="700" fill="#000">90°</text>
                            </g>

                            <!-- 135° -->
                            <g transform="translate(227.8, 92.2)">
                                <line x1="0" y1="0" x2="8" y2="-4" stroke="#000"
                                    stroke-width="1.5" />
                                <text x="12" y="4" font-family="JetBrains Mono, monospace" font-size="10" font-weight="600"
                                    fill="#71717a">135°</text>
                            </g>

                            <!-- 180° -->
                            <g transform="translate(260, 170)">
                                <line x1="0" y1="0" x2="8" y2="8" stroke="#000"
                                    stroke-width="2" />
                                <text x="8" y="22" font-family="JetBrains Mono, monospace" font-size="11" font-weight="700"
                                    fill="#000">180°</text>
                            </g>

                            <!-- ===== SERVO MOTOR BODY ===== -->
                            <g id="servo-motor" transform="translate(150, 170)">

                                <!-- Shadow -->
                                <ellipse cx="0" cy="22" rx="55" ry="4" fill="#000"
                                    opacity="0.1" />

                                <!-- Mounting Tabs (Left & Right) -->
                                <rect x="-60" y="-8" width="16" height="14" fill="#1a1a1a" stroke="#000"
                                    stroke-width="1.5" />
                                <rect x="44" y="-8" width="16" height="14" fill="#1a1a1a" stroke="#000"
                                    stroke-width="1.5" />

                                <!-- Mounting Holes -->
                                <circle cx="-52" cy="-1" r="2.5" fill="#fff" stroke="#000"
                                    stroke-width="1" />
                                <circle cx="52" cy="-1" r="2.5" fill="#fff" stroke="#000"
                                    stroke-width="1" />

                                <!-- Main Body -->
                                <rect x="-44" y="-22" width="88" height="38" rx="2" fill="#0a0a0a"
                                    stroke="#000" stroke-width="2" />

                                <!-- Body Details (Lines) -->
                                <line x1="-40" y1="-16" x2="40" y2="-16" stroke="#333"
                                    stroke-width="0.5" />
                                <line x1="-40" y1="10" x2="40" y2="10" stroke="#333"
                                    stroke-width="0.5" />

                                <!-- Label -->
                                <text x="0" y="0" text-anchor="middle" font-family="JetBrains Mono, monospace"
                                    font-size="7" font-weight="700" fill="#71717a" letter-spacing="1">SERVO</text>
                                <text x="0" y="7" text-anchor="middle" font-family="JetBrains Mono, monospace"
                                    font-size="5" fill="#52525b">MG996R</text>

                                <!-- Shaft Base (Top) -->
                                <circle cx="28" cy="-22" r="8" fill="#1a1a1a" stroke="#000"
                                    stroke-width="1.5" />
                                <circle cx="28" cy="-22" r="5" fill="#2a2a2a" stroke="#000"
                                    stroke-width="1" />

                                <!-- ===== ROTATING ARM/HORN ===== -->
                                <g id="servo-arm"
                                    style="transform-origin: 28px -22px; transform: rotate(0deg); transition: transform 0.15s ease-out;">
                                    <!-- Arm Base -->
                                    <circle cx="28" cy="-22" r="6" fill="#e4e4e7" stroke="#000"
                                        stroke-width="1.5" />

                                    <!-- Arm Horn (Long part) -->
                                    <rect x="25" y="-70" width="6" height="48" rx="1" fill="#f4f4f5"
                                        stroke="#000" stroke-width="1.5" />

                                    <!-- Arm Holes -->
                                    <circle cx="28" cy="-62" r="1.5" fill="#000" />
                                    <circle cx="28" cy="-52" r="1.5" fill="#000" />
                                    <circle cx="28" cy="-42" r="1.5" fill="#000" />

                                    <!-- Center Screw -->
                                    <circle cx="28" cy="-22" r="2" fill="#000" />
                                    <line x1="26" y1="-22" x2="30" y2="-22" stroke="#fff"
                                        stroke-width="0.5" />
                                </g>

                            </g>

                        </svg>

                        <!-- Angle Display -->
                        <div class="servo-angle-display">
                            <span id="servo-angle-value" class="servo-angle-number">90</span>
                            <span class="servo-angle-unit">°</span>
                        </div>

                        <!-- Preset Buttons -->
                        <div class="servo-presets">
                            <button type="button" class="servo-preset-btn" onclick="setServoAngle(0)">0°</button>
                            <button type="button" class="servo-preset-btn" onclick="setServoAngle(45)">45°</button>
                            <button type="button" class="servo-preset-btn active"
                                onclick="setServoAngle(90)">90°</button>
                            <button type="button" class="servo-preset-btn" onclick="setServoAngle(135)">135°</button>
                            <button type="button" class="servo-preset-btn" onclick="setServoAngle(180)">180°</button>
                        </div>

                        <!-- Fine-tune Slider (Minimalist) -->
                        <div class="servo-fine-tune">
                            <span class="servo-fine-label">FINE TUNE</span>
                            <input id="servo-angle-slider" type="range" min="0" max="180" value="90"
                                step="1" class="bw-slider" style="flex: 1;" />
                        </div>

                    </div>
                </article>

                <!-- LCD -->
                <article class="bw-card bw-col-4">
                    <div class="bw-card-header">
                        <span class="bw-card-title">🖥️ LCD Message</span>
                        <div class="bw-status status-online">
                            <span class="status-dot"></span> READY
                        </div>
                    </div>
                    <form id="lcd-form" class="bw-form">
                        @csrf
                        <input id="lcd-input" type="text" class="bw-input" placeholder="Ketik pesan LCD..."
                            maxlength="100">
                        <button type="submit" class="bw-btn">Kirim Pesan</button>
                    </form>
                </article>

            </div>
        </section>

        <!-- =========================================
                DEVICE TABLE
                ========================================= -->
        <section class="bw-table-container">
            <div class="bw-table-header">
                <div>
                    <h2 class="bw-table-title">Device Connected</h2>
                    <p class="bw-table-subtitle">Monitoring device yang terhubung melalui MQTT broker</p>
                </div>
                <div id="mqtt-status" class="bw-status status-offline"
                    style="border: 1px solid var(--bw-border); padding: 0.5rem 1rem; background: var(--bw-bg);">
                    <span class="status-dot"></span> MQTT DISCONNECTED
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="bw-table">
                    <thead>
                        <tr>
                            <th>Device ID</th>
                            <th>Status</th>
                            <th>Topic</th>
                            <th>Last Activity</th>
                        </tr>
                    </thead>
                    <tbody id="device-table-body">
                        <tr>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bw-table-footer">
                <div>
                    <p class="bw-footer-label">Last Device Activity</p>
                    <span id="last-activity" class="bw-footer-value">Belum ada device yang terhubung</span>
                </div>
                <div id="footer-status" class="bw-status status-offline">
                    MQTT DISCONNECTED
                </div>
            </div>
        </section>



    </div>

@endsection

@push('scripts')
    <script>
        /*
                    =========================================
                    LCD FORM HANDLER - NEW FEATURE
                    =========================================
                    */
        document.addEventListener('DOMContentLoaded', function() {
            // ================================
            // SERVO SLIDER (0–180) - new logic
            // ================================
            const servoArm = document.getElementById('servo-arm');
            const servoSlider = document.getElementById('servo-angle-slider');
            const servoValueDisplay = document.getElementById('servo-angle-value');
            const servoArcProgress = document.getElementById('servo-arc-progress');
            const presetButtons = document.querySelectorAll('.servo-preset-btn');

            let currentAngle = 90;
            let isDragging = false;

            // Convert servo angle (0-180) to SVG rotation
            // 0° → arm points left (-90° rotation)
            // 90° → arm points up (0° rotation)
            // 180° → arm points right (90° rotation)
            function angleToRotation(angle) {
                return angle - 90;
            }

            // Update arc path based on angle
            function updateArc(angle) {
                const centerX = 150;
                const centerY = 170;
                const radius = 110;

                // Start point (0°)
                const startX = 40;
                const startY = 170;

                // Calculate end point based on angle
                const angleRad = (angle * Math.PI) / 180;
                const endX = centerX - radius * Math.cos(angleRad);
                const endY = centerY - radius * Math.sin(angleRad);

                // Determine if arc should be large (> 180° would be large, but we max at 180°)
                const largeArcFlag = angle > 180 ? 1 : 0;

                const path = `M ${startX} ${startY} A ${radius} ${radius} 0 ${largeArcFlag} 1 ${endX} ${endY}`;
                servoArcProgress.setAttribute('d', path);
            }

            // Update all servo visuals
            function updateServo(angle) {
                angle = Math.max(0, Math.min(180, Math.round(angle)));
                currentAngle = angle;

                // Update arm rotation
                const rotation = angleToRotation(angle);
                servoArm.style.transform = `rotate(${rotation}deg)`;

                // Update display
                servoValueDisplay.textContent = angle;

                // Update slider
                servoSlider.value = angle;

                // Update arc
                updateArc(angle);

                // Update preset buttons active state
                presetButtons.forEach(btn => {
                    const btnAngle = parseInt(btn.textContent);
                    btn.classList.toggle('active', btnAngle === angle);
                });
            }

            // Set angle from preset button
            function setServoAngle(angle) {
                updateServo(angle);
            }

            // Slider input
            servoSlider.addEventListener('input', (e) => {
                updateServo(parseInt(e.target.value));
            });

            // ===== DRAG INTERACTION ON SERVO ARM =====
            const svgElement = document.querySelector('.servo-arc-scale');

            function getAngleFromMouse(e) {
                const rect = svgElement.getBoundingClientRect();
                const svgWidth = rect.width;
                const svgHeight = rect.height;

                // Convert mouse position to SVG coordinates (0-300, 0-200)
                const x = ((e.clientX - rect.left) / svgWidth) * 300;
                const y = ((e.clientY - rect.top) / svgHeight) * 200;

                // Center of servo shaft (in SVG coordinates)
                const centerX = 178; // 150 + 28
                const centerY = 148; // 170 - 22

                // Calculate angle from center
                const dx = x - centerX;
                const dy = centerY - y; // Invert Y because SVG Y goes down

                let angle = Math.atan2(dy, dx) * (180 / Math.PI);

                // Convert to 0-180 range (from -180 to 0 in atan2)
                // atan2 returns: left=180°, up=90°, right=0°
                // We need: left=180°, up=90°, right=0° (already correct!)
                // But we need to flip: left=0°, up=90°, right=180°
                angle = 180 - angle;

                // Clamp to 0-180
                return Math.max(0, Math.min(180, angle));
            }

            svgElement.addEventListener('mousedown', (e) => {
                isDragging = true;
                updateServo(getAngleFromMouse(e));
            });

            document.addEventListener('mousemove', (e) => {
                if (isDragging) {
                    updateServo(getAngleFromMouse(e));
                }
            });

            document.addEventListener('mouseup', () => {
                isDragging = false;
            });

            // Touch support
            svgElement.addEventListener('touchstart', (e) => {
                isDragging = true;
                updateServo(getAngleFromMouse(e.touches[0]));
                e.preventDefault();
            });

            document.addEventListener('touchmove', (e) => {
                if (isDragging) {
                    updateServo(getAngleFromMouse(e.touches[0]));
                }
            });

            document.addEventListener('touchend', () => {
                isDragging = false;
            });

            // Initialize
            updateServo(90);

            // ================================
            // LCD existing handler
            // ================================

            const lcdForm = document.getElementById('lcd-form');
            const lcdInput = document.getElementById('lcd-input');

            if (lcdForm && lcdInput) {
                lcdForm.addEventListener('submit', async (e) => {

                    e.preventDefault();

                    const message = lcdInput.value.trim();
                    if (!message) return;

                    // Disable button saat loading
                    const submitBtn = lcdForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Mengirim...';

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                        if (!csrfToken) {
                            throw new Error('CSRF token not found');
                        }

                        const response = await fetch('/lcd/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                message: message
                            })
                        });

                        const result = await response.json();

                        if (response.ok) {
                            lcdInput.value = '';
                            console.log('LCD SENT:', result.message);
                            alert('Message berhasil dikirim ke LCD 🚀');
                        } else {
                            alert(result.message || 'Gagal kirim message LCD');
                        }

                    } catch (error) {
                        console.error('LCD Error:', error);
                        alert('Error koneksi ke server');
                    } finally {
                        // Kembalikan button ke state semula
                        const submitBtn = lcdForm.querySelector('button[type="submit"]');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Kirim';
                    }
                });
            }
        });

        /*
        =========================================
        FETCH REALTIME DATA - EXISTING FEATURE
        =========================================
        */
        async function fetchRealtimeData() {
            try {
                const response = await fetch('/dashboard/realtime');
                const data = await response.json();


                /* TEMPERATURE */
                const temperature = data.temperature;
                const temperatureValue = document.getElementById('temperature-value');
                const temperatureStatus = document.getElementById('temperature-status');

                if (temperature) {
                    temperatureValue.innerText = temperature.data;
                    temperatureStatus.innerHTML = `<span class="status-dot"></span> ONLINE`;
                    temperatureStatus.classList.remove('status-offline');
                    temperatureStatus.classList.add('status-online');
                } else {
                    temperatureValue.innerText = '-';
                }

                /* HUMIDITY */
                const humidity = data.humidity;
                const humidityValue = document.getElementById('humidity-value');
                const humidityStatus = document.getElementById('humidity-status');

                if (humidity) {
                    humidityValue.innerText = humidity.data;
                    humidityStatus.innerHTML = `<span class="status-dot"></span> ONLINE`;
                    humidityStatus.classList.remove('status-offline');
                    humidityStatus.classList.add('status-online');
                } else {
                    humidityValue.innerText = '-';
                }

                /*
                =========================================
                MQTT STATUS
                =========================================
                */

                const mqttStatus =
                    document.getElementById('mqtt-status');

                const footerStatus =
                    document.getElementById('footer-status');

                const hasOnlineDevice =
                    data.devices.some(
                        device => device.status === 'online'
                    );

                if (hasOnlineDevice) {

                    mqttStatus.innerHTML = `
                        <span class="status-dot"></span>
                        MQTT CONNECTED
                    `;

                    footerStatus.innerHTML = `
                        MQTT CONNECTED
                    `;

                    mqttStatus.classList.remove(
                        'device-status-offline'
                    );

                    mqttStatus.classList.add(
                        'device-status-online'
                    );

                    footerStatus.classList.remove(
                        'device-status-offline'
                    );

                    footerStatus.classList.add(
                        'device-status-online'
                    );

                } else {

                    mqttStatus.innerHTML = `
                        <span class="status-dot"></span>
                        MQTT DISCONNECTED
                    `;

                    footerStatus.innerHTML = `
                        MQTT DISCONNECTED
                    `;

                    mqttStatus.classList.remove(
                        'device-status-online'
                    );

                    mqttStatus.classList.add(
                        'device-status-offline'
                    );

                    footerStatus.classList.remove(
                        'device-status-online'
                    );

                    footerStatus.classList.add(
                        'device-status-offline'
                    );

                }

                /* DEVICE TABLE */
                const tableBody = document.getElementById('device-table-body');
                tableBody.innerHTML = '';

                if (!data.devices || data.devices.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td class="table-cell">-</td>
                            <td class="table-cell">-</td>
                            <td class="table-cell">-</td>
                            <td class="table-cell">-</td>
                        </tr>
                    `;
                    return;
                }

                data.devices.forEach(device => {
                    tableBody.innerHTML += `
                        <tr>
                            <td class="table-cell">
                                <span class="label-md">${device.serial_number}</span>
                            </td>
                            <td class="table-cell">
                                <div class="device-status-badge ${device.status === 'online' ? 'device-status-online' : 'device-status-offline'}">
                                    <span class="status-dot"></span>
                                    ${device.status.toUpperCase()}
                                </div>
                            </td>
                            <td class="table-cell">${device.topic ?? '-'}</td>
                            <td class="table-cell">${device.updated_at}</td>
                        </tr>
                    `;
                });

                /* LAST ACTIVITY */
                const lastActivity = document.getElementById('last-activity');
                if (data.devices && data.devices.length > 0) {
                    const latestDevice = data.devices[0];
                    lastActivity.innerText = `${latestDevice.serial_number} terakhir aktif`;
                }

            } catch (error) {
                console.error('Fetch Error:', error);
            }
        }

        /*
        =========================================
        AUTO REFRESH - EXISTING FEATURE
        =========================================
        */
        fetchRealtimeData();
        setInterval(fetchRealtimeData, 1000);
    </script>
@endpush
