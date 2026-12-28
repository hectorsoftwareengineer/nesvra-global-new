<?php

declare(strict_types=1);
/**
 * Download Our App Section (app/partials/app-download-section.php)
 * Controlled live by Admin > PWA & App Links via app/data/pwa-config.php.
 * Minimal white centered layout: hero phone-and-hand cropped halfway and
 * blending into soft white clouds, with centered headline and store buttons below.
 */
require_once dirname(__DIR__) . '/data/pwa-config.php';

$nvAppDl = nv_data_pwa_config();
if (empty($nvAppDl['download_section_enabled'])) {
    return;
}

$nvAppDlEsc      = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$nvAppDlEyebrow  = (string) ($nvAppDl['download_eyebrow'] ?? 'Mobile App');
$nvAppDlTitle    = (string) ($nvAppDl['download_title'] ?? 'Download the NESVRA app');
$nvAppDlSubtitle = (string) ($nvAppDl['download_subtitle'] ?? '');
$nvAppDlIos      = trim((string) ($nvAppDl['ios_url'] ?? ''));
$nvAppDlAndroid  = trim((string) ($nvAppDl['android_url'] ?? ''));
$nvAppDlSteps    = [
    ['ri-smartphone-line', 'Choose top-up', 'MTN Nigeria airtime'],
    ['ri-price-tag-3-line', 'See the price', 'Shown before you pay'],
    ['ri-bank-card-line', 'Pay', 'Card or wallet'],
    ['ri-send-plane-line', 'Deliver', 'To the number you chose'],
];
?>
<style>
.nv-appdl {
    position: relative;
    width: 100%;
    padding: 72px 20px 88px;
    background: #ffffff;
    overflow: hidden;
    font-family: var(--font-body, "Figtree", sans-serif);
    color: #081f5c;
    isolation: isolate;
}
/* Airy radial sky whisper behind the upper half of the phone; section stays pure white */
.nv-appdl__whisper {
    position: absolute;
    left: 50%;
    top: 12px;
    transform: translateX(-50%);
    width: min(92vw, 760px);
    height: 400px;
    pointer-events: none;
    z-index: 0;
    background:
        radial-gradient(50% 56% at 50% 42%, rgba(186, 230, 253, 0.34) 0%, rgba(224, 242, 254, 0.14) 48%, rgba(255, 255, 255, 0) 76%),
        radial-gradient(36% 40% at 50% 26%, rgba(59, 130, 246, 0.08) 0%, rgba(255, 255, 255, 0) 72%);
}
.nv-appdl__inner {
    position: relative;
    z-index: 1;
    max-width: 960px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}
/* Half-cropped visual stage centering the hero phone + hand */
.nv-appdl__stage {
    position: relative;
    width: min(100%, 560px);
    height: clamp(270px, 42vw, 375px);
    margin: 0 auto;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}
.nv-appdl__hand {
    position: relative;
    width: clamp(320px, 60vw, 430px);
    aspect-ratio: 620 / 880;
    flex: none;
    transform: translateX(18.3%);
    filter: drop-shadow(0 24px 36px rgba(8, 31, 92, 0.14));
}
.nv-appdl__hand > img {
    display: block;
    width: 100%;
    height: 100%;
    max-width: none;
    user-select: none;
    -webkit-user-drag: none;
}
/* Exact hero-v.php phone screen markup & styling */
.nv-appdl__screen {
    position: absolute;
    left: 10.5%;
    top: 1.5%;
    width: 42.4%;
    height: 65.3%;
    container-type: inline-size;
    border-radius: 13% / 6%;
    overflow: hidden;
    background: radial-gradient(120% 60% at 50% 0%, #12358f, #06133a 62%);
    color: #ffffff;
    text-align: left;
}
.nv-appdl__in {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 3.5cqw 6cqw 5cqw;
}
.nv-appdl__island {
    width: 32cqw;
    height: 9cqw;
    margin: 0 auto;
    border-radius: 99px;
    background: #000000;
}
.nv-appdl__bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 5cqw;
    font-size: 5.2cqw;
    font-weight: 700;
    letter-spacing: 0.02em;
}
.nv-appdl__bar em {
    font-style: normal;
    font-weight: 600;
    font-size: 4.6cqw;
    padding: 1cqw 3cqw;
    border-radius: 99px;
    background: rgba(255, 255, 255, 0.14);
}
.nv-appdl__sum {
    margin-top: 6cqw;
    text-align: center;
}
.nv-appdl__sum small {
    display: block;
    font-size: 5cqw;
    color: #b9c8f2;
}
.nv-appdl__sum b {
    display: block;
    font-size: 15cqw;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #ffffff;
}
.nv-appdl__sum span {
    display: block;
    font-size: 5cqw;
    color: #b9c8f2;
}
.nv-appdl__steps {
    list-style: none;
    margin: 6cqw 0 0;
    padding: 0;
    display: grid;
    gap: 3.4cqw;
}
.nv-appdl__steps li {
    display: flex;
    align-items: center;
    gap: 3.5cqw;
    padding: 3.2cqw 3.5cqw;
    border-radius: 4.5cqw;
    background: rgba(255, 255, 255, 0.09);
}
.nv-appdl__steps li > i:first-child {
    display: grid;
    place-items: center;
    width: 11cqw;
    height: 11cqw;
    border-radius: 3cqw;
    background: rgba(255, 255, 255, 0.12);
    font-size: 6cqw;
    font-style: normal;
}
.nv-appdl__steps span {
    flex: 1;
    min-width: 0;
    line-height: 1.3;
}
.nv-appdl__steps strong {
    display: block;
    font-size: 5.6cqw;
}
.nv-appdl__steps small {
    display: block;
    font-size: 4.4cqw;
    color: #b9c8f2;
    white-space: nowrap;
}
.nv-appdl__tick {
    font-size: 7.5cqw;
    color: #3ee08f;
}
.nv-appdl__done {
    margin-top: auto;
    display: flex;
    align-items: center;
    gap: 4cqw;
    padding: 5cqw;
    border-radius: 5cqw;
    background: #1fd27c;
    color: #04301b;
}
.nv-appdl__done i {
    font-size: 11cqw;
}
.nv-appdl__done strong {
    display: block;
    font-size: 6.2cqw;
    line-height: 1.2;
}
.nv-appdl__done small {
    display: block;
    font-size: 4.6cqw;
}

