<?php
/**
 * Authentication screens. Every form submits through NV.api (assets/js/api.js) via assets/js/platform.js
 * (data-auth="..."). In walkthrough access mode the local adapter accepts well-formed input so every screen
 * can be reviewed; in live mode the backend identity service decides. No real account is created and no
 * message is sent by this frontend on its own.
 */
$s = $screen;
$next = oauth_safe_next($_GET['next'] ?? null);
$H = function (string $title, string $sub = '') { return '<h1 class="auth-title">' . e($title) . '</h1>' . ($sub ? '<p class="muted">' . e($sub) . '</p>' : ''); };
$otp = function (string $label = '6-digit code') {
    $h = '<div class="field"><span class="label" id="otp-l">' . e($label) . '</span><div class="otp-inputs" role="group" aria-labelledby="otp-l">';
    for ($i = 1; $i <= 6; $i++) $h .= '<input inputmode="numeric" maxlength="1" aria-label="Digit ' . $i . '" autocomplete="' . ($i === 1 ? 'one-time-code' : 'off') . '">';
    return $h . '</div><input type="hidden" name="otp"></div>';
};
$resend = '<div class="flex justify-between items-center wrap gap-8"><span class="xs muted" data-otp-expiry></span><button type="button" class="link-btn small" data-otp-resend>Request a new code</button></div>';
$oauthMsg = (is_string($_GET['oauth'] ?? null) && is_string($_GET['provider'] ?? null)) ? oauth_message($_GET['oauth'], $_GET['provider']) : '';
switch ($s):
case 'login': ?>
  <?= $H('Welcome back', 'Sign in to your NESVRA account.') ?>
  <?php if ($oauthMsg): ?><?= notice('warning', '<p>' . e($oauthMsg) . '</p>', 'error-warning-line') ?><div class="mb-16"></div><?php endif; ?>
  <?php if (isset($_GET['reset'])): ?><?= notice('success', '<p>Your password has been changed. Sign in with your new password.</p>', 'checkbox-circle-line') ?><div class="mb-16"></div><?php endif; ?>
  <?php $ob = oauth_buttons('login', $next); if ($ob !== ''): ?><?= $ob ?><div class="divider-text"><span>or sign in with email</span></div><?php endif; ?>
  <form data-validate data-auth="login" data-next="<?= e(url($next)) ?>" class="grid gap-16"><div data-fail-panel hidden></div>
    <?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'username', 'id' => 'lg-email']) ?>
    <?= field('password', 'Password', 'password', ['required' => true, 'autocomplete' => 'current-password', 'id' => 'lg-pw']) ?>
    <div class="flex justify-between items-center wrap gap-8"><label class="check small"><input type="checkbox" name="remember">Keep me signed in on this device</label><a class="small" href="<?= url('/forgot-password') ?>">Forgot password?</a></div>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in</button>
  </form>
  <button type="button" class="btn btn-block mt-16" data-passkey="login"><?= icon('fingerprint-line') ?>Sign in with a passkey</button>
  <p class="small text-center mt-16">New to NESVRA? <a href="<?= url('/register') ?>">Create an account</a></p>
  <?php if (access_mode() === 'walkthrough'): ?><p class="xs muted text-center">Staff, partners and business users sign in here too and choose their workspace after verification.</p><?php endif; ?>
