<?php

declare(strict_types=1);
/**
 * Developer Team Members, Role Permissions & Audit Trail (app/developer/pages/team.php)
 * Tostra design system with light/dark CSS tokens. Scoped under .nv-dtm-*.
 * Wired to window.nvDevApi.dispatch() using registered routes:
 *   team.invite, team.update_role, team.revoke
 */

$dtmE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dtmAllowedTabs = ['members', 'roles', 'audit'];
$dtmQueryTab = isset($_GET['tab']) ? strtolower(trim((string) $_GET['tab'])) : '';
$dtmActiveTab = in_array($dtmQueryTab, $dtmAllowedTabs, true) ? $dtmQueryTab : 'members';

$dtmProfile = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dtmOrg     = (string) ($dtmProfile['org'] ?? 'Developer org');
$dtmOwner   = (string) ($dtmProfile['owner'] ?? 'Workspace Owner');
$dtmPlan    = (string) ($dtmProfile['plan'] ?? 'Growth API');

$dtmTeam       = is_array($nvDevTeam ?? null) ? array_values($nvDevTeam) : [];
$dtmRoleMatrix = is_array($nvDevRoleMatrix ?? null) ? array_values($nvDevRoleMatrix) : [];
$dtmAudit      = is_array($nvDevAudit ?? null) ? array_values($nvDevAudit) : [];

$dtmRoles = ['Owner', 'Developer', 'Billing'];

$dtmActiveCount = count(array_filter(
    $dtmTeam,
    static fn(array $m): bool => strcasecmp((string) ($m['status'] ?? ''), 'Revoked') !== 0
));
$dtmRoleCapCount = count($dtmRoleMatrix);
$dtmAuditCount   = count($dtmAudit);

$dtmJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dtmStateJson = json_encode([
    'activeTab' => $dtmActiveTab,
    'org'       => $dtmOrg,
    'actor'     => $dtmOwner,
    'members'   => $dtmTeam,
    'audit'     => $dtmAudit,
], $dtmJsonFlags) ?: '{}';

$dtmStatusPillClass = static function (string $status): string {
    $s = strtolower(trim($status));
    if ($s === 'active' || $s === 'completed') {
        return 'is-good';
    }
    if ($s === 'invited' || $s === 'pending') {
        return 'is-info';
    }
    if ($s === 'revoked' || $s === 'failed') {
        return 'is-bad';
    }
    return 'is-warn';
};

$dtmInitials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $out = '';
    foreach ($parts as $p) {
        if ($p !== '') {
            $out .= strtoupper(substr($p, 0, 1));
        }
        if (strlen($out) >= 2) {
            break;
        }
    }
    return $out !== '' ? $out : 'TM';
};
?>

