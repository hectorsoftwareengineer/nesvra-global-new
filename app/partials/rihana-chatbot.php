<?php
/**
 * Rihana AI Assistant Panel (app/partials/rihana-chatbot.php)
 *
 * Frosted aurora chat interface adapted from Celebuild's chatbot design,
 * styled with NESVRA's Royal/Electric/Orange brand gradient and tailored for
 * public landing pages + all 6 workspace dashboards.
 */

$rihanaAppPrefix = $rihanaAppPrefix ?? '';
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

<style>
#rihana-widget {
  --nv-royal: #081F5C;
  --nv-blue: #2563FF;
  --nv-orange: #FF8A00;
  --nv-dark: #121111;
  --nv-grad: linear-gradient(135deg, #2563FF 0%, #081F5C 58%, #FF8A00 100%);
  --nv-grad-soft: linear-gradient(135deg, rgba(37, 99, 255, 0.12) 0%, rgba(255, 138, 0, 0.14) 100%);
  position: fixed;
  z-index: 2147482100;
  font-family: "Figtree", system-ui, -apple-system, sans-serif;
  -webkit-font-smoothing: antialiased;
}
#rihana-widget *, #rihana-widget *::before, #rihana-widget *::after {
  box-sizing: border-box;
}
#rihana-widget [hidden] {
  display: none !important;
}

#rihana-panel {
  position: fixed;
  inset: 8px;
  height: calc(100dvh - 16px);
  border-radius: 28px;
  background: rgba(255, 255, 255, 0.96);
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
  border: 1px solid rgba(255, 255, 255, 0.95);
  box-shadow: 0 28px 70px -14px rgba(8, 31, 92, 0.28), 0 12px 32px -12px rgba(37, 99, 255, 0.16);
  display: flex;
  flex-direction: column;
  padding: 10px;
  overflow: hidden;
  color: #121111;
}
@media (min-width: 640px) {
  #rihana-panel {
    inset: auto;
    bottom: 116px;
    right: 24px;
    width: 410px;
    height: min(640px, calc(100dvh - 140px));
    border-radius: 30px;
    padding: 12px;
  }
}

@keyframes rhPanelIn {
  from { opacity: 0; transform: translateY(16px) scale(0.97); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
#rihana-panel.is-open {
  animation: rhPanelIn 0.26s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.rh-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 6px 10px 10px;
  flex-shrink: 0;
}
.rh-head-left {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
}
.rh-avatar {
  position: relative;
  width: 36px;
  height: 36px;
  border-radius: 9999px;
  background: var(--nv-grad);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(37, 99, 255, 0.28);
}
.rh-avatar-dot {
  position: absolute;
  right: -2px;
  bottom: -2px;
  width: 11px;
  height: 11px;
  border-radius: 9999px;
  background: #10B981;
  border: 2px solid #fff;
}
.rh-title-wrap {
  min-width: 0;
}
.rh-name {
  margin: 0;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: -0.01em;
  color: #081F5C;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.rh-status {
  margin: 0;
  font-size: 11px;
  color: #64748B;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.rh-head-right {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
}
.rh-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 9999px;
  background: var(--nv-grad-soft);
  border: 1px solid rgba(37, 99, 255, 0.22);
  font-size: 10.5px;
  font-weight: 600;
  color: #081F5C;
}
.rh-icon-btn {
  width: 28px;
  height: 28px;
  border-radius: 9999px;
  border: 0;
  background: transparent;
  color: #64748B;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background-color 0.15s, color 0.15s;
}
.rh-icon-btn:hover {
  background: #F1F5F9;
  color: #081F5C;
}

.rh-banner {
  margin: 0 6px 8px;
  padding: 8px 12px;
  border-radius: 12px;
  background: #EEF4FF;
  border: 1px solid rgba(37, 99, 255, 0.22);
  font-size: 11px;
  color: #081F5C;
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
}