<?php break; case 'register': ?>
  <?= $H('Create your account', 'It takes about two minutes. You can add a business account later.') ?>
  <?php if ($oauthMsg): ?><?= notice('warning', '<p>' . e($oauthMsg) . '</p>', 'error-warning-line') ?><div class="mb-16"></div><?php endif; ?>
  <?php $ob = oauth_buttons('register'); if ($ob !== ''): ?><?= $ob ?><div class="divider-text"><span>or sign up with email</span></div><?php endif; ?>
  <form data-validate data-auth="register" data-next="<?= e(url('/register/account-type')) ?>" class="grid gap-16" data-draft="register"><div data-fail-panel hidden></div>
    <div class="form-grid"><?= field('first', 'First name', 'text', ['required' => true, 'autocomplete' => 'given-name']) ?><?= field('last', 'Last name', 'text', ['required' => true, 'autocomplete' => 'family-name']) ?></div>
    <?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email', 'id' => 'rg-email']) ?>
    <?= field('country', 'Country of residence', 'select', ['required' => true, 'options' => country_options(), 'id' => 'rg-country', 'selected' => market() !== 'GLOBAL' ? market() : null, 'hint' => 'Sets your default currency, phone code and the services available to you.']) ?>
    <div class="field"><label for="rg-phone">Mobile number <span class="req" aria-hidden="true">*</span></label><div class="phone-group"><select class="select" id="rg-dial" name="dial" aria-label="Country calling code" data-dial-for="rg-country"><?php foreach (dial_options() as $code => $l): ?><option value="<?= e($code) ?>" data-dial="<?= e($GLOBALS['NV_DATA']['world'][$code]['dial'] ?? '') ?>"<?= $code === market() ? ' selected' : '' ?>><?= e($code === '' ? $l : ($GLOBALS['NV_DATA']['world'][$code]['dial'] . ' ' . $GLOBALS['NV_DATA']['world'][$code]['name'])) ?></option><?php endforeach; ?></select><input class="input" type="tel" id="rg-phone" name="phone" required pattern="[0-9 ]{6,14}" data-msg-pattern="Enter the number without the country code, 6 to 14 digits." autocomplete="tel-national" inputmode="tel"></div><span class="hint">We send security codes and sign-in alerts to this number.</span></div>
    <?= field('password', 'Password', 'password', ['required' => true, 'password_rules' => true, 'autocomplete' => 'new-password', 'id' => 'rg-pw', 'hint' => '10 or more characters with upper and lower case letters and a number.']) ?>
    <div class="pw-meter" data-pw-meter="rg-pw" aria-live="polite"><span></span><small></small></div>
    <?= field('password2', 'Confirm password', 'password', ['required' => true, 'autocomplete' => 'new-password', 'data-match' => 'rg-pw', 'id' => 'rg-pw2']) ?>
    <div class="field"><label class="check" for="rg-t"><input type="checkbox" id="rg-t" name="terms" required>I agree to the <a href="<?= url('/legal/terms') ?>">Terms</a> and have read the <a href="<?= url('/legal/privacy') ?>">Privacy Policy</a>.</label></div>
    <div class="field"><label class="check" for="rg-m"><input type="checkbox" id="rg-m" name="marketing">Send me offers and product news (optional).</label></div>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Create account</button>
  </form>
  <p class="small text-center mt-16">Already have an account? <a href="<?= url('/login') ?>">Sign in</a></p>
<?php break; case 'account-type': ?>
  <?= $H('How will you use NESVRA?', 'Choose the account that fits. You can add another account type later.') ?>
  <form data-validate class="grid gap-16" id="acct-form">
    <fieldset style="border:0;padding:0;margin:0"><legend class="sr-only">Account type</legend><div class="acct-type">
    <?php foreach ([['customer', 'Personal', 'Buy for yourself, family and friends.', 'user-smile-line', '/verify-email?next=/onboarding/customer/profile'], ['agent', 'Agent', 'Sell to customers and earn commission.', 'user-star-line', '/verify-email?next=/onboarding/agent/application'], ['merchant', 'Merchant', 'Sell through your store, app or API.', 'store-2-line', '/verify-email?next=/onboarding/merchant/application'], ['corporate', 'Corporate', 'Buy in bulk and reward your team.', 'building-2-line', '/verify-email?next=/onboarding/corporate/application'], ['developer', 'Developer', 'Integrate the NESVRA API.', 'code-s-slash-line', '/verify-email?next=/onboarding/developer']] as $i => $a): ?>
      <label><input type="radio" name="type" value="<?= e($a[0]) ?>" data-next-url="<?= e(url(strtok($a[4], '?'), ['next' => substr($a[4], strpos($a[4], '=') + 1)])) ?>"<?= $i === 0 ? ' checked' : '' ?>><span class="icon-bubble ib-purple"><?= icon($a[3]) ?></span><strong><?= e($a[1]) ?></strong><span class="xs muted"><?= e($a[2]) ?></span></label>
    <?php endforeach; ?></div></fieldset>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Continue</button>
  </form>
