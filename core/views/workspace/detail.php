<?php
$wsAll = db()->workspaces(); $wsD = $wsAll[$ws]; $it = $item; $id = $params['id'] ?? '';
$ds = db()->dataset($it['ds']); $r = db()->record($it['ds'], $id);
$loadFailed = !$r && db()->live() && db()->errors;
if (!$r) { http_response_code($loadFailed ? 503 : 404); }
$base = rtrim($wsD['base'] . '/' . $it['slug'], '/');
page_meta(['title' => ($r ? $id : ($loadFailed ? 'Record unavailable' : 'Record not found')) . ' · ' . $it['label']]);
$status = $r['status'] ?? ($r['outcome'] ?? ($r['result'] ?? null));
$amountKey = null; foreach (['amount', 'value', 'gross', 'net', 'sale_value'] as $k) if (isset($r[$k])) { $amountKey = $k; break; }
?>
<div class="ws-head"><div>
  <nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="<?= url($wsD['base']) ?>"><?= e($wsD['short']) ?></a></li><li><a href="<?= url($base) ?>"><?= e($it['label']) ?></a></li><li><span aria-current="page"><?= e($id) ?></span></li></ol></nav>
  <h1 class="mono" style="font-family:var(--font-head)"><?= e($id) ?></h1><p><?= $r ? e($it['label']) . ' record' : ($loadFailed ? 'This record could not be loaded right now. Nothing has changed; please reload in a moment.' : 'We could not find this record.') ?></p></div>
  <div class="flex gap-8 wrap"><a class="btn btn-sm" href="<?= url($base) ?>"><?= icon('arrow-left-line', 'flip-rtl') ?>Back to list</a></div></div>
<?php if (!$r): ?>
  <div class="card"><?= empty_state('Record not found', 'It may have been removed, or the link is wrong.', 'file-search-line', '<a class="btn btn-primary" href="' . url($base) . '">Back to ' . e(strtolower($it['label'])) . '</a>') ?></div>