/* Soft layered white clouds dissolving the lower half of the hand */
.nv-appdl__clouds {
    position: absolute;
    left: -18%;
    right: -18%;
    bottom: -2px;
    height: 150px;
    z-index: 3;
    pointer-events: none;
}
.nv-appdl__mist {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(28% 72% at 14% 92%, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0) 72%),
        radial-gradient(30% 80% at 34% 96%, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0) 72%),
        radial-gradient(34% 82% at 52% 98%, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 74%),
        radial-gradient(30% 78% at 72% 95%, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0) 72%),
        radial-gradient(28% 74% at 88% 92%, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0) 72%),
        linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.65) 56%, rgba(255, 255, 255, 0.96) 84%, #ffffff 100%);
}
.nv-appdl__cloud-svg {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 118px;
    display: block;
}

/* Centered copy rising gracefully over the white cloud horizon */
.nv-appdl__content {
    position: relative;
    z-index: 4;
    max-width: 640px;
    margin: -34px auto 0;
    padding: 0 8px;
    text-align: center;
}
.nv-appdl__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 999px;
    background: #eef3ff;
    border: 1px solid #dbe6ff;
    color: #1d5cff;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.nv-appdl__title {
    margin: 16px 0 0;
    font-family: var(--font-heading, "Figtree", sans-serif);
    font-size: clamp(1.85rem, 3.5vw, 2.7rem);
    font-weight: 600;
    line-height: 1.1;
    letter-spacing: -0.025em;
    color: #081f5c;
}
.nv-appdl__subtitle {
    margin: 14px auto 0;
    max-width: 46ch;
    font-size: clamp(1rem, 1.3vw, 1.125rem);
    line-height: 1.6;
    color: #4b5563;
}
.nv-appdl__actions {
    margin-top: 28px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.nv-appdl__store {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    min-height: 54px;
    padding: 9px 22px 9px 18px;
    border-radius: 14px;
    background: #0b1222;
    color: #ffffff;
    text-decoration: none;
    border: 1px solid rgba(8, 31, 92, 0.14);
    box-shadow: 0 14px 28px -18px rgba(8, 31, 92, 0.55);
    transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
}
.nv-appdl__store:hover {
    transform: translateY(-2px);
    background: #081f5c;
    box-shadow: 0 18px 34px -18px rgba(8, 31, 92, 0.65);
}
.nv-appdl__store:focus-visible {
    outline: 3px solid #1d5cff;
    outline-offset: 3px;
}
.nv-appdl__store svg {
    width: 22px;
    height: 22px;
    flex: 0 0 22px;
    display: block;
}
.nv-appdl__store-txt {
    display: flex;
    flex-direction: column;
    line-height: 1.12;
    text-align: left;
}
.nv-appdl__store-txt small {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.04em;
    color: rgba(255, 255, 255, 0.76);
}
.nv-appdl__store-txt strong {
    font-size: 15.5px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: #ffffff;
}
.nv-appdl__pwa-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 54px;
    padding: 0 22px;
    border-radius: 14px;
    background: #eef3ff;
    color: #081f5c;
    border: 1px solid #d2e0ff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, background 0.2s ease;
}
.nv-appdl__pwa-btn:hover {
    transform: translateY(-2px);
    background: #e1ebff;
}
.nv-appdl__pwa-btn[hidden] {
    display: none;
}
@media (max-width: 640px) {
    .nv-appdl {
        padding: 56px 16px 72px;
    }
    .nv-appdl__stage {
        height: 268px;
    }
    .nv-appdl__content {
        margin-top: -26px;
    }
    .nv-appdl__clouds {
        height: 124px;
    }
    .nv-appdl__cloud-svg {
        height: 98px;
    }
    .nv-appdl__actions {
        width: 100%;
    }
    .nv-appdl__store,
    .nv-appdl__pwa-btn {
        justify-content: center;
        min-width: 186px;
    }
}
</style>