<?php break; case 'verify-email': ?>
  <div class="auth-illus"><?= icon('mail-check-line') ?></div>
  <?= $H('Verify your email', 'Enter the 6-digit code from the verification email for your account. Codes expire after 5 minutes.') ?>
  <p class="small"><strong data-auth-email>your email address</strong> · <a href="<?= url('/register') ?>">Change</a></p>
  <form data-validate data-otp data-auth="verify" data-channel="email" data-next="<?= e(url('/verify-phone', ['next' => $next])) ?>" class="grid gap-16"><div data-fail-panel hidden></div>
    <?= $otp('Email verification code') ?><?= $resend ?>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Verify email</button>
  </form>
  <p class="xs muted mt-16">Can't find it? Check spam or promotions folders, then request a new code. We never ask for this code by phone or chat.</p>
<?php break; case 'verify-phone': ?>
  <div class="auth-illus"><?= icon('smartphone-line') ?></div>
  <?= $H('Verify your phone', 'We use your phone for security codes and sign-in alerts.') ?>
  <form data-validate data-auth="send-code" data-channel="sms" data-next="<?= e(url('/verify-code', ['next' => $next])) ?>" class="grid gap-16"><div data-fail-panel hidden></div>
    <div class="field"><label for="vp-phone">Mobile number <span class="req" aria-hidden="true">*</span></label><div class="phone-group"><select class="select" id="vp-dial" name="dial" aria-label="Country calling code"><?php foreach (dial_options() as $code => $l): if ($code === '') continue; ?><option value="<?= e($code) ?>"<?= $code === (market() === 'GLOBAL' ? 'NG' : market()) ? ' selected' : '' ?>><?= e($GLOBALS['NV_DATA']['world'][$code]['dial'] . ' ' . $GLOBALS['NV_DATA']['world'][$code]['name']) ?></option><?php endforeach; ?></select><input class="input" type="tel" id="vp-phone" name="phone" required pattern="[0-9 ]{6,14}" data-msg-pattern="Enter the number without the country code, 6 to 14 digits." autocomplete="tel-national" inputmode="tel"></div></div>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Send code by SMS</button>
  </form>
  <p class="small text-center mt-16"><a href="<?= url($next) ?>">Skip for now</a> · you can verify your phone later in Security.</p>
<?php break; case 'verify-code': case 'two-factor': case 'challenge': ?>
  <div class="auth-illus"><?= icon($s === 'challenge' ? 'shield-flash-line' : 'shield-keyhole-line') ?></div>
  <?= $H($s === 'challenge' ? 'Confirm this new device' : ($s === 'two-factor' ? 'Two-step verification' : 'Enter your code'), $s === 'challenge' ? 'This sign-in is from a device or location we have not seen before, so we need to confirm it is you.' : ($s === 'two-factor' ? 'Enter the code from your authenticator app, or choose another method.' : 'Enter the 6-digit code from the text message for your account.')) ?>
  <?php if ($s !== 'verify-code'): ?><div class="flex wrap gap-8 mb-16" role="group" aria-label="Verification method" data-otp-methods><?php foreach (cfg('security.methods') as $k => $l): ?><button type="button" class="chip<?= $k === 'totp' ? ' is-active' : '' ?>" aria-pressed="<?= $k === 'totp' ? 'true' : 'false' ?>" data-otp-method="<?= e($k) ?>"><?= e($l) ?></button><?php endforeach; ?></div><?php endif; ?>
  <form data-validate data-otp data-auth="<?= $s === 'verify-code' ? 'verify' : 'two-factor' ?>" data-channel="<?= $s === 'verify-code' ? 'sms' : 'totp' ?>" data-next="<?= e(url($s === 'verify-code' ? ($next === '/workspaces' ? '/onboarding/customer/profile' : $next) : $next)) ?>" class="grid gap-16"><div data-fail-panel hidden></div>
    <?= $otp() ?><?= $resend ?>
    <?php if ($s !== 'verify-code'): ?><label class="check small"><input type="checkbox" name="trust_device">Trust this device for <?= (int) cfg('security.trusted_device_days', 30) ?> days</label><?php endif; ?>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Verify</button>
  </form>
  <p class="small text-center mt-16"><?php if ($s !== 'verify-code'): ?><a href="<?= url('/two-factor/recovery', ['next' => $next]) ?>">Use a recovery code</a> · <?php endif; ?><a href="<?= url('/help/account') ?>">Lost access to your codes?</a></p>
