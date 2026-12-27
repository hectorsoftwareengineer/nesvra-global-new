<?php

declare(strict_types=1);
/**
 * Scheduled Recharge (app/dashboard/pages/scheduled-recharge.php)
 * Unified with Airtime, Mobile Data, Saved Numbers, and Bulk Recharge:
 * - Tostra .nv-tabs ("Schedules" | "New schedule")
 * - Shared Country Picker Modal (partials/country-modal.php) + real local carriers (partials/recharge-target.php)
 * - Synced with Saved Beneficiaries (nv_saved_beneficiaries_v1) for 1-click recipient selection
 * - Supports Airtime USD amount AND real Data Bundles when Type = Mobile data
 * - Deep Navy Live Summary card + persistent localStorage schedule store
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/recharge-target.php';
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$defaultWallet = strtoupper((string) ($nvCustomerDefaultWallet ?? 'NGN'));
$tabParam   = $_GET['tab'] ?? 'list';
$activeTab  = $tabParam === 'new' ? 'new' : 'list';

$nvSchedulesSeed = [
    ['id' => 'SCH-301', 'name' => 'Mom Mobile',        'cc' => 'NG', 'phone' => '8035510912', 'op' => 'MTN Nigeria',      'type' => 'Airtime',     'plan' => 'Airtime top-up',    'frequency' => 'Weekly',  'next' => '2026-12-28', 'amount' => 5.00,  'status' => 'Active'],
    ['id' => 'SCH-302', 'name' => 'Home Router Data',  'cc' => 'NG', 'phone' => '8029084412', 'op' => 'Airtel Nigeria',   'type' => 'Mobile data', 'plan' => 'Monthly 25 GB',     'frequency' => 'Monthly', 'next' => '2027-01-01', 'amount' => 14.00, 'status' => 'Active'],
    ['id' => 'SCH-303', 'name' => 'Kofi Mensah',       'cc' => 'GH', 'phone' => '244918220',  'op' => 'MTN Ghana',        'type' => 'Airtime',     'plan' => 'Airtime top-up',    'frequency' => 'Weekly',  'next' => '2026-12-29', 'amount' => 4.00,  'status' => 'Active'],
    ['id' => 'SCH-304', 'name' => 'Work Phone Backup', 'cc' => 'NG', 'phone' => '8093127741', 'op' => '9mobile',          'type' => 'Mobile data', 'plan' => 'Monthly 10 GB',     'frequency' => 'Monthly', 'next' => '2027-01-05', 'amount' => 7.00,  'status' => 'Paused'],
    ['id' => 'SCH-305', 'name' => 'Office Line',       'cc' => 'KE', 'phone' => '712345678',  'op' => 'Safaricom',        'type' => 'Airtime',     'plan' => 'Airtime top-up',    'frequency' => 'Daily',   'next' => '2026-12-24', 'amount' => 2.00,  'status' => 'Active'],
    ['id' => 'SCH-306', 'name' => 'Sister Campus Plan','cc' => 'GB', 'phone' => '7700900412', 'op' => 'Vodafone UK',      'type' => 'Mobile data', 'plan' => 'Monthly 25 GB',     'frequency' => 'Monthly', 'next' => '2027-01-10', 'amount' => 14.00, 'status' => 'Paused'],
];
?>
<style>
.nv-rcg-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.48fr) minmax(300px, 1fr);
    gap: var(--nv-gap);
    align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-sch-savedbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-sch-savedchips { display: flex; flex-wrap: wrap; gap: 7px; }
.nv-sch-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 32px;
    padding: 0 11px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-sch-chip:hover { border-color: #2B5BFF; background: rgba(43, 91, 255, 0.08); }
.nv-sch-chip img { width: 16px; height: 12px; border-radius: 2px; object-fit: cover; }

.nv-sch-formgrid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
@media (max-width: 640px) { .nv-sch-formgrid { grid-template-columns: minmax(0, 1fr); } }

.nv-sch-inp {
    width: 100%;
    height: 46px;
    padding: 0 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    outline: none;
}
.nv-sch-inp:focus { border-color: #2B5BFF; background: var(--nv-card); }

.nv-sch-ops { display: flex; flex-wrap: wrap; gap: 8px; }
.nv-sch-op {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 38px;
    padding: 0 12px;
    border-radius: 11px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-sch-op:hover { border-color: rgba(43, 91, 255, 0.45); }
.nv-sch-op.is-active { border-color: #2B5BFF; background: rgba(43, 91, 255, 0.09); color: #2B5BFF; }
.nv-sch-op img { width: 17px; height: 17px; object-fit: contain; }

.nv-sch-presets { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 8px; }
.nv-sch-preset {
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
    font: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}
.nv-sch-preset.is-active { background: #151515; color: #FFFFFF; border-color: #151515; }
html[data-theme="dark"] .nv-sch-preset.is-active { background: #FF8A00; color: #151515; border-color: #FF8A00; }

.nv-sch-netcell {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 600;
}
.nv-sch-netcell__ico {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    flex: none;
    font-size: 10px;
    font-weight: 700;
}
.nv-sch-netcell__ico img { width: 18px; height: 18px; object-fit: contain; }
.nv-sch-flag { width: 16px; height: 12px; border-radius: 2px; object-fit: cover; vertical-align: -1px; margin-right: 4px; }

.nv-sch-toggle-wrap { display: inline-flex; align-items: center; gap: 9px; }
.nv-sch-switch {
    position: relative;
    width: 40px;
    height: 22px;
    border-radius: 999px;
    border: 0;
    padding: 0;
    background: var(--nv-line-2);
    cursor: pointer;
    flex: none;
    transition: background .18s ease;
}
.nv-sch-switch::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.22);
    transition: transform .18s ease;
}
.nv-sch-switch[aria-checked="true"] { background: var(--nv-good); }
.nv-sch-switch[aria-checked="true"]::after { transform: translateX(18px); }
.nv-sch-row.is-paused td { background: var(--nv-card-2); }
.nv-sch-row.is-paused .nv-ord-copy { opacity: 0.65; }

.nv-sch-acts { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; }
.nv-sch-actbtn {
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 12px/1 var(--nv-font);
    cursor: pointer;
}
.nv-sch-actbtn:hover { background: var(--nv-card-2); color: var(--nv-ink); }
.nv-sch-actbtn--danger:hover { color: var(--nv-bad); border-color: var(--nv-bad); background: var(--nv-bad-soft); }
.nv-sch-freq {
    display: inline-flex;
    align-items: center;
    height: 24px;
    padding: 0 10px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
    font-size: 12px;
    font-weight: 600;
}

</style>

<div class="nv-ov" id="nv-sched-page">

    <!-- Top Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Scheduled recharge sections">
        <button type="button" data-sch-tab="list" role="tab" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
            Schedules
            <span class="nv-tabs__badge" id="nv-sch-tcnt"><?= count($nvSchedulesSeed) ?></span>
        </button>
        <button type="button" data-sch-tab="new" role="tab" aria-selected="<?= $activeTab === 'new' ? 'true' : 'false' ?>" id="nv-sch-tab-new">
            New schedule
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Schedules Table -->
    <div id="nv-sch-panel-list" role="tabpanel"<?= $activeTab === 'list' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush" aria-label="Scheduled recharges">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-sch-q" placeholder="Search name, phone, network or ID..." autocomplete="off">
                </div>

                <div class="nv-tablehead__right">
                    <select id="nv-sch-type-filter" class="nv-mkt-sort" style="height:38px" aria-label="Filter by type">
                        <option value="all">All services</option>
                        <option value="airtime">Airtime</option>
                        <option value="mobile data">Mobile data</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sch-new-btn" style="height:38px;padding:0 16px">+ New schedule</button>
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist" aria-label="Schedule status filter">
                <button type="button" class="nv-mkt-tab is-active" data-sch-status="all" role="tab" aria-selected="true">All <span data-sch-cnt="all">0</span></button>
                <button type="button" class="nv-mkt-tab" data-sch-status="active" role="tab" aria-selected="false">Active <span data-sch-cnt="active">0</span></button>
                <button type="button" class="nv-mkt-tab" data-sch-status="paused" role="tab" aria-selected="false">Paused <span data-sch-cnt="paused">0</span></button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-sch-table">
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Network</th>
                            <th>Service / Plan</th>
                            <th>Frequency</th>
                            <th>Next run</th>
                            <th>Status</th>
                            <th class="is-right">Amount</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-sch-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-sch-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <b>No schedules found</b>
                <p>Try clearing your filters or create a new automatic recharge schedule.</p>
                <button type="button" class="nv-link-pill" id="nv-sch-reset" style="margin-top:8px">Reset filters</button>
            </div>

            <div class="nv-tablefoot" id="nv-sch-foot">
                <span id="nv-sch-info"></span>
                <span id="nv-sch-monthly" style="font-size:12.5px;color:var(--nv-muted)"></span>
            </div>
        </section>
    </div>

    <!-- Tab 2: New / Edit Schedule Builder -->
    <div id="nv-sch-panel-new" role="tabpanel"<?= $activeTab === 'new' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Column: Builder Card -->
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:14px">
                    <div>
                        <h2 id="nv-sm-heading">Create recurring schedule</h2>
                        <small>Automatically top up from your selected multi-currency wallet on your chosen cadence</small>
                    </div>
                </div>

                <!-- Quick-fill from Saved Recipients -->
                <div class="nv-sch-savedbar" id="nv-sch-savedbar">
                    <div>
                        <span style="font-size:12px;font-weight:600;color:var(--nv-ink-2);display:block;margin-bottom:6px">Quick-fill from saved recipients</span>
                        <div class="nv-sch-savedchips" id="nv-sch-savedchips"></div>
                    </div>
                    <a href="index.php?page=saved-numbers" class="nv-link-pill" style="font-size:12px">Manage saved</a>
                </div>

                <form id="nv-sch-form" novalidate style="display:flex;flex-direction:column;gap:16px">
                    <div class="nv-sch-formgrid">
                        <div>
                            <div class="nv-rt-lbl"><span>Schedule label</span></div>
                            <input type="text" id="nv-sm-name" class="nv-sch-inp" placeholder="e.g. Mom Weekly Airtime" maxlength="50" required>
                        </div>

                        <div>
                            <div class="nv-rt-lbl"><span>Phone number</span><span class="nv-rt-country-hint" id="nv-sm-cname">Nigeria</span></div>
                            <div class="nv-rt-phonewrap" style="height:46px">
                                <button type="button" class="nv-rt-ccbtn" id="nv-sm-ccbtn" aria-label="Choose country">
                                    <img src="../../assets/img/flags/ng.svg" alt="" id="nv-sm-flag">
                                    <span id="nv-sm-dial">+234</span>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                                </button>
                                <input type="tel" id="nv-sm-phone" class="nv-rt-phoneinput" placeholder="803 551 0912" required>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="nv-rt-lbl"><span>Network provider</span></div>
                        <div class="nv-sch-ops" id="nv-sm-ops"></div>
                    </div>

                    <div class="nv-sch-formgrid">
                        <div>
                            <div class="nv-rt-lbl"><span>Service type</span></div>
                            <select id="nv-sm-type" class="nv-sch-inp">
                                <option value="Airtime">Airtime top-up</option>
                                <option value="Mobile data">Mobile data bundle</option>
                            </select>
                        </div>

                        <div id="nv-sm-amt-wrap">
                            <div class="nv-rt-lbl"><span>Amount (USD value)</span><span id="nv-sm-local" style="font-size:11.5px;color:var(--nv-muted)"></span></div>
                            <input type="number" id="nv-sm-amt" class="nv-sch-inp" min="1" max="500" step="0.5" value="5">
                            <div class="nv-sch-presets" id="nv-sm-presets">
                                <button type="button" class="nv-sch-preset is-active" data-amt="5"><?= nv_fmt_local(5.0) ?></button>
                                <button type="button" class="nv-sch-preset" data-amt="10"><?= nv_fmt_local(10.0) ?></button>
                                <button type="button" class="nv-sch-preset" data-amt="20"><?= nv_fmt_local(20.0) ?></button>
                                <button type="button" class="nv-sch-preset" data-amt="50"><?= nv_fmt_local(50.0) ?></button>
                            </div>
                        </div>

                        <div id="nv-sm-plan-wrap" hidden>
                            <div class="nv-rt-lbl"><span>Data bundle</span></div>
                            <select id="nv-sm-plan" class="nv-sch-inp">
                                <option value="0.8|Daily 1 GB">Daily 1 GB (<?= nv_fmt_local(0.8) ?>)</option>
                                <option value="2.5|Weekly 3 GB">Weekly 3 GB (<?= nv_fmt_local(2.5) ?>)</option>
                                <option value="7|Monthly 10 GB" selected>Monthly 10 GB (<?= nv_fmt_local(7.0) ?>)</option>
                                <option value="14|Monthly 25 GB">Monthly 25 GB (<?= nv_fmt_local(14.0) ?>)</option>
                                <option value="32|Mega 75 GB">Mega 75 GB (<?= nv_fmt_local(32.0) ?>)</option>
                            </select>
                        </div>
                    </div>

                    <div class="nv-sch-formgrid">
                        <div>
                            <div class="nv-rt-lbl"><span>Frequency</span></div>
                            <select id="nv-sm-freq" class="nv-sch-inp">
                                <option value="Daily">Daily</option>
                                <option value="Weekly" selected>Weekly</option>
                                <option value="Bi-weekly">Bi-weekly</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                        <div>
                            <div class="nv-rt-lbl"><span>Next run date</span></div>
                            <input type="date" id="nv-sm-next" class="nv-sch-inp" required>
                        </div>
                    </div>

                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--nv-ink-2);cursor:pointer">
                        <input type="checkbox" id="nv-sm-paused" style="width:16px;height:16px;accent-color:#FF8A00">
                        <span>Save as paused (turn on anytime from Schedules)</span>
                    </label>

                    <p id="nv-sm-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

                    <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sm-cancel" style="height:42px;padding:0 18px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-sm-submit" style="height:42px;padding:0 22px">Create schedule</button>
                    </div>
                </form>
            </section>

            <!-- Right Column: Deep Navy Live Schedule Summary -->
            <aside>
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">Schedule summary</span>
                        <span class="nv-rcg-navy__tag" id="nv-sm-sum-freq">Weekly</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>Per cycle cost</small>
                        <b id="nv-sm-sum-cost"><?= nv_fmt_local(5) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipient</span><b id="nv-sm-sum-recip">New schedule</b></div>
                        <div><span>Network</span><b id="nv-sm-sum-net">MTN Nigeria</b></div>
                        <div><span>Service</span><b id="nv-sm-sum-svc">Airtime top-up</b></div>
                        <div><span>Next run</span><b id="nv-sm-sum-next">TBD</b></div>
                        <div><span>Est. monthly</span><b id="nv-sm-sum-mo"><?= nv_fmt_local(21.65) ?></b></div>
                        <div><span>Wallet debit</span><b id="nv-sm-sum-debit">-</b></div>
                        <div><span>Available balance</span><b id="nv-sm-sum-bal">-</b></div>
                    </div>
                    <label class="nv-rcg-navy__lbl" for="nv-sm-wallet">Pay from wallet</label>
                    <select id="nv-sm-wallet" class="nv-rcg-navy__inp" aria-label="Choose wallet currency" style="margin-bottom:12px"></select>
                    <div id="nv-sm-warn" hidden style="margin-bottom:10px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.18);border:1px solid rgba(248,113,113,0.45);color:#FECACA;font-size:12px;line-height:1.35"></div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sm-sum-go" style="width:100%;height:44px;font-size:14px">
                        Create schedule
                    </button>
                </section>
            </aside>

        </div>
    </div>

</div>

<!-- Delete Confirmation Modal -->
<div class="nv-qmodal" id="nv-sch-del-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-sd-title" style="max-width:420px">
        <button type="button" class="nv-qmodal__close" id="nv-sd-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <h2 id="nv-sd-title" style="margin:0 0 6px">Delete schedule?</h2>
            <p id="nv-sd-desc" style="margin:0 0 20px;font-size:13px;color:var(--nv-muted);line-height:1.45">This recurring recharge will stop permanently.</p>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sd-cancel" style="padding:0 16px">Cancel</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sd-confirm" style="padding:0 18px;background:var(--nv-bad);border-color:var(--nv-bad)">Delete</button>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-sch-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';

    const MARKETS   = <?= json_encode($nvRtMarkets) ?>;
    const SAVED_DEF = <?= json_encode($nvRtSaved) ?>;
    const SEED      = <?= json_encode($nvSchedulesSeed, JSON_UNESCAPED_SLASHES) ?>;
    const SCH_KEY   = 'nv_scheduled_recharges_v1';
    const SAVED_KEY = 'nv_saved_beneficiaries_v1';

    const curRate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const curSym  = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const curDec  = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const W       = window.nvCustomerWallets;
    const API     = window.nvCustomerApi;

    const fmtLoc = (n) => curSym + (Number(n) * curRate).toLocaleString('en-US', { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const esc    = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const toastEl = document.getElementById('nv-sch-toast');
    let toastTimer;
    const showToast = (msg) => {
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2500);
    };

    function loadSchedules() {
        try {
            const raw = localStorage.getItem(SCH_KEY);
            if (raw) {
                const p = JSON.parse(raw);
                if (Array.isArray(p) && p.length) return p;
            }
        } catch (e) {}
        return SEED.slice();
    }
    function saveSchedules(list) {
        try { localStorage.setItem(SCH_KEY, JSON.stringify(list)); } catch (e) {}
    }
    function loadSavedRecipients() {
        try {
            const raw = localStorage.getItem(SAVED_KEY);
            if (raw) {
                const p = JSON.parse(raw);
                if (Array.isArray(p) && p.length) return p;
            }
        } catch (e) {}
        return SAVED_DEF.slice();
    }

    function fmtDate(iso) {
        if (!iso) return 'TBD';
        const parts = iso.split('-').map(Number);
        if (parts.length !== 3 || parts.some(Number.isNaN)) return iso;
        return new Date(parts[0], parts[1] - 1, parts[2]).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }
    function monthlyMult(freq) {
        if (freq === 'Daily') return 30;
        if (freq === 'Weekly') return 4.33;
        if (freq === 'Bi-weekly') return 2.16;
        return 1;
    }

    let schedules = loadSchedules();
    let curStatus = 'all';
    let editingId = null;
    let deletingId = null;

    /* Tostra Underline Tabs */
    const pList = document.getElementById('nv-sch-panel-list');
    const pNew  = document.getElementById('nv-sch-panel-new');
    const tabBtns = Array.from(document.querySelectorAll('[data-sch-tab]'));
    const tabNewBtn = document.getElementById('nv-sch-tab-new');
    const tCnt = document.getElementById('nv-sch-tcnt');

    function switchTab(t) {
        const isNew = t === 'new';
        pList.hidden = isNew;
        pNew.hidden = !isNew;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.schTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isNew) u.searchParams.set('tab', 'new'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => {
        if (b.dataset.schTab === 'new' && !editingId) resetBuilder(null);
        switchTab(b.dataset.schTab);
    }));

    /* Table Render */
    const tbody   = document.getElementById('nv-sch-body');
    const tableEl = document.getElementById('nv-sch-table');
    const emptyEl = document.getElementById('nv-sch-empty');
    const footEl  = document.getElementById('nv-sch-foot');
    const infoEl  = document.getElementById('nv-sch-info');
    const monEl   = document.getElementById('nv-sch-monthly');
    const qInput  = document.getElementById('nv-sch-q');
    const typeSel = document.getElementById('nv-sch-type-filter');
    const stTabs  = Array.from(document.querySelectorAll('[data-sch-status]'));

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        const t = typeSel.value;

        const cntAll    = schedules.length;
        const cntActive = schedules.filter((s) => s.status === 'Active').length;
        const cntPaused = schedules.filter((s) => s.status === 'Paused').length;
        tCnt.textContent = String(cntAll);
        document.querySelector('[data-sch-cnt="all"]').textContent    = String(cntAll);
        document.querySelector('[data-sch-cnt="active"]').textContent = String(cntActive);
        document.querySelector('[data-sch-cnt="paused"]').textContent = String(cntPaused);

        const matched = schedules.filter((s) => {
            if (curStatus !== 'all' && s.status.toLowerCase() !== curStatus) return false;
            if (t !== 'all' && s.type.toLowerCase() !== t) return false;
            const m = MARKETS[s.cc] || {};
            const hay = `${s.id} ${s.name} ${m.dial || ''} ${s.phone} ${s.op} ${s.type} ${s.plan} ${s.frequency}`.toLowerCase();
            return !q || hay.includes(q);
        });

        tbody.innerHTML = matched.map((s) => {
            const isActive = s.status === 'Active';
            const m = MARKETS[s.cc] || { dial: '', flag: '', ops: [] };
            const opObj = (m.ops || []).find((o) => o.name === s.op) || m.ops?.[0] || { color: '#2B5BFF', logo: '', mono: 'NT' };
            const ico = opObj.logo ? `<img src="${opObj.logo}" alt="">` : `<span>${opObj.mono || 'NT'}</span>`;
            return `
                <tr class="nv-sch-row${isActive ? '' : ' is-paused'}" data-sch-id="${esc(s.id)}">
                    <td>
                        <div class="nv-ord-copy">
                            <b>${esc(s.name)}</b>
                            <span class="nv-mono" style="font-size:12px">${m.flag ? `<img class="nv-sch-flag" src="${m.flag}" alt="">` : ''}${esc(m.dial)} ${esc(s.phone)}</span>
                        </div>
                    </td>
                    <td>
                        <span class="nv-sch-netcell">
                            <span class="nv-sch-netcell__ico" style="background:${opObj.color}22;border:1px solid ${opObj.color}44">${ico}</span>
                            <span>${esc(s.op)}</span>
                        </span>
                    </td>
                    <td data-hide-phone>
                        <div class="nv-ord-copy">
                            <b>${esc(s.type)}</b>
                            <span style="font-size:12px;color:var(--nv-muted)">${esc(s.plan || s.type)}</span>
                        </div>
                    </td>
                    <td data-hide-phone><span class="nv-sch-freq">${esc(s.frequency)}</span></td>
                    <td data-hide-phone>${esc(fmtDate(s.next))}</td>
                    <td>
                        <div class="nv-sch-toggle-wrap">
                            <button type="button" class="nv-sch-switch" role="switch" aria-checked="${isActive ? 'true' : 'false'}" aria-label="Toggle ${esc(s.name)}" data-sch-toggle="${esc(s.id)}"></button>
                            <span class="nv-pill ${isActive ? 'is-good' : 'is-warn'}">${esc(s.status)}</span>
                        </div>
                    </td>
                    <td class="is-right">
                        <b>${fmtLoc(s.amount)}</b>
                    </td>
                    <td class="is-right">
                        <div class="nv-sch-acts">
                            <button type="button" class="nv-sch-actbtn" data-sch-edit="${esc(s.id)}">Edit</button>
                            <button type="button" class="nv-sch-actbtn nv-sch-actbtn--danger" data-sch-del="${esc(s.id)}">Delete</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        const monthlyUsd = schedules.reduce((acc, s) => acc + (s.status === 'Active' ? s.amount * monthlyMult(s.frequency) : 0), 0);
        infoEl.innerHTML = `Showing <b>${matched.length}</b> of <b>${cntAll}</b> schedules`;
        monEl.innerHTML = `Est. monthly active: <b>${fmtLoc(monthlyUsd)}</b>`;
    }

    stTabs.forEach((b) => b.addEventListener('click', () => {
        curStatus = b.dataset.schStatus;
        stTabs.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
        renderTable();
    }));
    qInput.addEventListener('input', renderTable);
    typeSel.addEventListener('change', renderTable);
    document.getElementById('nv-sch-reset').addEventListener('click', () => {
        qInput.value = '';
        typeSel.value = 'all';
        curStatus = 'all';
        stTabs.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        renderTable();
    });

    /* Delete Modal */
    const delModal = document.getElementById('nv-sch-del-modal');
    const delDesc  = document.getElementById('nv-sd-desc');
    const closeDel = () => { delModal.classList.remove('is-open'); delModal.setAttribute('aria-hidden', 'true'); deletingId = null; };
    document.getElementById('nv-sd-close').addEventListener('click', closeDel);
    document.getElementById('nv-sd-cancel').addEventListener('click', closeDel);
    delModal.addEventListener('click', (e) => { if (e.target === delModal) closeDel(); });
    document.getElementById('nv-sd-confirm').addEventListener('click', () => {
        if (!deletingId) return;
        const item = schedules.find((s) => s.id === deletingId);
        schedules = schedules.filter((s) => s.id !== deletingId);
        saveSchedules(schedules);
        closeDel();
        renderTable();
        showToast(item ? `Deleted schedule: ${item.name}` : 'Schedule deleted');
    });

    tbody.addEventListener('click', (e) => {
        const tog = e.target.closest('[data-sch-toggle]');
        if (tog) {
            const item = schedules.find((s) => s.id === tog.dataset.schToggle);
            if (!item) return;
            item.status = item.status === 'Active' ? 'Paused' : 'Active';
            saveSchedules(schedules);
            renderTable();
            if (API) {
                API.dispatch('recharge.schedule_toggle', { id: item.id, status: item.status }).catch(() => {});
            }
            showToast(`${item.name} is now ${item.status}`);
            return;
        }
        const ed = e.target.closest('[data-sch-edit]');
        if (ed) {
            resetBuilder(ed.dataset.schEdit);
            switchTab('new');
            return;
        }
        const dl = e.target.closest('[data-sch-del]');
        if (dl) {
            const item = schedules.find((s) => s.id === dl.dataset.schDel);
            if (!item) return;
            deletingId = item.id;
            delDesc.textContent = `Remove "${item.name}" (${(MARKETS[item.cc]?.dial || '')} ${item.phone}) from your recurring recharges?`;
            delModal.classList.add('is-open');
            delModal.setAttribute('aria-hidden', 'false');
        }
    });

    /* Builder Tab Logic */
    const form     = document.getElementById('nv-sch-form');
    const errEl    = document.getElementById('nv-sm-err');
    const heading  = document.getElementById('nv-sm-heading');
    const submitEl = document.getElementById('nv-sm-submit');
    const sumGo    = document.getElementById('nv-sm-sum-go');
    const nameIn   = document.getElementById('nv-sm-name');
    const ccBtn    = document.getElementById('nv-sm-ccbtn');
    const flagEl   = document.getElementById('nv-sm-flag');
    const dialEl   = document.getElementById('nv-sm-dial');
    const cnameEl  = document.getElementById('nv-sm-cname');
    const phoneIn  = document.getElementById('nv-sm-phone');
    const opsEl    = document.getElementById('nv-sm-ops');
    const typeIn   = document.getElementById('nv-sm-type');
    const amtWrap  = document.getElementById('nv-sm-amt-wrap');
    const planWrap = document.getElementById('nv-sm-plan-wrap');
    const amtIn    = document.getElementById('nv-sm-amt');
    const planIn   = document.getElementById('nv-sm-plan');
    const freqIn   = document.getElementById('nv-sm-freq');
    const nextIn   = document.getElementById('nv-sm-next');
    const pauseIn  = document.getElementById('nv-sm-paused');
    const walletSel = document.getElementById('nv-sm-wallet');
    const warnEl   = document.getElementById('nv-sm-warn');
    const presets  = Array.from(document.querySelectorAll('#nv-sm-presets .nv-sch-preset'));

    function syncWalletSelect(preferred) {
        if (walletSel && W) {
            W.syncSelect(walletSel, preferred || walletSel.value || W.defaultCode);
            walletSel.querySelectorAll('option').forEach((o) => {
                o.style.background = '#061B52';
                o.style.color = '#FFFFFF';
            });
        }
    }
    syncWalletSelect(W ? W.defaultCode : 'NGN');

    let formCc = 'NG';
    let formOp = '';

    function renderSavedChips() {
        const chipsEl = document.getElementById('nv-sch-savedchips');
        const saved = loadSavedRecipients().slice(0, 4);
        chipsEl.innerHTML = '';
        saved.forEach((s) => {
            const m = MARKETS[s.cc] || MARKETS.NG;
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-sch-chip';
            b.innerHTML = `${m.flag ? `<img src="${m.flag}" alt="">` : ''}<span>${esc(s.name)}</span>`;
            b.addEventListener('click', () => {
                if (!nameIn.value.trim()) nameIn.value = s.name;
                setFormCountry(s.cc, s.op);
                phoneIn.value = s.phone;
                updateSummary();
            });
            chipsEl.appendChild(b);
        });
    }

    function setFormCountry(cc, preferredOp = '') {
        formCc = MARKETS[cc] ? cc : 'NG';
        const m = MARKETS[formCc];
        flagEl.src = m.flag;
        dialEl.textContent = m.dial;
        cnameEl.textContent = m.name;
        const ops = m.ops || [];
        formOp = (preferredOp && ops.some((o) => o.name === preferredOp)) ? preferredOp : (ops[0]?.name || 'Mobile');
        opsEl.innerHTML = '';
        ops.forEach((o) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-sch-op' + (o.name === formOp ? ' is-active' : '');
            const ico = o.logo ? `<img src="${o.logo}" alt="">` : `<span style="font-size:10.5px;font-weight:700">${o.mono || 'NT'}</span>`;
            b.innerHTML = `${ico}<span>${esc(o.name)}</span>`;
            b.addEventListener('click', () => {
                formOp = o.name;
                opsEl.querySelectorAll('.nv-sch-op').forEach((x) => x.classList.toggle('is-active', x === b));
                updateSummary();
            });
            opsEl.appendChild(b);
        });
        updateSummary();
    }

    function getCurrentAmountAndPlan() {
        const isData = typeIn.value === 'Mobile data';
        if (isData) {
            const [pUsd, pName] = (planIn.value || '7|Monthly 10 GB').split('|');
            return { usd: parseFloat(pUsd) || 7, plan: pName || 'Monthly 10 GB' };
        }
        return { usd: Math.max(0, parseFloat(amtIn.value || '0') || 0), plan: 'Airtime top-up' };
    }

    function updateSummary() {
        const isData = typeIn.value === 'Mobile data';
        amtWrap.hidden = isData;
        planWrap.hidden = !isData;
        const { usd, plan } = getCurrentAmountAndPlan();
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
        const wObj = W ? W.get(walCode) : null;
        const debitNative = W ? W.nativeFromUsd(usd, walCode) : usd;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLoc(usd);
        const availFmt = (W && wObj) ? W.fmtNative(wObj.amount, walCode) : fmtLoc(0);
        const affordable = W ? W.canAfford(usd, walCode) : true;

        document.getElementById('nv-sm-local').textContent = usd > 0 ? ('≈ ' + debitFmt) : '';
        document.getElementById('nv-sm-sum-freq').textContent = freqIn.value;
        document.getElementById('nv-sm-sum-cost').textContent = debitFmt;
        document.getElementById('nv-sm-sum-recip').textContent = nameIn.value.trim() || ((MARKETS[formCc]?.dial || '') + ' ' + (phoneIn.value.trim() || '...'));
        document.getElementById('nv-sm-sum-net').textContent = formOp || 'Mobile';
        document.getElementById('nv-sm-sum-svc').textContent = isData ? `${plan} Data` : 'Airtime top-up';
        document.getElementById('nv-sm-sum-next').textContent = fmtDate(nextIn.value);
        document.getElementById('nv-sm-sum-mo').textContent = W ? W.fmtNative(W.nativeFromUsd(usd * monthlyMult(freqIn.value), walCode), walCode) : fmtLoc(usd * monthlyMult(freqIn.value));
        document.getElementById('nv-sm-sum-debit').textContent = debitFmt;
        document.getElementById('nv-sm-sum-bal').textContent = availFmt;

        if (warnEl) {
            if (!affordable) {
                warnEl.textContent = `Insufficient ${walCode} wallet balance. Need ${debitFmt}, available ${availFmt}.`;
                warnEl.hidden = false;
            } else {
                warnEl.hidden = true;
            }
        }
        submitEl.disabled = !affordable;
        sumGo.disabled = !affordable;
        submitEl.style.opacity = affordable ? '1' : '0.55';
        sumGo.style.opacity = affordable ? '1' : '0.55';
    }

    if (walletSel) walletSel.addEventListener('change', updateSummary);
    window.addEventListener('nv:customer:wallets', () => {
        syncWalletSelect();
        updateSummary();
    });

    function defaultNextDate() {
        const d = new Date();
        d.setDate(d.getDate() + 7);
        return d.toISOString().slice(0, 10);
    }

    function resetBuilder(id = null) {
        editingId = id;
        errEl.hidden = true;
        if (id) {
            const item = schedules.find((s) => s.id === id);
            if (!item) return;
            heading.textContent  = `Edit schedule (${item.id})`;
            tabNewBtn.textContent = 'Edit schedule';
            submitEl.textContent = 'Save changes';
            sumGo.textContent    = 'Save changes';
            nameIn.value         = item.name;
            phoneIn.value        = item.phone;
            setFormCountry(item.cc, item.op);
            typeIn.value         = item.type === 'Mobile data' ? 'Mobile data' : 'Airtime';
            freqIn.value         = item.frequency || 'Weekly';
            nextIn.value         = item.next || defaultNextDate();
            amtIn.value          = Number(item.amount).toFixed(2);
            pauseIn.checked      = item.status === 'Paused';
            Array.from(planIn.options).forEach((o) => { if (o.value.endsWith('|' + item.plan)) planIn.value = o.value; });
        } else {
            heading.textContent  = 'Create recurring schedule';
            tabNewBtn.textContent = 'New schedule';
            submitEl.textContent = 'Create schedule';
            sumGo.textContent    = 'Create schedule';
            form.reset();
            setFormCountry('NG');
            nextIn.value = defaultNextDate();
            amtIn.value  = '5';
            freqIn.value = 'Weekly';
        }
        presets.forEach((p) => p.classList.toggle('is-active', parseFloat(p.dataset.amt) === parseFloat(amtIn.value)));
        updateSummary();
    }

    ccBtn.addEventListener('click', () => window.nvOpenCountryModal(formCc, (p) => setFormCountry(p.code), Object.keys(MARKETS)));
    [nameIn, phoneIn, typeIn, amtIn, planIn, freqIn, nextIn].forEach((el) => el.addEventListener('input', updateSummary));
    [typeIn, planIn, freqIn, nextIn].forEach((el) => el.addEventListener('change', updateSummary));
    presets.forEach((p) => p.addEventListener('click', () => {
        amtIn.value = p.dataset.amt;
        presets.forEach((x) => x.classList.toggle('is-active', x === p));
        updateSummary();
    }));

    document.getElementById('nv-sch-new-btn').addEventListener('click', () => { resetBuilder(null); switchTab('new'); });
    document.getElementById('nv-sm-cancel').addEventListener('click', () => { resetBuilder(null); switchTab('list'); });
    sumGo.addEventListener('click', () => form.requestSubmit());

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = nameIn.value.trim();
        const digits = phoneIn.value.replace(/\D+/g, '');
        const { usd, plan } = getCurrentAmountAndPlan();
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');

        if (name.length < 2) { errEl.textContent = 'Enter a schedule label or recipient name.'; errEl.hidden = false; nameIn.focus(); return; }
        if (digits.length < 7) { errEl.textContent = 'Enter a valid phone number.'; errEl.hidden = false; phoneIn.focus(); return; }
        if (usd < 0.8 || usd > 500) { errEl.textContent = `Amount must be between ${fmtLoc(1)} and ${fmtLoc(500)}.`; errEl.hidden = false; return; }
        if (!nextIn.value) { errEl.textContent = 'Select a next run date.'; errEl.hidden = false; nextIn.focus(); return; }
        if (W && !W.canAfford(usd, walCode)) {
            errEl.textContent = `Insufficient ${walCode} wallet balance for this cycle.`;
            errEl.hidden = false;
            updateSummary();
            return;
        }
        errEl.hidden = true;

        const debitNative = W ? W.nativeFromUsd(usd, walCode) : usd;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLoc(usd);
        const payload = {
            name,
            cc: formCc,
            phone: digits,
            op: formOp || 'Mobile',
            type: typeIn.value,
            plan,
            frequency: freqIn.value,
            next: nextIn.value,
            amount: usd,
            wallet: walCode,
            amount_native: debitNative,
            status: pauseIn.checked ? 'Paused' : 'Active',
        };

        submitEl.disabled = true;
        sumGo.disabled = true;
        try {
            if (API) {
                await API.dispatch('recharge.schedule_create', payload);
            }
            if (!editingId && W && !W.debitUsd(usd, walCode)) {
                errEl.textContent = `Insufficient ${walCode} wallet balance.`;
                errEl.hidden = false;
                updateSummary();
                return;
            }
            if (!editingId) {
                syncWalletSelect(walCode);
            }
        } catch (err) {
            errEl.textContent = (err && err.message) || 'Could not save schedule.';
            errEl.hidden = false;
            updateSummary();
            return;
        }

        if (editingId) {
            const idx = schedules.findIndex((s) => s.id === editingId);
            if (idx !== -1) schedules[idx] = { ...schedules[idx], ...payload };
            showToast(`Updated schedule: ${name}`);
        } else {
            const id = 'SCH-' + Math.floor(310 + Math.random() * 680);
            schedules.unshift({ id, ...payload });
            showToast(`Created schedule: ${name} (${payload.frequency} · ${debitFmt} from ${walCode})`);
        }
        saveSchedules(schedules);
        resetBuilder(null);
        renderTable();
        switchTab('list');
    });

    renderSavedChips();
    resetBuilder(null);
    renderTable();
})();
</script>