<section id="app-download" class="nv-appdl" aria-labelledby="nv-appdl-heading">
    <div class="nv-appdl__whisper" aria-hidden="true"></div>

    <div class="nv-appdl__inner">
        <div class="nv-appdl__stage" data-aos="fade-up">
            <div class="nv-appdl__hand" role="img" aria-label="Example of an airtime top-up on the NESVRA app">
                <img src="assets/img/media/phone-hand.webp" width="620" height="880" alt="" loading="lazy">
                <div class="nv-appdl__screen" aria-hidden="true">
                    <div class="nv-appdl__in">
                        <div class="nv-appdl__island"></div>
                        <div class="nv-appdl__bar">NESVRA<em>Example</em></div>
                        <div class="nv-appdl__sum"><small>Airtime top-up</small><b>&#8358;5,000</b><span>to 0803 &bull;&bull;&bull; 4821</span></div>
                        <ul class="nv-appdl__steps">
                            <?php foreach ($nvAppDlSteps as [$sIcon, $sTitle, $sNote]): ?>
                            <li><i class="<?= $nvAppDlEsc($sIcon) ?>"></i><span><strong><?= $nvAppDlEsc($sTitle) ?></strong><small><?= $nvAppDlEsc($sNote) ?></small></span><i class="nv-appdl__tick ri-checkbox-circle-fill"></i></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="nv-appdl__done"><i class="ri-checkbox-circle-fill"></i><div><strong>Top-up successful</strong><small>Delivered to their phone</small></div></div>
                    </div>
                </div>
            </div>

            <div class="nv-appdl__clouds" aria-hidden="true">
                <div class="nv-appdl__mist"></div>
                <svg class="nv-appdl__cloud-svg" viewBox="0 0 1000 160" preserveAspectRatio="none" fill="none">
                    <path d="M0 112 C62 82, 128 96, 178 106 C214 66, 294 58, 344 92 C398 44, 496 42, 548 84 C598 48, 690 52, 734 94 C788 64, 858 68, 898 102 C942 86, 976 92, 1000 106 L1000 160 L0 160 Z" fill="#f3f8ff" fill-opacity="0.72"/>
                    <path d="M0 124 C56 96, 118 104, 166 118 C222 76, 308 78, 360 110 C422 68, 526 64, 588 102 C644 72, 728 74, 782 110 C838 86, 922 92, 1000 122 L1000 160 L0 160 Z" fill="#ffffff"/>
                </svg>
            </div>
        </div>

        <div class="nv-appdl__content" data-aos="fade-up" data-aos-delay="60">
            <?php if ($nvAppDlEyebrow !== ''): ?>
                <span class="nv-appdl__eyebrow">
                    <i class="ri-smartphone-line" aria-hidden="true"></i>
                    <span><?= $nvAppDlEsc($nvAppDlEyebrow) ?></span>
                </span>
            <?php endif; ?>

            <h2 id="nv-appdl-heading" class="nv-appdl__title"><?= $nvAppDlEsc($nvAppDlTitle) ?></h2>

            <?php if ($nvAppDlSubtitle !== ''): ?>
                <p class="nv-appdl__subtitle"><?= $nvAppDlEsc($nvAppDlSubtitle) ?></p>
            <?php endif; ?>

            <div class="nv-appdl__actions">
                <?php if ($nvAppDlIos !== ''): ?>
                    <a href="<?= $nvAppDlEsc($nvAppDlIos) ?>" class="nv-appdl__store" target="_blank" rel="noopener noreferrer" aria-label="Download on the App Store">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                        </svg>
                        <span class="nv-appdl__store-txt">
                            <small>Download on the</small>
                            <strong>App Store</strong>
                        </span>
                    </a>
                <?php endif; ?>

                <?php if ($nvAppDlAndroid !== ''): ?>
                    <a href="<?= $nvAppDlEsc($nvAppDlAndroid) ?>" class="nv-appdl__store" target="_blank" rel="noopener noreferrer" aria-label="Get it on Google Play">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M3.609 1.814L13.792 12 3.61 22.186c-.181-.181-.29-.435-.29-.71V2.524c0-.275.109-.529.29-.71z"/>
                            <path fill="#34A853" d="M17.203 8.59L13.792 12l3.411 3.41 3.854-2.189c.696-.395.696-1.447 0-1.842l-3.854-2.189z"/>
                            <path fill="#FBBC04" d="M3.609 22.186L13.792 12l3.411 3.41-12.567 7.139c-.404.23-.88.146-1.027-.363z"/>
                            <path fill="#EA4335" d="M17.203 8.59L4.636 1.45c-.404-.23-.88-.146-1.027.363L13.792 12l3.411-3.41z"/>
                        </svg>
                        <span class="nv-appdl__store-txt">
                            <small>GET IT ON</small>
                            <strong>Google Play</strong>
                        </span>
                    </a>
                <?php endif; ?>

                <button type="button" class="nv-appdl__pwa-btn" data-nv-pwa-install hidden>
                    <i class="ri-download-line" aria-hidden="true"></i>
                    <span>Install Web App</span>
                </button>
            </div>
        </div>
    </div>
</section>
