<?php $link = abs_url('/register') . '?ref=ADA-OK42'; $rows = db()->dataset('referrals')['rows']; ?>
<div class="grid" style="grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:24px">
  <div class="card card-pad-lg" style="background:var(--grad-warm);color:#fff;border:0"><h2 style="color:#fff;font-size:1.3rem">Your referral link</h2><p style="opacity:.9">Friends who join with your link and place a first order earn you a reward. See the programme rules for eligibility.</p>
    <div class="flex gap-8 mt-16 wrap"><input class="input mono" readonly value="<?= e($link) ?>" aria-label="Your referral link" style="flex:1;min-width:200px"><button class="btn btn-white" data-copy="<?= e($link) ?>"><?= icon('file-copy-line') ?>Copy</button></div>
    <div class="grid g-3 mt-24"><div><div class="small" style="opacity:.85">Invited</div><strong style="font-size:1.6rem"><?= count($rows) ?></strong></div><div><div class="small" style="opacity:.85">Ordered</div><strong style="font-size:1.6rem"><?= count(array_filter($rows, fn($r) => $r['first_order'])) ?></strong></div><div><div class="small" style="opacity:.85">Earned</div><strong style="font-size:1.6rem"><?= money(array_sum(array_column(array_filter($rows, fn($r) => $r['status'] === 'Paid'), 'reward'))) ?></strong></div></div></div>
  <?= data_table(['id' => 'refs', 'columns' => db()->dataset('referrals')['columns'], 'rows' => $rows, 'filters' => ['status'], 'idKey' => 'id'], 'People you invited') ?>
</div>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.4fr"]{grid-template-columns:1fr!important}}</style>