<?php break; case 'recovery': ?>
  <?= $H('Use a recovery code', 'Each code works once. You saved them when you turned on 2-step verification.') ?>
  <form data-validate data-auth="recovery" data-next="<?= e(url($next)) ?>" class="grid gap-16"><div data-fail-panel hidden></div><?= field('code', 'Recovery code', 'text', ['required' => true, 'pattern' => '[A-Za-z0-9]{4}-?[A-Za-z0-9]{4}', 'data-msg-pattern' => 'Recovery codes look like ABCD-1234.', 'autocomplete' => 'off', 'id' => 'rc-code']) ?><button class="btn btn-primary btn-lg btn-block" type="submit">Sign in</button></form>
  <?= notice('info', '<p>After signing in with a recovery code, generate a new set of codes in Security. Used codes stop working straight away.</p>') ?>
<?php break; case 'forgot': ?>
  <?= $H('Forgot your password?', 'Enter the email address for your account. If an account exists, we send a link to choose a new password.') ?>
  <form data-validate data-auth="forgot" class="grid gap-16"><div data-fail-panel hidden></div><?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email', 'id' => 'fp-email']) ?><button class="btn btn-primary btn-lg btn-block" type="submit">Send reset link</button>
    <div data-success-panel hidden tabindex="-1"><?= notice('success', '<p>If an account exists for that address, a password reset link is on its way. It expires in 30 minutes and works once.</p><p class="mb-0"><a href="' . url('/reset-password') . '">I have a reset link</a></p>', 'mail-check-line') ?></div></form>
  <p class="small text-center mt-16"><a href="<?= url('/login') ?>">Back to sign in</a></p>
<?php break; case 'reset': ?>
  <?= $H('Choose a new password', 'Use one you do not use anywhere else. You will be signed out of other devices.') ?>
  <form data-validate data-auth="reset" data-next="<?= e(url('/login', ['reset' => 1])) ?>" class="grid gap-16"><div data-fail-panel hidden></div><?= field('password', 'New password', 'password', ['required' => true, 'password_rules' => true, 'autocomplete' => 'new-password', 'id' => 'rs-pw']) ?><div class="pw-meter" data-pw-meter="rs-pw" aria-live="polite"><span></span><small></small></div><?= field('password2', 'Confirm new password', 'password', ['required' => true, 'data-match' => 'rs-pw', 'autocomplete' => 'new-password', 'id' => 'rs-pw2']) ?><button class="btn btn-primary btn-lg btn-block" type="submit">Save password</button></form>
<?php break; case 'devices': ?>
  <?= $H('Trusted devices and passkeys', 'Trusted devices can skip some sign-in checks. Money movements always need a code.') ?>
  <div class="card"><?php foreach (db()->dataset('devices')['rows'] as $d): ?><div class="list-row" style="padding:14px 16px" data-record="<?= e($d['id'] ?? $d['name']) ?>"><?= icon('device-line') ?><div class="grow"><strong class="small"><?= e($d['name']) ?></strong><div class="xs muted">Last used <?= e($d['last']) ?></div></div><?= badge($d['status']) ?><button class="btn btn-xs" data-confirm="Remove this device?" data-confirm-remove data-confirm-done="Device removed. It will need a code at the next sign-in.">Remove</button></div><?php endforeach; ?></div>
  <h2 class="mt-24" style="font-size:1.1rem">Passkeys</h2><div class="card card-pad" data-passkey-list><p class="small muted mb-0">No passkeys yet. A passkey lets you sign in with your face, fingerprint or device PIN instead of a password.</p></div>
  <button class="btn btn-primary btn-block mt-16" data-passkey="register"><?= icon('fingerprint-line') ?>Add a passkey</button>