.rh-aurora-canvas {
  position: relative;
  flex: 1;
  min-height: 0;
  border-radius: 22px;
  border: 1px solid rgba(255, 255, 255, 0.9);
  box-shadow: inset 0 2px 6px rgba(8, 31, 92, 0.04);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background:
    radial-gradient(115% 80% at 12% 14%, rgba(37, 99, 255, 0.16) 0%, rgba(37, 99, 255, 0) 55%),
    radial-gradient(100% 85% at 92% 18%, rgba(255, 138, 0, 0.18) 0%, rgba(255, 138, 0, 0) 56%),
    radial-gradient(95% 85% at 80% 90%, rgba(219, 234, 254, 0.85) 0%, rgba(219, 234, 254, 0) 60%),
    radial-gradient(85% 75% at 14% 88%, rgba(255, 237, 213, 0.65) 0%, rgba(255, 237, 213, 0) 58%),
    linear-gradient(180deg, #FBFDFF 0%, #F4F7FC 100%);
}

.rh-scroll::-webkit-scrollbar { width: 4px; }
.rh-scroll::-webkit-scrollbar-track { background: transparent; }
.rh-scroll::-webkit-scrollbar-thumb { background: rgba(8, 31, 92, 0.15); border-radius: 9999px; }

.rh-welcome {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 20px 22px;
  overflow-y: auto;
}
.rh-eyebrow {
  margin: 0;
  font-family: "Geist Mono", ui-monospace, monospace;
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  color: #64748B;
}
.rh-welcome-body {
  margin: auto 0;
  padding: 16px 0;
}
.rh-serif-display {
  margin: 0 0 22px;
  font-family: "Instrument Serif", Georgia, serif;
  font-size: 38px;
  line-height: 1.03;
  letter-spacing: -0.02em;
  color: #081F5C;
  font-weight: 400;
}
.rh-serif-accent {
  font-style: italic;
  background: linear-gradient(135deg, #2563FF 0%, #FF8A00 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  text-decoration: underline;
  text-decoration-color: #FF8A00;
  text-decoration-thickness: 3px;
  text-underline-offset: 4px;
}

.rh-pills-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 10px;
}
@media (min-width: 420px) {
  .rh-pills-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
.rh-prompt-pill {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 13px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.88);
  backdrop-filter: blur(10px);
  border: 1px solid #fff;
  box-shadow: 0 4px 14px rgba(8, 31, 92, 0.05);
  text-align: left;
  cursor: pointer;
  transition: transform 0.15s, box-shadow 0.15s, background-color 0.15s;
}
.rh-prompt-pill:hover {
  background: #fff;
  transform: translateY(-1px);
  box-shadow: 0 8px 20px rgba(37, 99, 255, 0.1);
}
.rh-pill-ico {
  width: 26px;
  height: 26px;
  border-radius: 8px;
  background: var(--nv-grad-soft);
  border: 1px solid rgba(37, 99, 255, 0.2);
  color: #081F5C;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.rh-pill-txt {
  font-size: 12px;
  font-weight: 600;
  color: #121111;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.rh-safety-note {
  font-size: 10.5px;
  color: #64748B;
  line-height: 1.4;
  margin: 0;
}

.rh-log {
  flex: 1;
  overflow-y: auto;
  padding: 14px 16px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.rh-msg-wrap {
  display: flex;
  flex-direction: column;
}
.rh-msg-wrap.is-you { align-items: flex-end; }
.rh-msg-wrap.is-them { align-items: flex-start; }

.rh-who-line {
  margin: 0 0 4px;
  padding: 0 4px;
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #64748B;
}
.rh-bubble-you {
  max-width: 85%;
  border-radius: 18px 18px 4px 18px;
  background: linear-gradient(135deg, #081F5C 0%, #1D4ED8 100%);
  color: #fff;
  padding: 10px 14px;
  font-size: 13px;
  line-height: 1.5;
  box-shadow: 0 4px 14px rgba(8, 31, 92, 0.18);
}
.rh-bubble-them {
  max-width: 90%;
  border-radius: 18px 18px 18px 4px;
  background: rgba(255, 255, 255, 0.94);
  backdrop-filter: blur(8px);
  border: 1px solid #fff;
  color: #121111;
  padding: 10px 14px;
  font-size: 13px;
  line-height: 1.5;
  box-shadow: 0 4px 16px rgba(8, 31, 92, 0.06);
}
.rh-card {
  margin-top: 10px;
  border-radius: 12px;
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  padding: 10px;
  font-size: 12px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.rh-card-head {
  font-family: "Geist Mono", ui-monospace, monospace;
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: #64748B;
}
.rh-card-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.rh-card-row span { color: #475569; }
.rh-card-row b { font-weight: 600; color: #081F5C; }

.rh-plan-list {
  margin-top: 10px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.rh-plan-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 9px 11px;
  border-radius: 12px;
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  text-decoration: none;
  color: #121111;
  transition: border-color 0.15s, background-color 0.15s, transform 0.15s;
}
.rh-plan-item:hover {
  background: #EEF4FF;
  border-color: rgba(37, 99, 255, 0.35);
  transform: translateY(-1px);
}
.rh-plan-meta {
  min-width: 0;
}
.rh-plan-cat {
  display: block;
  font-family: "Geist Mono", ui-monospace, monospace;
  font-size: 9.5px;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #2563FF;
}
.rh-plan-title {
  display: block;
  font-size: 12.5px;
  font-weight: 600;
  color: #081F5C;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.rh-plan-sub {
  display: block;
  font-size: 11px;
  color: #64748B;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.rh-plan-price {
  flex-shrink: 0;
  font-family: "Geist Mono", ui-monospace, monospace;
  font-size: 11.5px;
  font-weight: 600;
  color: #081F5C;
  background: #fff;
  border: 1px solid #E2E8F0;
  padding: 4px 8px;
  border-radius: 9999px;
}

.rh-actions {
  margin-top: 10px;
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}
.rh-action-btn {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 6px 12px;
  border-radius: 9999px;
  background: #EEF4FF;
  border: 1px solid rgba(37, 99, 255, 0.25);
  color: #081F5C;
  font-size: 11px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: background-color 0.15s, color 0.15s;
}
.rh-action-btn:hover {
  background: #2563FF;
  color: #fff;
  border-color: #2563FF;
}
.rh-time {
  margin: 4px 0 0;
  padding: 0 4px;
  font-size: 10px;
  color: #94A3B8;
}

.rh-typing-wrap {
  display: flex;
  align-items: flex-start;
}
.rh-typing-box {
  border-radius: 18px 18px 18px 4px;
  background: rgba(255, 255, 255, 0.92);
  border: 1px solid #fff;
  padding: 11px 14px;
  box-shadow: 0 2px 10px rgba(8, 31, 92, 0.06);
  display: flex;
  align-items: center;
  gap: 4px;
}
@keyframes rhDotBounce {
  0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
  40% { transform: translateY(-4px); opacity: 1; }
}
.rh-typing-dot {
  width: 6px;
  height: 6px;
  border-radius: 9999px;
  background: #2563FF;
  animation: rhDotBounce 1.2s infinite ease-in-out;
}
.rh-typing-dot:nth-child(2) { animation-delay: 0.15s; background: #081F5C; }
.rh-typing-dot:nth-child(3) { animation-delay: 0.3s; background: #FF8A00; }

.rh-quick {
  padding: 0 14px 8px;
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  flex-shrink: 0;
}
.rh-quick-btn {
  padding: 6px 12px;
  border-radius: 9999px;
  background: rgba(255, 255, 255, 0.9);
  border: 1px solid rgba(8, 31, 92, 0.1);
  font-size: 11px;
  font-weight: 500;
  color: #081F5C;
  box-shadow: 0 2px 6px rgba(8, 31, 92, 0.04);
  cursor: pointer;
  transition: background-color 0.15s, border-color 0.15s;
}
.rh-quick-btn:hover {
  background: #fff;
  border-color: #2563FF;
}

.rh-plus-menu {
  position: absolute;
  bottom: 72px;
  left: 14px;
  z-index: 20;
  width: 200px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.97);
  backdrop-filter: blur(14px);
  border: 1px solid #E2E8F0;
  box-shadow: 0 14px 32px rgba(8, 31, 92, 0.14);
  padding: 6px;
  font-size: 12px;
}
.rh-plus-item {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 8px 10px;
  border-radius: 10px;
  border: 0;
  background: transparent;
  color: #121111;
  text-align: left;
  cursor: pointer;
  font-size: 12px;
  font-weight: 500;
  transition: background-color 0.15s;
}
.rh-plus-item:hover { background: #F1F5F9; }

.rh-input-outer {
  padding: 6px 12px 12px;
  flex-shrink: 0;
}
.rh-form {
  display: flex;
  align-items: center;
  gap: 6px;
  border-radius: 9999px;
  background: rgba(255, 255, 255, 0.96);
  border: 1px solid #fff;
  box-shadow: 0 8px 28px rgba(8, 31, 92, 0.09);
  padding: 6px 6px 6px 8px;
}
.rh-bar-btn {
  width: 32px;
  height: 32px;
  border-radius: 9999px;
  border: 0;
  background: transparent;
  color: #64748B;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  cursor: pointer;
  transition: background-color 0.15s, color 0.15s;
}
.rh-bar-btn:hover {
  background: #F1F5F9;
  color: #081F5C;
}
.rh-input {
  flex: 1;
  min-width: 0;
  border: 0;
  background: transparent;
  font-size: 13px;
  color: #121111;
  outline: none;
  padding: 6px 2px;
  font-family: inherit;
}
.rh-input::placeholder { color: #94A3B8; }
.rh-submit {
  width: 36px;
  height: 36px;
  border-radius: 9999px;
  border: 0;
  background: var(--nv-grad);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  cursor: pointer;
  box-shadow: 0 6px 18px rgba(37, 99, 255, 0.35);
  transition: transform 0.15s, opacity 0.15s;
}
.rh-submit:hover { opacity: 0.94; }
.rh-submit:active { transform: scale(0.94); }

.rh-rate-row {
  margin-top: 8px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.rh-rate-btn {
  width: 32px;
  height: 32px;
  border-radius: 9999px;
  border: 0;
  background: #F1F5F9;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: transform 0.15s, background-color 0.15s;
}
.rh-rate-btn:hover {
  transform: scale(1.12);
  background: #EEF4FF;
}
@keyframes rhPulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.45; }
}
.rh-mic-live {
  color: #EF4444;
  animation: rhPulse 1s infinite;
}
</style>

<div id="rihana-widget" data-app-prefix="<?= htmlspecialchars($rihanaAppPrefix, ENT_QUOTES, 'UTF-8') ?>">
  <section
    id="rihana-panel"
    role="dialog"
    aria-label="Rihana Assistant"
    hidden
  >
    <!-- Top Header -->
    <header class="rh-head">
      <div class="rh-head-left">
        <div class="rh-avatar" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/>
          </svg>
          <span class="rh-avatar-dot"></span>
        </div>
        <div class="rh-title-wrap">
          <p id="rihana-name" class="rh-name">RIHANA</p>
          <p id="rihana-status" class="rh-status">NESVRA assistant · Live support on request</p>
        </div>
      </div>

      <div class="rh-head-right">
        <span class="rh-badge">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="#FF8A00" aria-hidden="true">
            <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/>
          </svg>
          <span>Ask Rihana</span>
        </span>
        <button id="rihana-sound" type="button" class="rh-icon-btn" aria-label="Toggle notification sound" title="Toggle sound">
          <svg id="rihana-sound-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
          </svg>
        </button>
        <button id="rihana-close" type="button" class="rh-icon-btn" aria-label="Close chat">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <path d="M18 6L6 18M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Handoff Banner -->
    <div id="rihana-banner" hidden class="rh-banner">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
      </svg>
      <span id="rihana-banner-text">Connecting you to a specialist with your chat history.</span>
    </div>

    <!-- Main Aurora Card Container -->
    <div class="rh-aurora-canvas">

      <!-- Welcome Screen -->
      <div id="rihana-welcome" class="rh-welcome rh-scroll">
        <div>
          <p id="rihana-eyebrow" class="rh-eyebrow">NESVRA GLOBAL ASSISTANT</p>
        </div>

        <div class="rh-welcome-body">
          <h2 class="rh-serif-display">
            How can I help you<br>
            <span class="rh-serif-accent">today?</span>
          </h2>

          <div id="rihana-pills-grid" class="rh-pills-grid">
            <button type="button" data-prompt="Find an eSIM plan for travel" class="rh-prompt-pill">
              <span class="rh-pill-ico">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
              </span>
              <span class="rh-pill-txt">eSIM for travel</span>
            </button>

            <button type="button" data-prompt="Send airtime or mobile data" class="rh-prompt-pill">
              <span class="rh-pill-ico">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
              </span>
              <span class="rh-pill-txt">Send airtime &amp; data</span>
            </button>

            <button type="button" data-prompt="Where is my order?" class="rh-prompt-pill">
              <span class="rh-pill-ico">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
              </span>
              <span class="rh-pill-txt">Track an order</span>
            </button>

            <button type="button" data-prompt="Talk to a person" class="rh-prompt-pill">
              <span class="rh-pill-ico">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <span class="rh-pill-txt">Talk to a person</span>
            </button>
          </div>
        </div>

        <p class="rh-safety-note">
          Never share passwords, PINs, or full card numbers. Rihana never makes purchases for you.
        </p>
      </div>

      <!-- Active Chat Log -->
      <div id="rihana-log" class="rh-log rh-scroll" hidden></div>

      <!-- Quick Reply Chips -->
      <div id="rihana-quick" class="rh-quick" hidden></div>

      <!-- Plus Menu Popover -->
      <div id="rihana-plus-menu" hidden class="rh-plus-menu">
        <button type="button" id="rihana-act-attach" class="rh-plus-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
          <span>Attach a screenshot</span>
        </button>
        <button type="button" id="rihana-act-human" class="rh-plus-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          <span>Talk to a person</span>
        </button>
        <button type="button" id="rihana-act-reset" class="rh-plus-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
          <span>New conversation</span>
        </button>
      </div>
      <input id="rihana-file-input" type="file" accept="image/*,.pdf" hidden />

      <!-- Bottom Floating Pill Input Bar -->
      <div class="rh-input-outer">
        <form id="rihana-form" class="rh-form">
          <button
            id="rihana-plus-btn"
            type="button"
            aria-label="More actions"
            aria-expanded="false"
            class="rh-bar-btn"
          >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
          </button>

          <input
            id="rihana-input"
            type="text"
            maxlength="400"
            autocomplete="off"
            placeholder="Ask Rihana anything..."
            class="rh-input"
          />

          <button
            id="rihana-mic-btn"
            type="button"
            aria-label="Voice input"
            title="Speak your question"
            class="rh-bar-btn"
          >
            <svg id="rihana-mic-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
              <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
              <line x1="12" y1="19" x2="12" y2="23"></line>
              <line x1="8" y1="23" x2="16" y2="23"></line>
            </svg>
          </button>

          <button
            id="rihana-submit"
            type="submit"
            aria-label="Send message"
            class="rh-submit"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="19" x2="12" y2="5"></line>
              <polyline points="5 12 12 5 19 12"></polyline>
            </svg>
          </button>
        </form>
      </div>

    </div>
  </section>
</div>

<script>
(function () {
  'use strict';

  var root = document.getElementById('rihana-widget');
  if (!root) return;

  var bp = root.getAttribute('data-app-prefix') || '';
  var wsId = (document.documentElement.getAttribute('data-workspace') || '').toLowerCase();
  if (!wsId && /\/dashboard\.php/i.test(window.location.pathname)) wsId = 'customer';

  var panel = document.getElementById('rihana-panel');
  var closeBtn = document.getElementById('rihana-close');
  var soundBtn = document.getElementById('rihana-sound');
  var soundIcon = document.getElementById('rihana-sound-icon');
  var banner = document.getElementById('rihana-banner');
  var bannerText = document.getElementById('rihana-banner-text');
  var nameEl = document.getElementById('rihana-name');
  var statusEl = document.getElementById('rihana-status');
  var eyebrowEl = document.getElementById('rihana-eyebrow');
  var pillsGrid = document.getElementById('rihana-pills-grid');
  var welcome = document.getElementById('rihana-welcome');
  var log = document.getElementById('rihana-log');
  var quick = document.getElementById('rihana-quick');
  var form = document.getElementById('rihana-form');
  var input = document.getElementById('rihana-input');
  var plusBtn = document.getElementById('rihana-plus-btn');
  var plusMenu = document.getElementById('rihana-plus-menu');
  var actAttach = document.getElementById('rihana-act-attach');
  var actHuman = document.getElementById('rihana-act-human');
  var actReset = document.getElementById('rihana-act-reset');
  var fileInput = document.getElementById('rihana-file-input');

  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var HISTORY_KEY = 'nv_rihana_history';

  var WS_CONTEXT = {
    customer: {
      eyebrow: 'CUSTOMER WORKSPACE',
      prompts: [
        ['Where is my order or code?', 'Where is my order?'],
        ['Check my wallet balance', 'Check my wallet'],
        ['Install my travel eSIM', 'eSIM setup help'],
        ['Talk to a person', 'Talk to a person']
      ]
    },
    agent: {
      eyebrow: 'AGENT WORKSPACE',
      prompts: [
        ['Top up my agent float', 'Agent float help'],
        ['How do commissions work?', 'Agent commissions'],
        ['Run a bulk airtime sale', 'Bulk recharge help'],
        ['Talk to a person', 'Talk to a person']
      ]
    },
    merchant: {
      eyebrow: 'MERCHANT WORKSPACE',
      prompts: [
        ['Create a payment link', 'Payment links help'],
        ['Check settlement schedule', 'Merchant settlements'],
        ['Manage my API webhooks', 'Developer webhooks'],
        ['Talk to a person', 'Talk to a person']
      ]
    },
    corporate: {
      eyebrow: 'CORPORATE WORKSPACE',
      prompts: [
        ['Set department budgets', 'Corporate budgets'],
        ['Approve pending requests', 'Corporate approvals'],
        ['Download tax invoices', 'Corporate invoices'],
        ['Talk to a person', 'Talk to a person']
      ]
    },
    developer: {
      eyebrow: 'DEVELOPER WORKSPACE',
      prompts: [
        ['Get my API keys', 'API keys help'],
        ['Test sandbox webhooks', 'Developer webhooks'],
        ['Go live in production', 'Production checklist'],
        ['Talk to a person', 'Talk to a person']
      ]
    },
    partner: {
      eyebrow: 'PARTNER WORKSPACE',
      prompts: [
        ['Check application status', 'Partner application'],
        ['Enabled platform modules', 'Partner modules'],
        ['Contact partner desk', 'Talk to a person'],
        ['Browse marketplace', 'Explore marketplace']
      ]
    }
  };

  if (wsId && WS_CONTEXT[wsId]) {
    var ctx = WS_CONTEXT[wsId];
    if (eyebrowEl) eyebrowEl.textContent = ctx.eyebrow;
    if (pillsGrid) {
      var btns = pillsGrid.querySelectorAll('.rh-prompt-pill');
      ctx.prompts.forEach(function (item, idx) {
        if (!btns[idx]) return;
        btns[idx].setAttribute('data-prompt', item[1]);
        var txt = btns[idx].querySelector('.rh-pill-txt');
        if (txt) txt.textContent = item[0];
      });
    }
  }

  var LINKS = {
    marketplace: bp + 'marketplace',
    esim: bp + 'esim',
    esimSetup: bp + 'esim-setup',
    airtime: bp + 'airtime',
    data: bp + 'mobile-data',
    giftCards: bp + 'gift-cards',
    gaming: bp + 'gaming',
    software: bp + 'software',
    travel: bp + 'travel',
    bills: bp + 'bills',
    track: bp + 'track-order',
    help: bp + 'help',
    faqs: bp + 'faqs',
    contact: bp + 'contact',
    developers: bp + 'developers',
    business: bp + 'business',
    legal: bp + 'legal',
    wallet: wsId ? './?page=wallet' : bp + 'dashboard/index?page=wallet',
    orders: wsId ? './?page=orders' : bp + 'dashboard/index?page=orders'
  };

  var S = {
    open: false,
    sound: true,
    human: false,
    misses: 0,
    rated: false,
    recording: false,
    transcript: []
  };

  function esc(t) {
    return String(t).replace(/[&<>"]/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
    });
  }

  function mask(t) {
    return String(t).replace(/\d{5,}/g, function (m) {
      return m.slice(0, 2) + '*'.repeat(Math.max(0, m.length - 4)) + m.slice(-2);
    });
  }

  function timeStr() {
    var d = new Date();
    return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
  }

  function persist() {
    try {
      sessionStorage.setItem(HISTORY_KEY, JSON.stringify(S.transcript.slice(-40)));
    } catch (e) {}
  }

  function ensureChatMode() {
    if (!welcome.hidden) {
      welcome.hidden = true;
      log.hidden = false;
      quick.hidden = false;
    }
  }

  function ping() {
    if (!S.sound) return;
    try {
      var Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return;
      var ctx = new Ctx();
      var o = ctx.createOscillator();
      var g = ctx.createGain();
      o.connect(g);
      g.connect(ctx.destination);
      o.frequency.value = 660;
      o.type = 'sine';
      g.gain.setValueAtTime(0.0001, ctx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.04, ctx.currentTime + 0.02);
      g.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.25);
      o.start();
      o.stop(ctx.currentTime + 0.27);
      setTimeout(function () { ctx.close(); }, 450);
    } catch (e) {}
  }

  function bubble(who, opts, skipStore) {
    opts = opts || {};
    ensureChatMode();

    var wrap = document.createElement('div');
    wrap.className = 'rh-msg-wrap ' + (who === 'you' ? 'is-you' : 'is-them');

    if (opts.whoLine) {
      var wl = document.createElement('p');
      wl.className = 'rh-who-line';
      wl.textContent = opts.whoLine;
      wrap.appendChild(wl);
    }

    var b = document.createElement('div');
    b.className = who === 'you' ? 'rh-bubble-you' : 'rh-bubble-them';

    if (opts.html) {
      b.innerHTML = opts.html;
    } else {
      b.innerHTML = esc(opts.text || '').replace(/\n\n/g, '<br><br>').replace(/\n/g, '<br>');
    }

    if (opts.card) {
      var c = document.createElement('div');
      c.className = 'rh-card';
      c.innerHTML = '<div class="rh-card-head">' + esc(opts.card.head) + '</div>' +
        opts.card.rows.map(function (r) {
          return '<div class="rh-card-row"><span>' + esc(r[0]) + '</span><b>' + esc(r[1]) + '</b></div>';
        }).join('');
      b.appendChild(c);
    }

    if (opts.plans && opts.plans.length) {
      var pl = document.createElement('div');
      pl.className = 'rh-plan-list';
      opts.plans.forEach(function (item) {
        var row = document.createElement('a');
        row.className = 'rh-plan-item';
        row.href = bp + item.href;
        row.innerHTML =
          '<span class="rh-plan-meta">' +
            '<span class="rh-plan-cat">' + esc(item.category || 'Plan') + '</span>' +
            '<span class="rh-plan-title">' + esc(item.title || '') + '</span>' +
            '<span class="rh-plan-sub">' + esc(item.subtitle || '') + '</span>' +
          '</span>' +
          '<span class="rh-plan-price">' + esc(item.price || 'View') + '</span>';
        pl.appendChild(row);
      });
      b.appendChild(pl);
    }

    if (opts.actions && opts.actions.length) {
      var a = document.createElement('div');
      a.className = 'rh-actions';
      opts.actions.forEach(function (act) {
        var el = document.createElement(act.href ? 'a' : 'button');
        if (act.href) {
          el.href = act.href;
        } else {
          el.type = 'button';
        }
        el.className = 'rh-action-btn';
        el.textContent = act.label;
        if (act.act === 'handoff') {
          el.addEventListener('click', function (e) {
            e.preventDefault();
            handoff('user requested human support');
          });
        }
        a.appendChild(el);
      });
      b.appendChild(a);
    }

    wrap.appendChild(b);

    var meta = document.createElement('p');
    meta.className = 'rh-time';
    meta.textContent = opts.time || timeStr();
    wrap.appendChild(meta);

    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;

    if (!skipStore) {
      S.transcript.push({ who: who, text: opts.text || opts.plain || '', at: meta.textContent });
      persist();
    }
    return wrap;
  }

  function typingIndicator() {
    ensureChatMode();
    var t = document.createElement('div');
    t.className = 'rh-typing-wrap';
    t.innerHTML = '<div class="rh-typing-box">' +
      '<span class="rh-typing-dot"></span>' +
      '<span class="rh-typing-dot"></span>' +
      '<span class="rh-typing-dot"></span>' +
      '</div>';
    log.appendChild(t);
    log.scrollTop = log.scrollHeight;
    return t;
  }

  function setQuick(list) {
    quick.innerHTML = '';
    if (!list || !list.length) {
      quick.hidden = true;
      return;
    }
    quick.hidden = false;
    list.forEach(function (q) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'rh-quick-btn';
      b.textContent = q;
      b.addEventListener('click', function () { say(q); });
      quick.appendChild(b);
    });
  }

  function KNOWLEDGE_STATIC() {
    return [
      {
        match: /\b(fraud|scam|hacked|stolen|suspicious|unauthorised|unauthorized)\b/i,
        act: 'handoff',
        reply: 'This sounds like a security concern, so I am bringing in a specialist right away. Never share your password, PIN, or one-time codes with anyone, including me.'
      },
      {
        match: /\b(human|agent|person|representative|someone real|talk to staff|support team|specialist)\b/i,
        act: 'handoff',
        reply: 'Of course. Let me connect you with a member of our support team.'
      },
      {
        match: /are you (a )?(human|real|bot|robot|ai)|who are you/i,
        reply: 'I am Rihana, NESVRA\'s digital assistant. I can search all our live eSIM plans, gift cards, telecom markets, and billers, or pass you to a live specialist whenever you like.',
        quick: ['eSIM for travel', 'Track an order', 'Talk to a person']
      },
      {
        match: /(balance|wallet|how much (money|do i have)|fund wallet|deposit)/i,
        reply: 'I cannot read your account balance directly from chat for your security. Open your Wallet to view multi-currency balances, recent deposits, and limits.',
        actions: [{ label: 'Open Wallet', href: LINKS.wallet }],
        quick: ['Track an order', 'Talk to a person']
      },
      {
        match: /(order|track|where is|status|delivered|not received|qr code|redemption)/i,
        reply: 'Delivered eSIM QR codes, gift card PINs, and top-up receipts appear immediately in Orders & Codes. You can also track any order by reference on our Track Order page.',
        actions: [
          { label: 'Track an order', href: LINKS.track },
          { label: 'View Orders & Codes', href: LINKS.orders }
        ],
        quick: ['eSIM setup help', 'Talk to a person']
      },
      {
        match: /(refund|money back|charged twice|cancel|dispute)/i,
        reply: 'Refund eligibility depends on whether the digital product or eSIM was delivered or redeemed. You can review our refund policy or speak directly with our support team.',
        actions: [
          { label: 'Legal & refund policy', href: LINKS.legal },
          { label: 'Talk to a person', act: 'handoff' }
        ]
      },
      {
        match: /(flight|hotel|travel booking)/i,
        reply: 'You can search and book flights and hotels in local and international currencies from one account.',
        actions: [{ label: 'Flights & hotels', href: LINKS.travel }]
      },
      {
        match: /(api|webhook|developer|sandbox|key|production)/i,
        reply: 'Developers can test endpoints in Sandbox, manage API keys, inspect webhook deliveries, and run the production readiness checklist.',
        actions: [{ label: 'Developer portal', href: LINKS.developers }],
        quick: ['Talk to a person', 'Explore marketplace']
      },
      {
        match: /(commission|bulk|settlement|payment link|corporate|budget|approval|invoice|partner|module)/i,
        reply: 'NESVRA supports Agent, Merchant, Corporate, Developer, and Partner workspaces — each with dedicated float, settlement, approval, and reporting tools.',
        actions: [{ label: 'Business solutions', href: LINKS.business }],
        quick: ['Talk to a person', 'Help Centre']
      },
      {
        match: /^(hello|hi|hey|good morning|good afternoon|good evening)[!.\s]*$/i,
        reply: 'Hello! I\'m Rihana from NESVRA. Ask me about any country\'s eSIM plan, airtime top-up, gift card, gaming voucher, or utility bill — I have live access to our full catalogue.',
        quick: ['eSIM for Europe', 'Nigeria airtime', 'Amazon gift card', 'Talk to a person']
      },
      {
        match: /\b(thanks|thank you|awesome|great|perfect|helpful|cool)\b/i,
        reply: 'You\'re very welcome! Let me know anytime if you need help with a plan, order, or workspace tool.'
      }
    ];
  }

  function handoff(reason) {
    if (S.human) return;
    S.human = true;
    if (banner && bannerText) {
      bannerText.textContent = 'Connecting you to NESVRA Support with your chat context.';
      banner.hidden = false;
    }
    setQuick([]);
    var t = typingIndicator();
    setTimeout(function () {
      t.remove();
      if (nameEl) nameEl.textContent = 'NESVRA Support';
      if (statusEl) statusEl.textContent = 'Live specialist · Ready to help';
      bubble('them', {
        whoLine: 'Support handover',
        text: 'I\'ve attached our conversation so you won\'t have to repeat anything. You can also reach our support desk directly or open a ticket if you need email follow-up.',
        actions: [
          { label: 'Contact support', href: LINKS.contact },
          { label: 'Help Centre', href: LINKS.help }
        ]
      });
      ping();
      if (!S.rated) offerRating();
    }, reduced ? 80 : 900);
    document.dispatchEvent(new CustomEvent('rihana:handoff', { detail: { reason: reason, transcript: S.transcript } }));
  }

  function offerRating() {
    S.rated = true;
    setTimeout(function () {
      var wrap = bubble('them', { text: 'How has this chat been so far?' });
      var b = wrap.querySelector('.rh-bubble-them');
      if (!b) return;
      var r = document.createElement('div');
      r.className = 'rh-rate-row';
      ['\uD83D\uDE41', '\uD83D\uDE10', '\uD83D\uDE42', '\uD83D\uDE0D'].forEach(function (face, i) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'rh-rate-btn';
        btn.textContent = face;
        btn.setAttribute('aria-label', 'Rate ' + (i + 1) + ' out of 4');
        btn.addEventListener('click', function () {
          r.remove();
          bubble('you', { text: face });
          setTimeout(function () {
            bubble('them', { text: 'Thank you for your feedback!' });
          }, 400);
        });
        r.appendChild(btn);
      });
      b.appendChild(r);
    }, 2400);
  }

  function reply(userText) {
    var t = typingIndicator();
    var kb = KNOWLEDGE_STATIC();
    var matched = null;
    for (var i = 0; i < kb.length; i++) {
      if (kb[i].match.test(userText)) {
        matched = kb[i];
        break;
      }
    }

    if (S.human || matched) {
      var delay = reduced ? 60 : 380 + Math.min(userText.length * 5, 420);
      setTimeout(function () {
        t.remove();

        if (S.human) {
          bubble('them', {
            whoLine: 'NESVRA Support',
            text: 'Thanks for sharing that. A specialist has your message — for urgent order or account checks, please use our Contact Support form.',
            actions: [{ label: 'Contact support', href: LINKS.contact }]
          });
          ping();
          return;
        }

        S.misses = 0;
        if (matched.act === 'handoff') {
          bubble('them', { text: matched.reply });
          setQuick([]);
          setTimeout(function () { handoff('requested'); }, 500);
          return;
        }
        bubble('them', {
          text: matched.reply,
          card: matched.card,
          actions: matched.actions
        });
        setQuick(matched.quick || ['eSIM for Europe', 'Nigeria airtime', 'Track an order', 'Talk to a person']);
        ping();
      }, delay);
      return;
    }

    /* Live lookup across all NESVRA plans, gift cards, telecom markets & bills */
    fetch(bp + 'rihana-api.php?q=' + encodeURIComponent(userText), { headers: { 'Accept': 'application/json' } })
      .then(function (res) { return res.ok ? res.json() : null; })
      .then(function (data) {
        t.remove();
        if (data && data.ok && Array.isArray(data.results) && data.results.length) {
          S.misses = 0;
          var more = data.total > data.results.length ? ' (showing top ' + data.results.length + ' of ' + data.total + ' matches)' : '';
          bubble('them', {
            text: 'Here is what I found in our live NESVRA catalogue' + more + '. Tap any option to view full details:',
            plans: data.results,
            actions: [{ label: 'Open Marketplace', href: LINKS.marketplace }]
          });
          setQuick(['eSIM for Europe', 'Amazon gift card', 'Pay electricity bill', 'Talk to a person']);
          ping();
          return;
        }

        S.misses++;
        if (S.misses >= 2) {
          bubble('them', { text: 'I want to make sure you get the exact answer you need. Let me connect you with a person from our team.' });
          setTimeout(function () { handoff('unmatched twice'); }, 500);
          return;
        }

        bubble('them', {
          text: 'I couldn\'t find a matching plan or product for that. Try a country name (like "France eSIM" or "Nigeria airtime"), a brand (like "Amazon" or "Steam"), or browse the Help Centre.',
          actions: [
            { label: 'Open Marketplace', href: LINKS.marketplace },
            { label: 'Help Centre', href: LINKS.help },
            { label: 'Talk to a person', act: 'handoff' }
          ]
        });
        setQuick(['eSIM for Europe', 'Send airtime & data', 'Track an order']);
        ping();
      })
      .catch(function () {
        t.remove();
        bubble('them', {
          text: 'I couldn\'t reach the live catalogue right now. You can browse all products in the Marketplace or reach our support team.',
          actions: [
            { label: 'Open Marketplace', href: LINKS.marketplace },
            { label: 'Talk to a person', act: 'handoff' }
          ]
        });
        ping();
      });
  }

  function say(text) {
    text = mask((text || '').trim());
    if (!text) return;
    bubble('you', { text: text });
    setQuick([]);
    reply(text);
  }

  /* Restore session history if present */
  try {
    var saved = JSON.parse(sessionStorage.getItem(HISTORY_KEY) || '[]');
    if (Array.isArray(saved) && saved.length) {
      S.transcript = saved;
      saved.forEach(function (m) {
        bubble(m.who === 'you' ? 'you' : 'them', { text: m.text || '', time: m.at || '' }, true);
      });
    }
  } catch (e) {}

  /* Voice Input */
  var micBtn = document.getElementById('rihana-mic-btn');
  var micIcon = document.getElementById('rihana-mic-icon');
  var SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
  var activeRec = null;

  function setMicListening(listening) {
    S.recording = listening;
    if (!micBtn || !micIcon) return;
    if (listening) {
      micIcon.classList.add('rh-mic-live');
      micBtn.setAttribute('aria-label', 'Stop voice input');
      input.placeholder = 'Listening... speak now';
    } else {
      micIcon.classList.remove('rh-mic-live');
      micBtn.setAttribute('aria-label', 'Voice input');
      input.placeholder = 'Ask Rihana anything...';
    }
  }

  if (micBtn) {
    micBtn.addEventListener('click', function () {
      if (!SpeechRec) {
        input.placeholder = 'Voice input not supported — type below';
        input.focus();
        return;
      }
      if (S.recording && activeRec) {
        activeRec.stop();
        return;
      }
      try {
        activeRec = new SpeechRec();
        activeRec.lang = 'en-US';
        activeRec.interimResults = true;
        activeRec.maxAlternatives = 1;
        setMicListening(true);
        activeRec.onresult = function (ev) {
          var t = '';
          for (var i = 0; i < ev.results.length; i++) t += ev.results[i][0].transcript;
          input.value = t.trim();
        };
        activeRec.onend = function () { setMicListening(false); input.focus(); };
        activeRec.onerror = function () { setMicListening(false); input.focus(); };
        activeRec.start();
      } catch (err) {
        setMicListening(false);
      }
    });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (S.recording && activeRec) {
      try { activeRec.stop(); } catch (err) {}
    }
    var val = input.value.trim();
    if (!val) { input.focus(); return; }
    say(val);
    input.value = '';
  });

  root.querySelectorAll('.rh-prompt-pill').forEach(function (btn) {
    btn.addEventListener('click', function () {
      say(btn.getAttribute('data-prompt') || btn.textContent);
    });
  });

  plusBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    var isHidden = plusMenu.hidden;
    plusMenu.hidden = !isHidden;
    plusBtn.setAttribute('aria-expanded', String(isHidden));
  });

  document.addEventListener('click', function (e) {
    if (!plusMenu.hidden && !plusMenu.contains(e.target) && e.target !== plusBtn) {
      plusMenu.hidden = true;
      plusBtn.setAttribute('aria-expanded', 'false');
    }
  });

  actAttach.addEventListener('click', function () {
    plusMenu.hidden = true;
    fileInput.click();
  });

  fileInput.addEventListener('change', function () {
    var f = fileInput.files && fileInput.files[0];
    if (!f) return;
    var kb = Math.max(1, Math.round(f.size / 1024));
    bubble('you', {
      plain: 'Attached file: ' + f.name,
      html: '<strong>' + esc(f.name) + '</strong> (' + kb + ' KB)'
    });
    fileInput.value = '';
    setTimeout(function () {
      bubble('them', { text: 'Thanks for sharing that screenshot. Let me bring in a specialist to review it.' });
      if (!S.human) handoff('file attached');
    }, 700);
  });

  actHuman.addEventListener('click', function () {
    plusMenu.hidden = true;
    say('Talk to a person');
  });

  actReset.addEventListener('click', function () {
    plusMenu.hidden = true;
    S.human = false;
    S.misses = 0;
    S.rated = false;
    S.transcript = [];
    persist();
    banner.hidden = true;
    nameEl.textContent = 'RIHANA';
    statusEl.textContent = 'NESVRA assistant · Live support on request';
    log.innerHTML = '';
    log.hidden = true;
    quick.innerHTML = '';
    quick.hidden = true;
    welcome.hidden = false;
  });

  function openPanel() {
    S.open = true;
    panel.hidden = false;
    requestAnimationFrame(function () { panel.classList.add('is-open'); });
    setTimeout(function () { input.focus(); }, 220);
  }

  function closePanel() {
    S.open = false;
    panel.classList.remove('is-open');
    panel.hidden = true;
  }

  function requestClose() {
    if (window.RihanaChat) window.RihanaChat.close();
    else closePanel();
  }

  window.addEventListener('rihana:toggle', function (e) {
    if (e && e.detail && e.detail.open) openPanel();
    else closePanel();
  });

  closeBtn.addEventListener('click', requestClose);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && S.open) requestClose();
  });

  soundBtn.addEventListener('click', function () {
    S.sound = !S.sound;
    soundIcon.style.opacity = S.sound ? '1' : '0.4';
  });

  window.RihanaAI = {
    open: function () { window.RihanaChat ? window.RihanaChat.open() : openPanel(); },
    close: requestClose,
    ask: function (t) {
      window.RihanaChat ? window.RihanaChat.open() : openPanel();
      setTimeout(function () { say(t); }, 300);
    },
    handoff: handoff,
    state: S
  };
})();
</script>
