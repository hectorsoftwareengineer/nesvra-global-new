<?php $cur = currencies(); ?>
<div class="grid items-start" style="grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:24px">
<form class="card card-pad-lg" data-validate data-fx data-endpoint="wallet.fx.execute" data-stepup="transfer" data-success="Conversion complete.">
  <div class="form-grid">
    <div class="field"><label for="fx-from">From</label><select class="select" id="fx-from" name="from"><?php foreach ($cur as $c => $d): ?><option<?= $c === 'USD' ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="fx-to">To</label><select class="select" id="fx-to" name="to"><?php foreach ($cur as $c => $d): ?><option<?= $c === 'NGN' ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
    <div class="field full"><label for="fx-amt">Amount</label><input class="input" id="fx-amt" name="amount" type="number" min="1" step="0.01" required value="100"></div>
  </div>
  <div class="card mt-16" style="background:var(--soft);border:0"><div class="card-body" style="padding:14px 18px"><div class="summary-row"><span>Indicative rate, includes spread</span><span data-fx-rate>-</span></div><div class="summary-row"><span>Fee</span><span>None</span></div><div class="summary-row total"><span>You get</span><span data-fx-out>-</span></div></div></div>
  <button class="btn btn-primary mt-16" type="submit">Get quote</button>
</form>
<?= data_table(['id' => 'fx', 'columns' => db()->dataset('fx_rates')['columns'], 'rows' => db()->dataset('fx_rates')['rows'], 'idKey' => 'code', 'per' => 10], 'Indicative rates') ?>
</div>
<script type="application/json" id="fx-rates"><?= json_script(array_map(fn($c) => $c['rate'], $cur)) ?></script>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.2fr"]{grid-template-columns:1fr!important}}</style>
