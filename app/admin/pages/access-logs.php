<?php

declare(strict_types=1);
/**
 * Admin Staff Sign-in & Access Logs (app/admin/pages/access-logs.php)
 * Strictly single-function read-only page displaying staff authentication and access events.
 */
$alE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$alLogs = [
    ['actor' => 'Grace Mwangi', 'role' => 'Super administrator', 'ip' => '197.232.10.42', 'device' => 'Chrome 131 / macOS 15',    'mfa' => 'Authenticator (TOTP)', 'result' => 'Allowed',   'time_utc' => '2026-12-28T11:02:14Z'],
    ['actor' => 'Maya Osei',    'role' => 'Compliance officer',  'ip' => '154.160.22.19', 'device' => 'Firefox 133 / Windows 11', 'mfa' => 'Authenticator (TOTP)', 'result' => 'Allowed',   'time_utc' => '2026-12-28T10:08:41Z'],
    ['actor' => 'Omar Haddad',  'role' => 'Operations agent',    'ip' => '94.200.48.105', 'device' => 'Chrome 131 / Windows 11',  'mfa' => 'Authenticator (TOTP)', 'result' => 'Allowed',   'time_utc' => '2026-12-28T07:59:03Z'],
    ['actor' => 'Lina Brooks',  'role' => 'Finance manager',     'ip' => '82.132.184.77', 'device' => 'Safari 18 / macOS 15',     'mfa' => 'Authenticator (TOTP)', 'result' => 'Allowed',   'time_utc' => '2026-12-28T07:21:55Z'],
    ['actor' => 'Toby Grant',   'role' => 'Content editor',      'ip' => '51.148.62.14',  'device' => 'Chrome 131 / macOS 15',    'mfa' => 'Email OTP',            'result' => 'Challenge', 'time_utc' => '2026-12-27T18:14:29Z'],
    ['actor' => 'Unknown',      'role' => 'Unauthenticated',     'ip' => '185.220.101.8', 'device' => 'Headless Chrome / Linux',  'mfa' => 'None',                 'result' => 'Blocked',   'time_utc' => '2026-12-27T16:47:10Z'],
];