<?php break; case 'expired': ?>
  <div class="text-center"><div class="auth-illus center-x"><?= icon('time-line') ?></div><?= $H('Your session expired', 'For your security we signed you out after a period of inactivity. Anything you were typing in a form on this device has been kept.') ?><a class="btn btn-primary btn-lg" href="<?= url('/login', ['next' => $next]) ?>">Sign in again</a></div>
<?php break; case 'restricted': ?>
  <div class="text-center"><div class="auth-illus center-x" style="color:var(--pink)"><?= icon('lock-line') ?></div><?= $H('Your account is restricted', 'Some features are paused while we review your account. You can still see your orders and receipts.') ?>
  <div class="card card-pad text-left mt-16"><dl class="kv small"><dt>Reason</dt><dd>Verification documents needed</dd><dt>What you can do</dt><dd>Upload the requested documents or contact support.</dd><dt>Still available</dt><dd>Order history, receipts, support</dd></dl></div>
  <div class="flex gap-8 justify-center mt-16"><a class="btn btn-primary" href="<?= url('/app/verification') ?>">Upload documents</a><a class="btn" href="<?= url('/support/new') ?>">Contact support</a></div></div>
<?php break; case 'close': ?>
  <?= $H('Close your account', 'We are sorry to see you go. Closing is permanent.') ?>
  <?= notice('warning', '<ul class="mb-0" style="padding-left:1.2em"><li>Any wallet balance must be withdrawn first where wallets are available.</li><li>Undelivered orders must be completed or refunded.</li><li>We keep records the law requires us to keep.</li></ul>', 'error-warning-line') ?>
  <form data-validate data-endpoint="me.close" data-stepup="account_close" class="grid gap-16 mt-16" data-success="Closure requested. We will email you to confirm before the account is closed."><div data-fail-panel hidden></div><?= field('reason', 'Why are you leaving? (optional)', 'select', ['options' => ['' => 'Choose', 'not_needed' => 'I no longer need it', 'privacy' => 'Privacy concerns', 'other' => 'Other']]) ?><?= field('confirm', 'Type CLOSE to confirm', 'text', ['required' => true, 'pattern' => 'CLOSE', 'data-msg-pattern' => 'Type CLOSE in capital letters.']) ?><button class="btn btn-danger btn-block" type="submit">Request account closure</button></form>
<?php break; case 'link': ?>
  <?php $prov = oauth_providers()[$_GET['provider'] ?? ''] ?? null; ?>
  <div class="auth-illus"><?= icon('links-line') ?></div>
  <?= $H('You already have an account', 'An account already uses ' . (is_string($_GET['email'] ?? null) && $_GET['email'] !== '' ? $_GET['email'] : 'this email address') . '. Sign in with your password once to link ' . ($prov['label'] ?? 'this provider') . ', then you can use either.') ?>
  <form data-validate data-auth="link" data-next="<?= e(url('/workspaces')) ?>" class="grid gap-16"><div data-fail-panel hidden></div><?= field('password', 'Your NESVRA password', 'password', ['required' => true, 'autocomplete' => 'current-password', 'id' => 'ln-pw']) ?><input type="hidden" name="provider" value="<?= e($_GET['provider'] ?? '') ?>"><button class="btn btn-primary btn-lg btn-block" type="submit">Link and sign in</button></form>
  <p class="small text-center mt-16"><a href="<?= url('/login') ?>">Use a different account</a></p>
<?php break; endswitch; ?>
<p class="xs muted text-center mt-24"><a href="<?= url('/') ?>">Back to NESVRA</a> · <a href="<?= url('/help/account') ?>">Account help</a> · <a href="<?= url('/security') ?>">Security</a> · <a href="<?= url('/legal/privacy') ?>">Privacy</a></p>