<style>
.nv-dtm {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dtm .nv-tabs {
    margin-bottom: 2px;
}

.nv-dtm-panel[hidden] {
    display: none !important;
}

.nv-dtm-panel {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dtm-head-copy h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dtm-head-copy p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dtm-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.nv-dtm-stat {
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.nv-dtm-stat__label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dtm-stat__value {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dtm-stat__sub {
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dtm-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border: 0;
    border-radius: 999px;
    background: var(--nv-accent);
    color: var(--nv-accent-ink);
    font: 600 13px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.16s ease, transform 0.12s ease;
}

.nv-dtm-btn-primary:hover:not(:disabled) {
    background: var(--nv-accent-hi);
}

.nv-dtm-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.nv-dtm-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 32px;
    padding: 0 12px;
    border: 1px solid var(--nv-line-2);
    border-radius: 999px;
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 12px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.nv-dtm-btn-ghost:hover:not(:disabled) {
    background: var(--nv-card-2);
    color: var(--nv-ink);
}

.nv-dtm-btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 30px;
    padding: 0 11px;
    border: 1px solid rgba(220, 38, 38, 0.25);
    border-radius: 999px;
    background: transparent;
    color: var(--nv-bad);
    font: 600 12px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}

.nv-dtm-btn-danger:hover:not(:disabled) {
    background: var(--nv-bad-soft);
    border-color: rgba(220, 38, 38, 0.4);
}

.nv-dtm-btn-danger-solid {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border: 0;
    border-radius: 999px;
    background: var(--nv-bad);
    color: #ffffff;
    font: 600 13px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: opacity 0.15s ease;
}

.nv-dtm-btn-danger-solid:hover:not(:disabled) {
    opacity: 0.9;
}

.nv-dtm-btn-danger-solid:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.nv-dtm-member {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.nv-dtm-avatar {
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.nv-dtm-member__meta {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}

.nv-dtm-member__meta strong {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.25;
}

.nv-dtm-member__meta span {
    font-size: 12px;
    color: var(--nv-muted);
    overflow-wrap: anywhere;
}

.nv-dtm-row-revoked .nv-dtm-member__meta strong,
.nv-dtm-row-revoked .nv-dtm-avatar {
    opacity: 0.6;
}

.nv-dtm-role-select {
    height: 32px;
    padding: 0 28px 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 600 12.5px/1 var(--nv-font);
    cursor: pointer;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.nv-dtm-role-select:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dtm-role-select:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    background: var(--nv-card-2);
}

.nv-dtm-revoked-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dtm-mono {
    font-family: var(--nv-mono);
    font-size: 12px;
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-dtm-muted {
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dtm-matrix-cell {
    text-align: center;
    width: 128px;
}

.nv-dtm-matrix-head {
    text-align: center;
}

.nv-dtm-check {
    display: inline-grid;
    place-items: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dtm-dash {
    display: inline-grid;
    place-items: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--nv-card-2);
    color: var(--nv-muted);
}

.nv-dtm-sr {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

.nv-dtm-legend {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-top: 1px solid var(--nv-line);
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dtm-legend span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.nv-dtm-empty td {
    padding: 32px 20px;
    text-align: center;
    color: var(--nv-muted);
    font-size: 13px;
}

/* Modal styling scoped under .nv-dtm-modal* */
.nv-dtm-modal-box {
    max-width: 460px;
    padding: 0;
    border: 1px solid var(--nv-line);
}

.nv-dtm-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 22px 14px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dtm-modal-head h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dtm-modal-head p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dtm-modal-close {
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.nv-dtm-modal-close:hover {
    background: var(--nv-well);
    color: var(--nv-ink);
}

.nv-dtm-modal-body {
    padding: 18px 22px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.nv-dtm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nv-dtm-field label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-dtm-field input,
.nv-dtm-field select {
    width: 100%;
    height: 40px;
    padding: 0 13px;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 13.5px/1 var(--nv-font);
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.nv-dtm-field input:focus,
.nv-dtm-field select:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dtm-hint {
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dtm-error {
    display: none;
    padding: 10px 12px;
    border-radius: 11px;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.4;
}

.nv-dtm-error.is-visible {
    display: block;
}

.nv-dtm-modal-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 22px 20px;
    border-top: 1px solid var(--nv-line);
}

.nv-dtm-confirm-text {
    margin: 0;
    font-size: 13.5px;
    color: var(--nv-ink-2);
    line-height: 1.5;
}

.nv-dtm-confirm-card {
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.nv-dtm-confirm-card strong {
    font-size: 13.5px;
    color: var(--nv-ink);
}

.nv-dtm-confirm-card span {
    font-size: 12px;
    color: var(--nv-muted);
}

@media (max-width: 760px) {
    .nv-dtm-summary {
        grid-template-columns: 1fr;
    }

    .nv-dtm-matrix-cell,
    .nv-dtm-matrix-head {
        text-align: right;
        width: auto;
    }
}
</style>

<div class="nv-dtm" id="nv-dtm-root">
    <!-- Summary Strip -->
    <div class="nv-dtm-summary">
        <div class="nv-card nv-dtm-stat">
            <span class="nv-dtm-stat__label">Active members</span>
            <strong class="nv-dtm-stat__value" id="nv-dtm-stat-active"><?= $dtmActiveCount ?></strong>
            <span class="nv-dtm-stat__sub"><?= $dtmE($dtmOrg) ?> &middot; <?= $dtmE($dtmPlan) ?></span>
        </div>
        <div class="nv-card nv-dtm-stat">
            <span class="nv-dtm-stat__label">Workspace roles</span>
            <strong class="nv-dtm-stat__value"><?= count($dtmRoles) ?></strong>
            <span class="nv-dtm-stat__sub">Owner, Developer, and Billing scopes</span>
        </div>
        <div class="nv-card nv-dtm-stat">
            <span class="nv-dtm-stat__label">Audit events recorded</span>
            <strong class="nv-dtm-stat__value" id="nv-dtm-stat-audit"><?= $dtmAuditCount ?></strong>
            <span class="nv-dtm-stat__sub">Includes live changes in this session</span>
        </div>
    </div>

    <!-- Underline Tabs synced to ?tab=members|roles|audit -->
    <div class="nv-tabs" role="tablist" aria-label="Team and audit sections" id="nv-dtm-tabs">
        <button
            type="button"
            role="tab"
            id="nv-dtm-tab-members"
            aria-controls="nv-dtm-panel-members"
            aria-selected="<?= $dtmActiveTab === 'members' ? 'true' : 'false' ?>"
            data-dtm-tab="members"
        >
            Members
            <span class="nv-tabs__badge" id="nv-dtm-badge-members"><?= $dtmActiveCount ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dtm-tab-roles"
            aria-controls="nv-dtm-panel-roles"
            aria-selected="<?= $dtmActiveTab === 'roles' ? 'true' : 'false' ?>"
            data-dtm-tab="roles"
        >
            Permissions
            <span class="nv-tabs__badge"><?= $dtmRoleCapCount ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dtm-tab-audit"
            aria-controls="nv-dtm-panel-audit"
            aria-selected="<?= $dtmActiveTab === 'audit' ? 'true' : 'false' ?>"
            data-dtm-tab="audit"
        >
            Audit trail
            <span class="nv-tabs__badge" id="nv-dtm-badge-audit"><?= $dtmAuditCount ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- TAB 1: MEMBERS -->
    <section
        class="nv-dtm-panel"
        id="nv-dtm-panel-members"
        role="tabpanel"
        aria-labelledby="nv-dtm-tab-members"
        <?= $dtmActiveTab === 'members' ? '' : 'hidden' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dtm-head-copy">
                    <h3>Team members</h3>
                    <p>Invite collaborators, adjust workspace roles, or revoke API access at any time.</p>
                </div>
                <div class="nv-tablehead__right">
                    <label class="nv-tablehead__search" aria-label="Search team members">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--nv-muted);flex:0 0 auto">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" id="nv-dtm-member-search" placeholder="Filter name or email...">
                    </label>
                    <button type="button" class="nv-dtm-btn-primary" id="nv-dtm-open-invite">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>Invite member</span>
                    </button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-dtm-members-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Role</th>
                            <th>Last active</th>
                            <th>Status</th>
                            <th style="text-align:right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dtm-members-body">
                        <?php foreach ($dtmTeam as $m):
                            $mId     = (string) ($m['id'] ?? '');
                            $mName   = (string) ($m['name'] ?? '');
                            $mEmail  = (string) ($m['email'] ?? '');
                            $mRole   = (string) ($m['role'] ?? 'Developer');
                            $mSeen   = (string) ($m['last_seen'] ?? 'Never');
                            $mStatus = (string) ($m['status'] ?? 'Active');
                            $isRev   = strcasecmp($mStatus, 'Revoked') === 0;
                        ?>
                        <tr data-member-id="<?= $dtmE($mId) ?>" class="<?= $isRev ? 'nv-dtm-row-revoked' : '' ?>">
                            <td data-label="Member">
                                <div class="nv-dtm-member">
                                    <span class="nv-dtm-avatar" aria-hidden="true"><?= $dtmE($dtmInitials($mName)) ?></span>
                                    <div class="nv-dtm-member__meta">
                                        <strong><?= $dtmE($mName) ?></strong>
                                        <span><?= $dtmE($mEmail) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Role">
                                <select
                                    class="nv-dtm-role-select"
                                    data-dtm-role-id="<?= $dtmE($mId) ?>"
                                    aria-label="Role for <?= $dtmE($mName) ?>"
                                    <?= $isRev ? 'disabled' : '' ?>
                                >
                                    <?php foreach ($dtmRoles as $roleOpt): ?>
                                        <option value="<?= $dtmE($roleOpt) ?>"<?= strcasecmp($mRole, $roleOpt) === 0 ? ' selected' : '' ?>>
                                            <?= $dtmE($roleOpt) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td data-label="Last active">
                                <span class="nv-dtm-muted"><?= $dtmE($mSeen) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $dtmE($dtmStatusPillClass($mStatus)) ?>"><?= $dtmE($mStatus) ?></span>
                            </td>
                            <td data-label="Actions" style="text-align:right">
                                <?php if ($isRev): ?>
                                    <span class="nv-dtm-revoked-label">Access revoked</span>
                                <?php else: ?>
                                    <button
                                        type="button"
                                        class="nv-dtm-btn-danger"
                                        data-dtm-revoke-id="<?= $dtmE($mId) ?>"
                                    >
                                        Revoke
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- TAB 2: PERMISSIONS MATRIX -->
    <section
        class="nv-dtm-panel"
        id="nv-dtm-panel-roles"
        role="tabpanel"
        aria-labelledby="nv-dtm-tab-roles"
        <?= $dtmActiveTab === 'roles' ? '' : 'hidden' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dtm-head-copy">
                    <h3>Role permissions matrix</h3>
                    <p>Compare capabilities granted to Owner, Developer, and Billing roles across this workspace.</p>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-dtm-matrix-table">
                    <thead>
                        <tr>
                            <th>Capability</th>
                            <th class="nv-dtm-matrix-head">Owner</th>
                            <th class="nv-dtm-matrix-head">Developer</th>
                            <th class="nv-dtm-matrix-head">Billing</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dtmRoleMatrix as $row):
                            $cap = (string) ($row['cap'] ?? '');
                            $flags = [
                                'Owner'     => !empty($row['owner']),
                                'Developer' => !empty($row['dev']),
                                'Billing'   => !empty($row['billing']),
                            ];
                        ?>
                        <tr>
                            <td data-label="Capability">
                                <strong style="font-weight:600;color:var(--nv-ink)"><?= $dtmE($cap) ?></strong>
                            </td>
                            <?php foreach ($flags as $colLabel => $allowed): ?>
                            <td class="nv-dtm-matrix-cell" data-label="<?= $dtmE($colLabel) ?>">
                                <?php if ($allowed): ?>
                                    <span class="nv-dtm-check" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </span>
                                    <span class="nv-dtm-sr">Allowed</span>
                                <?php else: ?>
                                    <span class="nv-dtm-dash" aria-hidden="true">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                                            <line x1="6" y1="12" x2="18" y2="12"/>
                                        </svg>
                                    </span>
                                    <span class="nv-dtm-sr">Not allowed</span>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-dtm-legend">
                <span>
                    <span class="nv-dtm-check" style="width:20px;height:20px" aria-hidden="true">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    Permitted for role
                </span>
                <span>
                    <span class="nv-dtm-dash" style="width:20px;height:20px" aria-hidden="true">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round">
                            <line x1="6" y1="12" x2="18" y2="12"/>
                        </svg>
                    </span>
                    Restricted
                </span>
            </div>
        </div>
    </section>

    <!-- TAB 3: AUDIT TRAIL -->
    <section
        class="nv-dtm-panel"
        id="nv-dtm-panel-audit"
        role="tabpanel"
        aria-labelledby="nv-dtm-tab-audit"
        <?= $dtmActiveTab === 'audit' ? '' : 'hidden' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dtm-head-copy">
                    <h3>Audit trail</h3>
                    <p>Chronological record of team, credential, webhook, and billing events.</p>
                </div>
                <div class="nv-tablehead__right">
                    <label class="nv-tablehead__search" aria-label="Search audit trail">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--nv-muted);flex:0 0 auto">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" id="nv-dtm-audit-search" placeholder="Search actor, action, IP...">
                    </label>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-dtm-audit-table">
                    <thead>
                        <tr>
                            <th>Event ID</th>
                            <th>Timestamp</th>
                            <th>Actor</th>
                            <th>Action</th>
                            <th>IP address</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dtm-audit-body">
                        <?php foreach ($dtmAudit as $ev):
                            $aId     = (string) ($ev['id'] ?? '');
                            $aDate   = (string) ($ev['date'] ?? '');
                            $aActor  = (string) ($ev['actor'] ?? '');
                            $aAction = (string) ($ev['action'] ?? '');
                            $aIp     = (string) ($ev['ip'] ?? '');
                            $aRes    = (string) ($ev['result'] ?? 'Completed');
                        ?>
                        <tr>
                            <td data-label="Event ID"><span class="nv-dtm-mono"><?= $dtmE($aId) ?></span></td>
                            <td data-label="Timestamp"><span class="nv-dtm-muted"><?= $dtmE($aDate) ?></span></td>
                            <td data-label="Actor"><strong style="font-weight:600;color:var(--nv-ink)"><?= $dtmE($aActor) ?></strong></td>
                            <td data-label="Action"><?= $dtmE($aAction) ?></td>
                            <td data-label="IP address"><span class="nv-dtm-mono"><?= $dtmE($aIp) ?></span></td>
                            <td data-label="Result"><span class="nv-pill <?= $dtmE($dtmStatusPillClass($aRes)) ?>"><?= $dtmE($aRes) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- INVITE MEMBER MODAL -->
<div class="nv-qmodal" id="nv-dtm-inv-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dtm-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dtm-inv-title">
        <div class="nv-dtm-modal-head">
            <div>
                <h3 id="nv-dtm-inv-title">Invite team member</h3>
                <p>Send a workspace invite with role-based permissions for <?= $dtmE($dtmOrg) ?>.</p>
            </div>
            <button type="button" class="nv-dtm-modal-close" data-dtm-close="nv-dtm-inv-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="nv-dtm-inv-form" novalidate>
            <div class="nv-dtm-modal-body">
                <div class="nv-dtm-error" id="nv-dtm-inv-err" role="alert"></div>

                <div class="nv-dtm-field">
                    <label for="nv-dtm-inv-name">Full name</label>
                    <input type="text" id="nv-dtm-inv-name" name="name" placeholder="e.g. Amaka Obi" required maxlength="80" autocomplete="off">
                </div>

                <div class="nv-dtm-field">
                    <label for="nv-dtm-inv-email">Work email</label>
                    <input type="email" id="nv-dtm-inv-email" name="email" placeholder="name@company.example" required maxlength="120" autocomplete="off">
                </div>

                <div class="nv-dtm-field">
                    <label for="nv-dtm-inv-role">Workspace role</label>
                    <select id="nv-dtm-inv-role" name="role">
                        <option value="Owner">Owner</option>
                        <option value="Developer" selected>Developer</option>
                        <option value="Billing">Billing</option>
                    </select>
                    <span class="nv-dtm-hint">You can change a member's role or revoke access later from the Members table.</span>
                </div>
            </div>

            <div class="nv-dtm-modal-foot">
                <button type="button" class="nv-dtm-btn-ghost" data-dtm-close="nv-dtm-inv-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-dtm-btn-primary" id="nv-dtm-inv-submit">Send invite</button>
            </div>
        </form>
    </div>
</div>

<!-- REVOKE CONFIRMATION MODAL -->
<div class="nv-qmodal" id="nv-dtm-revoke-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dtm-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dtm-revoke-title">
        <div class="nv-dtm-modal-head">
            <div>
                <h3 id="nv-dtm-revoke-title">Revoke member access</h3>
                <p>This action immediately disables their developer workspace permissions.</p>
            </div>
            <button type="button" class="nv-dtm-modal-close" data-dtm-close="nv-dtm-revoke-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="nv-dtm-modal-body">
            <div class="nv-dtm-error" id="nv-dtm-revoke-err" role="alert"></div>
            <p class="nv-dtm-confirm-text">Confirm that you want to revoke access for the following team member:</p>
            <div class="nv-dtm-confirm-card">
                <strong id="nv-dtm-revoke-name"></strong>
                <span id="nv-dtm-revoke-meta"></span>
            </div>
        </div>

        <div class="nv-dtm-modal-foot">
            <button type="button" class="nv-dtm-btn-ghost" data-dtm-close="nv-dtm-revoke-modal" style="height:38px;padding:0 16px">Cancel</button>
            <button type="button" class="nv-dtm-btn-danger-solid" id="nv-dtm-revoke-confirm">Confirm revoke</button>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const state = <?= $dtmStateJson ?>;
    const ROLES = ['Owner', 'Developer', 'Billing'];
    let pendingRevokeId = null;

    const $ = (id) => document.getElementById(id);

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function initials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        let out = '';
        for (const p of parts) {
            out += p.charAt(0).toUpperCase();
            if (out.length >= 2) break;
        }
        return out || 'TM';
    }

    function statusClass(status) {
        const s = String(status || '').trim().toLowerCase();
        if (s === 'active' || s === 'completed') return 'is-good';
        if (s === 'invited' || s === 'pending') return 'is-info';
        if (s === 'revoked' || s === 'failed') return 'is-bad';
        return 'is-warn';
    }

    function toast(msg, tone) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg, tone);
        }
    }

    async function apiCall(routeKey, payload) {
        if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
            return window.nvDevApi.dispatch(routeKey, payload);
        }
        return { ok: true, mode: 'preview', routeKey, payload };
    }

    function nowLabel() {
        const d = new Date();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        let h = d.getHours();
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        const m = String(d.getMinutes()).padStart(2, '0');
        return months[d.getMonth()] + ' ' + d.getDate() + ', ' + h + ':' + m + ' ' + ampm;
    }

    function nextAuditId() {
        let max = 308;
        state.audit.forEach((ev) => {
            const m = String(ev.id || '').match(/(\d+)$/);
            if (m) max = Math.max(max, parseInt(m[1], 10));
        });
        return 'AUD-' + (max + 1);
    }

    function nextMemberId() {
        let max = 4;
        state.members.forEach((mb) => {
            const m = String(mb.id || '').match(/(\d+)$/);
            if (m) max = Math.max(max, parseInt(m[1], 10));
        });
        return 'TM-' + String(max + 1).padStart(2, '0');
    }

    function appendAudit(action, result) {
        const entry = {
            id: nextAuditId(),
            date: nowLabel(),
            actor: state.actor || 'Workspace Owner',
            action: String(action || ''),
            ip: '102.89.32.14',
            result: result || 'Completed',
        };
        state.audit.unshift(entry);
        updateCounters();
        renderAudit();
    }

    function updateCounters() {
        const activeCount = state.members.filter((m) => String(m.status || '').toLowerCase() !== 'revoked').length;
        const auditCount = state.audit.length;
        const elActive = $('nv-dtm-stat-active');
        const elBadgeM = $('nv-dtm-badge-members');
        const elStatA = $('nv-dtm-stat-audit');
        const elBadgeA = $('nv-dtm-badge-audit');
        if (elActive) elActive.textContent = String(activeCount);
        if (elBadgeM) elBadgeM.textContent = String(activeCount);
        if (elStatA) elStatA.textContent = String(auditCount);
        if (elBadgeA) elBadgeA.textContent = String(auditCount);
    }

    /* Tabs synced to ?tab=members|roles|audit */
    const tabBar = $('nv-dtm-tabs');
    const tabBtns = Array.from(document.querySelectorAll('[data-dtm-tab]'));

    function positionTabLine(btn) {
        if (!tabBar || !btn) return;
        const line = tabBar.querySelector('.nv-tabs__line');
        if (!line) return;
        line.style.width = btn.offsetWidth + 'px';
        line.style.transform = 'translateX(' + btn.offsetLeft + 'px)';
    }

    function switchTab(tab, pushUrl) {
        const valid = ['members', 'roles', 'audit'].includes(tab) ? tab : 'members';
        state.activeTab = valid;
        tabBtns.forEach((btn) => {
            const on = btn.dataset.dtmTab === valid;
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
            const panel = $('nv-dtm-panel-' + btn.dataset.dtmTab);
            if (panel) panel.hidden = !on;
            if (on) positionTabLine(btn);
        });
        if (pushUrl && window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', valid);
            window.history.replaceState(null, '', url.toString());
        }
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.dtmTab, true));
    });
    window.addEventListener('resize', () => {
        const activeBtn = tabBtns.find((b) => b.getAttribute('aria-selected') === 'true');
        positionTabLine(activeBtn);
    });
    requestAnimationFrame(() => switchTab(state.activeTab, false));

    /* Modal helpers: Escape, backdrop click, close button */
    function openModal(id) {
        const el = $(id);
        if (!el) return;
        el.classList.add('is-open');
        el.setAttribute('aria-hidden', 'false');
        const focusable = el.querySelector('input:not([disabled]), select:not([disabled]), button:not([disabled])');
        if (focusable) requestAnimationFrame(() => focusable.focus());
    }

    function closeModal(id) {
        const el = $(id);
        if (!el) return;
        el.classList.remove('is-open');
        el.setAttribute('aria-hidden', 'true');
    }

    function closeAllModals() {
        closeModal('nv-dtm-inv-modal');
        closeModal('nv-dtm-revoke-modal');
        pendingRevokeId = null;
    }

    document.querySelectorAll('[data-dtm-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-dtm-close');
            if (target === 'nv-dtm-revoke-modal') pendingRevokeId = null;
            if (target) closeModal(target);
        });
    });

    ['nv-dtm-inv-modal', 'nv-dtm-revoke-modal'].forEach((id) => {
        const el = $(id);
        if (!el) return;
        el.addEventListener('click', (e) => {
            if (e.target === el) {
                if (id === 'nv-dtm-revoke-modal') pendingRevokeId = null;
                closeModal(id);
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });

    /* Render Members Table */
    const membersBody = $('nv-dtm-members-body');
    const memberSearch = $('nv-dtm-member-search');

    function renderMembers() {
        if (!membersBody) return;
        const q = String((memberSearch && memberSearch.value) || '').trim().toLowerCase();
        const rows = state.members.filter((m) => {
            if (!q) return true;
            const hay = [m.id, m.name, m.email, m.role, m.status].join(' ').toLowerCase();
            return hay.includes(q);
        });

        if (!rows.length) {
            membersBody.innerHTML = '<tr class="nv-dtm-empty"><td colspan="5">No team members match your filter.</td></tr>';
            return;
        }

        membersBody.innerHTML = rows.map((m) => {
            const isRev = String(m.status || '').toLowerCase() === 'revoked';
            const opts = ROLES.map((r) => (
                '<option value="' + esc(r) + '"' + (String(m.role || '').toLowerCase() === r.toLowerCase() ? ' selected' : '') + '>' + esc(r) + '</option>'
            )).join('');
            const actionHtml = isRev
                ? '<span class="nv-dtm-revoked-label">Access revoked</span>'
                : '<button type="button" class="nv-dtm-btn-danger" data-dtm-revoke-id="' + esc(m.id) + '">Revoke</button>';

            return ''
                + '<tr data-member-id="' + esc(m.id) + '" class="' + (isRev ? 'nv-dtm-row-revoked' : '') + '">'
                + '  <td data-label="Member">'
                + '    <div class="nv-dtm-member">'
                + '      <span class="nv-dtm-avatar" aria-hidden="true">' + esc(initials(m.name)) + '</span>'
                + '      <div class="nv-dtm-member__meta">'
                + '        <strong>' + esc(m.name) + '</strong>'
                + '        <span>' + esc(m.email) + '</span>'
                + '      </div>'
                + '    </div>'
                + '  </td>'
                + '  <td data-label="Role">'
                + '    <select class="nv-dtm-role-select" data-dtm-role-id="' + esc(m.id) + '" aria-label="Role for ' + esc(m.name) + '"' + (isRev ? ' disabled' : '') + '>' + opts + '</select>'
                + '  </td>'
                + '  <td data-label="Last active"><span class="nv-dtm-muted">' + esc(m.last_seen || 'Invite sent') + '</span></td>'
                + '  <td data-label="Status"><span class="nv-pill ' + esc(statusClass(m.status)) + '">' + esc(m.status) + '</span></td>'
                + '  <td data-label="Actions" style="text-align:right">' + actionHtml + '</td>'
                + '</tr>';
        }).join('');
    }

    if (memberSearch) {
        memberSearch.addEventListener('input', renderMembers);
    }

    /* Render Audit Table */
    const auditBody = $('nv-dtm-audit-body');
    const auditSearch = $('nv-dtm-audit-search');

    function renderAudit() {
        if (!auditBody) return;
        const q = String((auditSearch && auditSearch.value) || '').trim().toLowerCase();
        const rows = state.audit.filter((ev) => {
            if (!q) return true;
            const hay = [ev.id, ev.date, ev.actor, ev.action, ev.ip, ev.result].join(' ').toLowerCase();
            return hay.includes(q);
        });

        if (!rows.length) {
            auditBody.innerHTML = '<tr class="nv-dtm-empty"><td colspan="6">No audit events match your search.</td></tr>';
            return;
        }

        auditBody.innerHTML = rows.map((ev) => (
            '<tr>'
            + '  <td data-label="Event ID"><span class="nv-dtm-mono">' + esc(ev.id) + '</span></td>'
            + '  <td data-label="Timestamp"><span class="nv-dtm-muted">' + esc(ev.date) + '</span></td>'
            + '  <td data-label="Actor"><strong style="font-weight:600;color:var(--nv-ink)">' + esc(ev.actor) + '</strong></td>'
            + '  <td data-label="Action">' + esc(ev.action) + '</td>'
            + '  <td data-label="IP address"><span class="nv-dtm-mono">' + esc(ev.ip) + '</span></td>'
            + '  <td data-label="Result"><span class="nv-pill ' + esc(statusClass(ev.result)) + '">' + esc(ev.result) + '</span></td>'
            + '</tr>'
        )).join('');
    }

    if (auditSearch) {
        auditSearch.addEventListener('input', renderAudit);
    }

    /* Invite Member Flow */
    const invForm = $('nv-dtm-inv-form');
    const invErr = $('nv-dtm-inv-err');
    const invSubmit = $('nv-dtm-inv-submit');

    function showErr(el, msg) {
        if (!el) return;
        el.textContent = msg || '';
        el.classList.toggle('is-visible', Boolean(msg));
    }

    $('nv-dtm-open-invite')?.addEventListener('click', () => {
        showErr(invErr, '');
        if (invForm) invForm.reset();
        const roleEl = $('nv-dtm-inv-role');
        if (roleEl) roleEl.value = 'Developer';
        openModal('nv-dtm-inv-modal');
    });

    if (invForm) {
        invForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            showErr(invErr, '');

            const name = String(($('nv-dtm-inv-name')?.value) || '').trim();
            const email = String(($('nv-dtm-inv-email')?.value) || '').trim().toLowerCase();
            const role = String(($('nv-dtm-inv-role')?.value) || 'Developer');

            if (name.length < 2) {
                showErr(invErr, 'Please enter the member full name.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showErr(invErr, 'Please enter a valid email address.');
                return;
            }
            if (!ROLES.includes(role)) {
                showErr(invErr, 'Please choose a valid workspace role.');
                return;
            }
            const dup = state.members.find((m) => String(m.email || '').toLowerCase() === email && String(m.status || '').toLowerCase() !== 'revoked');
            if (dup) {
                showErr(invErr, 'An active or invited member with this email already exists.');
                return;
            }

            if (invSubmit) {
                invSubmit.disabled = true;
                invSubmit.textContent = 'Sending...';
            }

            try {
                await apiCall('team.invite', { name, email, role });
                const newMember = {
                    id: nextMemberId(),
                    name,
                    email,
                    role,
                    last_seen: 'Invite sent',
                    status: 'Invited',
                };
                state.members.push(newMember);
                updateCounters();
                renderMembers();
                appendAudit('Invited ' + name + ' (' + email + ') as ' + role, 'Completed');
                closeModal('nv-dtm-inv-modal');
                toast('Invite sent to ' + email, 'good');
            } catch (err) {
                showErr(invErr, (err && err.message) || 'Could not send invite. Please try again.');
            } finally {
                if (invSubmit) {
                    invSubmit.disabled = false;
                    invSubmit.textContent = 'Send invite';
                }
            }
        });
    }

    /* Inline Role Update & Revoke Trigger */
    if (membersBody) {
        membersBody.addEventListener('change', async (e) => {
            const sel = e.target.closest('select[data-dtm-role-id]');
            if (!sel) return;
            const id = sel.getAttribute('data-dtm-role-id');
            const member = state.members.find((m) => String(m.id) === String(id));
            if (!member) return;

            const prevRole = member.role;
            const nextRole = sel.value;
            if (prevRole === nextRole) return;

            sel.disabled = true;
            try {
                await apiCall('team.update_role', {
                    id: member.id,
                    email: member.email,
                    role: nextRole,
                    previous_role: prevRole,
                });
                member.role = nextRole;
                appendAudit('Changed role for ' + member.name + ' from ' + prevRole + ' to ' + nextRole, 'Completed');
                toast('Updated ' + member.name + ' to ' + nextRole, 'good');
            } catch (err) {
                sel.value = prevRole;
                toast((err && err.message) || 'Could not update role.', 'bad');
            } finally {
                if (String(member.status || '').toLowerCase() !== 'revoked') {
                    sel.disabled = false;
                }
            }
        });

        membersBody.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-dtm-revoke-id]');
            if (!btn) return;
            const id = btn.getAttribute('data-dtm-revoke-id');
            const member = state.members.find((m) => String(m.id) === String(id));
            if (!member || String(member.status || '').toLowerCase() === 'revoked') return;

            pendingRevokeId = member.id;
            showErr($('nv-dtm-revoke-err'), '');
            const nameEl = $('nv-dtm-revoke-name');
            const metaEl = $('nv-dtm-revoke-meta');
            if (nameEl) nameEl.textContent = member.name;
            if (metaEl) metaEl.textContent = member.email + ' · ' + member.role;
            openModal('nv-dtm-revoke-modal');
        });
    }

    const revokeConfirmBtn = $('nv-dtm-revoke-confirm');
    if (revokeConfirmBtn) {
        revokeConfirmBtn.addEventListener('click', async () => {
            const member = state.members.find((m) => String(m.id) === String(pendingRevokeId));
            if (!member) {
                closeModal('nv-dtm-revoke-modal');
                return;
            }
            showErr($('nv-dtm-revoke-err'), '');
            revokeConfirmBtn.disabled = true;
            revokeConfirmBtn.textContent = 'Revoking...';

            try {
                await apiCall('team.revoke', {
                    id: member.id,
                    email: member.email,
                    name: member.name,
                    role: member.role,
                });
                member.status = 'Revoked';
                member.last_seen = 'Revoked just now';
                updateCounters();
                renderMembers();
                appendAudit('Revoked workspace access for ' + member.name + ' (' + member.email + ')', 'Completed');
                closeModal('nv-dtm-revoke-modal');
                pendingRevokeId = null;
                toast('Revoked access for ' + member.name, 'good');
            } catch (err) {
                showErr($('nv-dtm-revoke-err'), (err && err.message) || 'Could not revoke member. Please try again.');
            } finally {
                revokeConfirmBtn.disabled = false;
                revokeConfirmBtn.textContent = 'Confirm revoke';
            }
        });
    }
})();
</script>