$alTotal   = count($alLogs);
$alAllowed = count(array_filter($alLogs, static fn(array $r): bool => $r['result'] === 'Allowed'));
$alChal    = count(array_filter($alLogs, static fn(array $r): bool => $r['result'] === 'Challenge'));
$alBlocked = count(array_filter($alLogs, static fn(array $r): bool => $r['result'] === 'Blocked'));
?>
<style>
.nv-adm-al { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-al-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-al-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-al-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-al-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-al-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-al-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--al-bg); color: var(--al-fg);
}
.nv-adm-al-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-al-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-al-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.al-tone-blue    { --al-bg: rgba(43, 91, 255, 0.12);  --al-fg: #2b5bff; }
.al-tone-emerald { --al-bg: rgba(10, 143, 94, 0.12);  --al-fg: #0a8f5e; }
.al-tone-amber   { --al-bg: rgba(245, 158, 11, 0.14); --al-fg: #b45309; }
.al-tone-rose    { --al-bg: rgba(220, 38, 38, 0.12);  --al-fg: #dc2626; }
html[data-theme="dark"] .al-tone-blue    { --al-bg: rgba(96, 165, 250, 0.18); --al-fg: #93c5fd; }
html[data-theme="dark"] .al-tone-emerald { --al-bg: rgba(52, 211, 153, 0.18); --al-fg: #6ee7b7; }
html[data-theme="dark"] .al-tone-amber   { --al-bg: rgba(245, 189, 92, 0.18); --al-fg: #f5bd5c; }
html[data-theme="dark"] .al-tone-rose    { --al-bg: rgba(248, 113, 113, 0.18); --al-fg: #fca5a5; }

.nv-adm-al-lock {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px;
    border: 1px solid rgba(10, 143, 94, 0.3); background: rgba(10, 143, 94, 0.08);
    color: #0a8f5e; font-size: 12px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-al-lock {
    color: #6ee7b7; background: rgba(52, 211, 153, 0.12); border-color: rgba(52, 211, 153, 0.32);
}
.nv-adm-al-lock svg { width: 13px; height: 13px; }

.nv-adm-al .nv-table th:first-child, .nv-adm-al .nv-table td:first-child { padding-left: 20px; }
.nv-adm-al .nv-table th:last-child, .nv-adm-al .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

@media (max-width: 1180px) { .nv-adm-al-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-al-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-al">
    <section class="nv-adm-al-kgrid" aria-label="Staff access log KPIs">
        <article class="nv-adm-al-kcard al-tone-blue">
            <div class="nv-adm-al-kcard__top">
                <span class="nv-adm-al-kcard__lbl">Sign-in Events</span>
                <span class="nv-adm-al-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg></span>
            </div>
            <b class="nv-adm-al-kcard__val"><?= $alE(number_format($alTotal)) ?></b>
            <span class="nv-adm-al-kcard__sub">Recorded staff auth attempts</span>
        </article>
        <article class="nv-adm-al-kcard al-tone-emerald">
            <div class="nv-adm-al-kcard__top">
                <span class="nv-adm-al-kcard__lbl">Allowed Sessions</span>
                <span class="nv-adm-al-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-al-kcard__val"><?= $alE(number_format($alAllowed)) ?></b>
            <span class="nv-adm-al-kcard__sub">Verified MFA sign-ins</span>
        </article>
        <article class="nv-adm-al-kcard al-tone-amber">
            <div class="nv-adm-al-kcard__top">
                <span class="nv-adm-al-kcard__lbl">Challenges</span>
                <span class="nv-adm-al-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-al-kcard__val"><?= $alE(number_format($alChal)) ?></b>
            <span class="nv-adm-al-kcard__sub">Step-up verification events</span>
        </article>
        <article class="nv-adm-al-kcard al-tone-rose">
            <div class="nv-adm-al-kcard__top">
                <span class="nv-adm-al-kcard__lbl">Blocked Attempts</span>
                <span class="nv-adm-al-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></span>
            </div>
            <b class="nv-adm-al-kcard__val"><?= $alE(number_format($alBlocked)) ?></b>
            <span class="nv-adm-al-kcard__sub">Denied by policy or WAF</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Staff sign-in and access logs">
        <div class="nv-chead">
            <div>
                <h2>Staff sign-in &amp; access logs</h2>
                <small>Append-only authentication history across internal administrator accounts</small>
            </div>
            <span class="nv-adm-al-lock" aria-label="Immutable read-only storage">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Immutable &middot; <?= $alE($alTotal) ?> events
            </span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Actor</th>
                        <th>Role</th>
                        <th>IP Address</th>
                        <th>Device</th>
                        <th>MFA Method</th>
                        <th>Result</th>
                        <th class="is-right">Time (UTC)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alLogs as $ac):
                        $res = (string) ($ac['result'] ?? 'Allowed');
                        $pillCls = $res === 'Allowed' ? 'is-good' : ($res === 'Challenge' ? 'is-warn' : 'is-bad');
                    ?>
                        <tr>
                            <td data-label="Actor"><b><?= $alE($ac['actor']) ?></b></td>
                            <td data-label="Role"><?= $alE($ac['role']) ?></td>
                            <td class="nv-mono" data-label="IP Address"><?= $alE($ac['ip']) ?></td>
                            <td data-label="Device"><?= $alE($ac['device']) ?></td>
                            <td data-label="MFA Method"><?= $alE($ac['mfa']) ?></td>
                            <td data-label="Result"><span class="nv-pill <?= $alE($pillCls) ?>"><?= $alE($res) ?></span></td>
                            <td class="is-right nv-mono" data-label="Time (UTC)" style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $alE($ac['time_utc']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