<?php else: ?>
<div class="grid items-start" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:24px">
  <div class="grid gap-16">
    <div class="card card-pad-lg">
      <div class="flex justify-between items-start wrap gap-12 mb-16"><div><?php if ($status): ?><?= badge($status) ?><?php endif; ?></div><?php if ($amountKey): ?><div class="text-right"><div class="xs muted"><?= e(ucfirst(str_replace('_', ' ', $amountKey))) ?></div><div style="font-family:var(--font-head);font-size:1.8rem;font-weight:800"><?= money($r[$amountKey]) ?></div></div><?php endif; ?></div>
      <dl class="kv">
      <?php foreach ($ds['all_columns'] as $c): $v = $r[$c['k']] ?? ''; ?>
        <dt><?= e($c['l']) ?></dt><dd><?php if ($c['t'] === 'status') echo badge((string) $v); elseif ($c['t'] === 'money') echo money($v); elseif ($c['t'] === 'bool') echo $v ? 'Yes' : 'No'; elseif ($c['t'] === 'mono') echo '<span class="mono">' . e($v) . '</span>'; elseif ($c['t'] === 'pct') echo e($v) . '%'; else echo e($v); ?></dd>
      <?php endforeach; ?>
      </dl>
    </div>
    <div class="card card-pad"><h2 style="font-size:1.05rem">Activity timeline</h2>
      <ul class="timeline mt-16">
        <li class="is-done">Record created<time><?= e($r['date'] ?? ($r['submitted'] ?? ($r['created'] ?? ''))) ?></time></li>
        <?php if (in_array($status, ['Pending', 'Processing', 'Unknown', 'In review', 'Awaiting approval', 'Open', 'In progress', 'Requested', 'Under review'], true)): ?>
        <li class="is-current"><?= $status === 'Unknown' ? 'Status check with provider required before any retry' : 'Waiting for the next step' ?><time>Now</time></li>
        <?php elseif (in_array($status, ['Failed', 'Rejected', 'Cancelled', 'Declined', 'Blocked'], true)): ?>
        <li class="is-fail">Ended as <?= e(strtolower($status)) ?><time><?= e($r['updated'] ?? ($r['date'] ?? '')) ?></time></li>
        <?php else: ?><li class="is-done">Completed<time><?= e($r['updated'] ?? ($r['date'] ?? '')) ?></time></li><?php endif; ?>
      </ul></div>
  </div>
  <div class="grid gap-16">
    <div class="card card-pad"><h2 style="font-size:1.05rem">Actions</h2><div class="grid gap-8 mt-8">
      <?php if (in_array($ws, ['admin', 'ops'], true)): ?>
        <?php if ($status === 'Unknown'): ?><button class="btn btn-primary" data-confirm="Check status with the provider?" data-confirm-endpoint="admin.providers.test" data-confirm-body="Queries the provider for the final result. No retry happens until the result is known." data-requires-role="super_admin,operations,ops_agent,supervisor">Check provider status</button><?php endif; ?>
        <?php if (in_array($status, ['Failed'], true)): ?><button class="btn btn-primary" data-confirm="Retry fulfilment?" data-confirm-endpoint="admin.orders.retry" data-confirm-body="Allowed only after a status check confirms the first attempt failed. A reason is required and recorded." data-requires-role="super_admin,operations,ops_agent,supervisor">Retry with safeguards</button><?php endif; ?>
        <?php if (in_array($status, ['Awaiting approval', 'Requested', 'In review', 'Under review', 'Pending'], true)): ?><button class="btn btn-primary" data-confirm="Approve this item?" data-confirm-status="Approved" data-confirm-done="Approval recorded. Any second approval required by policy is now requested." data-confirm-body="Approval is recorded with your name and time. A second approver may be required." data-requires-role="super_admin,finance,compliance,finance_ops,supervisor">Approve</button><button class="btn btn-danger" data-confirm="Reject this item?" data-confirm-status="Rejected" data-confirm-done="Rejection recorded in the activity log." data-confirm-body="Your decision and reason are recorded with your name and time." data-requires-role="super_admin,finance,compliance,finance_ops,supervisor">Reject</button><?php endif; ?>
        <button class="btn" data-confirm="Escalate this record?" data-confirm-body="Creates a case for the specialist team with this record attached.">Escalate</button>
      <?php else: ?>
        <?php if (isset($r['code'])): ?><button class="btn btn-primary" data-reveal-code="<?= e($id) ?>" data-stepup="code_reveal">Reveal code</button><?php endif; ?>
        <a class="btn" href="<?= url('/support/new') ?>">Get help with this</a>
      <?php endif; ?>
      <button class="btn" data-print><?= icon('printer-line') ?>Print</button>
      <button class="btn" data-copy="<?= e($id) ?>"><?= icon('file-copy-line') ?>Copy reference</button>
    </div></div>
    <?php if (in_array($ws, ['admin', 'ops', 'merchant', 'corporate'], true)): ?>
    <div class="card card-pad" data-notes="<?= e($ws . '-' . $id) ?>"><h2 style="font-size:1.05rem">Internal notes</h2><form class="mt-8"><label class="sr-only" for="note-<?= e($id) ?>">Add a note</label><textarea class="textarea" id="note-<?= e($id) ?>" rows="3" placeholder="Visible to staff only. Do not paste card numbers or codes."></textarea><button class="btn btn-sm mt-8" type="submit">Add note</button></form><ul class="timeline mt-16" data-notes-list></ul></div>
    <?php endif; ?>
    <div class="card card-pad"><h2 style="font-size:1.05rem">Audit</h2><p class="small muted mb-0">Every view and change to this record is written to the audit log with the staff member, time and IP address.</p></div>
  </div>
</div>
<style>@media (max-width:1020px){.ws-content>.grid[style*="1.5fr"]{grid-template-columns:1fr!important}}</style>
<?php endif; ?>
