<section class="hero" style="background:var(--grad-navy);color:#C9C2EC"><div class="container hero-grid">
  <div><nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="<?= url('/') ?>" style="color:#C9C2EC">Home</a></li><li><span aria-current="page">Developers</span></li></ol></nav>
  <h1 style="color:#fff">Build with the NESVRA catalogue</h1><p class="lead" style="color:#C9C2EC">Browse products, place orders and receive webhooks through a REST API. Test everything in the sandbox first.</p>
  <div class="flex wrap gap-12 mt-24"><a class="btn btn-accent btn-lg" href="<?= url('/onboarding/developer') ?>">Get sandbox access</a><a class="btn btn-outline-white btn-lg" href="<?= url('/developers/reference') ?>">API reference</a></div>
  <p class="small mt-16" style="color:#9AA6C0">Build in the sandbox, then request production access from your developer workspace.</p></div>
  <div class="code-block" aria-label="Example request"><span class="c-c"># Proposed: list eSIM plans for France</span>
curl https://api.example.com/v1/esim/plans?country=FR \
  -H "Authorization: Bearer <span class="c-s">nv_test_****</span>"

<span class="c-c"># Example response</span>
{
  <span class="c-k">"data"</span>: [{ <span class="c-k">"id"</span>: <span class="c-s">"ESM-1A2B3C"</span>, <span class="c-k">"name"</span>: <span class="c-s">"France 5 GB"</span>,
             <span class="c-k">"data_gb"</span>: 5, <span class="c-k">"days"</span>: 15,
             <span class="c-k">"price"</span>: { <span class="c-k">"amount"</span>: <span class="c-s">"11.00"</span>, <span class="c-k">"currency"</span>: <span class="c-s">"USD"</span> } }],
  <span class="c-k">"meta"</span>: { <span class="c-k">"page"</span>: 1, <span class="c-k">"per_page"</span>: 20 }
}</div>
</div></section>
<section class="section section-white"><div class="container grid g-4">
<?php foreach (['getting-started' => ['rocket-line', 'Getting started'], 'authentication' => ['key-2-line', 'Authentication'], 'reference' => ['book-open-line', 'API reference'], 'webhooks' => ['webhook-line', 'Webhooks'], 'catalogue' => ['store-3-line', 'Product API catalogue'], 'use-cases' => ['lightbulb-line', 'Use cases'], 'sdks' => ['code-box-line', 'Code examples'], 'errors' => ['error-warning-line', 'Error codes'], 'rate-limits' => ['speed-line', 'Rate limits'], 'sandbox' => ['flask-line', 'Sandbox'], 'status' => ['pulse-line', 'API status'], 'faqs' => ['question-line', 'Developer FAQs']] as $s => $d): ?>
  <a class="card card-hover card-pad flex items-center gap-12" href="<?= url('/developers/' . $s) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble ib-purple"><?= icon($d[0]) ?></span><strong><?= e($d[1]) ?></strong></a>
<?php endforeach; ?>
</div></section>
<?php partial('sales-sections', ['key' => 'developers']); ?>
