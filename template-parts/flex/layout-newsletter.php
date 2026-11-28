<?php
/**
 * Partial: Newsletter
 * Fields: heading, subheading, email_placeholder, submit_label, recipient_email
 */

$heading           = get_sub_field('heading') ?: 'Never miss a noodle';
$subheading        = get_sub_field('subheading') ?: 'Sign up to receive news and updates';
$email_placeholder = get_sub_field('email_placeholder') ?: 'you@example.com';
$submit_label      = get_sub_field('submit_label') ?: 'Subscribe';
$recipient_email   = get_sub_field('recipient_email');

$form_status = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['projecttheme_newsletter_action'])) {
  if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['projecttheme_newsletter_nonce'] ?? '')), 'projecttheme_newsletter')) {
    $email = isset($_POST['newsletter_email']) ? sanitize_email(wp_unslash($_POST['newsletter_email'])) : '';

    if ($email && is_email($email)) {
      if ($recipient_email && is_email($recipient_email)) {
        $subject = __('New newsletter subscription', 'projecttheme');
        $body    = sprintf(__('New newsletter subscription: %s', 'projecttheme'), $email);
        $headers = array('Reply-To: ' . $email);
        $form_status = wp_mail($recipient_email, $subject, $body, $headers) ? 'success' : 'error';
      } else {
        $form_status = 'error';
      }
    } else {
      $form_status = 'invalid';
    }
  }
}
?>
<div class="newsletter" data-node-id="45:4489">
  <div class="newsletter__header">
    <h2 class="newsletter__heading"><?php echo esc_html($heading); ?></h2>
    <?php if ($subheading): ?>
      <p class="newsletter__subheading"><?php echo esc_html($subheading); ?></p>
    <?php endif; ?>
  </div>

  <form class="newsletter__form" method="post">
    <input type="hidden" name="projecttheme_newsletter_action" value="1">
    <?php wp_nonce_field('projecttheme_newsletter', 'projecttheme_newsletter_nonce'); ?>

    <label class="newsletter__field">
      <span class="visually-hidden"><?php echo esc_html($email_placeholder); ?></span>
      <input type="email" name="newsletter_email" placeholder="<?php echo esc_attr($email_placeholder); ?>" autocomplete="email" required>
    </label>

    <button class="newsletter__submit" type="submit"><?php echo esc_html($submit_label); ?></button>

    <?php if ($form_status): ?>
      <p class="newsletter__status newsletter__status--<?php echo esc_attr($form_status); ?>" role="status">
        <?php
        if ($form_status === 'success') {
          esc_html_e('Thank you for subscribing!', 'projecttheme');
        } elseif ($form_status === 'invalid') {
          esc_html_e('Please enter a valid email address.', 'projecttheme');
        } else {
          esc_html_e('Your subscription could not be submitted. Please try again.', 'projecttheme');
        }
        ?>
      </p>
    <?php endif; ?>
  </form>
</div>
