<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2020 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// no direct access
defined('_HZEXEC_') or die();

$token = Session::getFormToken();
// Unique per-module-instance suffix so the signup form (which appears in both
// the header and footer on most pages) doesn't produce duplicate element ids.
static $newsletter_instance = 0;
$newsletter_instance++;
$iid = $newsletter_instance;

if (is_object($this->mailinglist)) : ?>
	<form class="mailinglist-signup" action="<?php echo Route::url('index.php?option=com_newsletter'); ?>" method="post">
		<h3>Subscribe to our newsletter</h3>

		<?php if (is_object($this->subscription)) : ?>
			<span><?php echo Lang::txt('You are already subscribed to our newsletter. <br><a href="%s">Manage your newsletter subscriptions.</a>', Route::url('index.php?option=com_newsletter&task=subscribe')); ?></span>
		<?php else : ?>
			<div>
				<label for="newsletter-email-<?php echo $iid; ?>" class="sr-only">Email address</label>
					<input type="email" name="email_<?php echo $token; ?>" id="newsletter-email-<?php echo $iid; ?>" value="<?php echo User::get('email'); ?>" placeholder="email address" aria-label="Email address" data-invalid="<?php echo Lang::txt('MOD_NEWSLETTER_EMAIL_INVALID'); ?>" />

				<div aria-hidden="true" style="position:absolute;left:-9999px;">
					<label for="hp1_<?php echo $token; ?>_<?php echo $iid; ?>">
						<?php echo Lang::txt('MOD_NEWSLETTER_HONEYPOT'); ?>
						<input type="text" name="hp1" id="hp1_<?php echo $token; ?>_<?php echo $iid; ?>" value="" tabindex="-1" autocomplete="off" />
					</label>
				</div>

				<input type="submit" value="<?php echo Lang::txt('MOD_NEWSLETTER_SIGN_UP'); ?>" id="sign-up-submit-<?php echo $iid; ?>" />

				<input type="hidden" name="list_<?php echo $token; ?>" value="<?php echo $this->mailinglist->id; ?>" />
				<input type="hidden" name="option" value="com_newsletter" />
				<input type="hidden" name="controller" value="mailinglists" />
				<input type="hidden" name="subscriptionid" value="<?php echo $this->subscriptionId; ?>" />
				<input type="hidden" name="task" value="dosinglesubscribe" />
				<input type="hidden" name="return" value="<?php echo base64_encode($_SERVER['REQUEST_URI']); ?>">
			</div>

			<?php echo Html::input('token'); ?>
		<?php endif; ?>
	</form>
<?php else : ?>
	<p class="warning">
		<?php echo Lang::txt('MOD_NEWSLETTER_SETUP_INCOMPLETE'); ?>
	</p>
<?php endif;
