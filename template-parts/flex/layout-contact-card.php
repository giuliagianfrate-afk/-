<?php
/**
 * Partial: Contact Card
 * Fields: heading, subheading, name_placeholder, last_name_placeholder,
 *         email_placeholder, message_placeholder, submit_label, recipient_email
 */

$heading             = get_sub_field('heading') ?: 'Interested?';
$subheading          = get_sub_field('subheading') ?: 'Leave us a message and join our family!';
$name_placeholder    = get_sub_field('name_placeholder') ?: 'Name';
$last_placeholder    = get_sub_field('last_name_placeholder') ?: 'Last Name';
$email_placeholder   = get_sub_field('email_placeholder') ?: 'E-Mail';
$message_placeholder = get_sub_field('message_placeholder') ?: 'Message';
$submit_label        = get_sub_field('submit_label') ?: 'Submit';
$recipient_email     = get_sub_field('recipient_email');

$form_status = '';
$name = '';
$last = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['projecttheme_contact_card_nonce'])) {
  if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['projecttheme_contact_card_nonce'])), 'projecttheme_contact_card')) {
    $name    = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
    $last    = isset($_POST['contact_last_name']) ? sanitize_text_field(wp_unslash($_POST['contact_last_name'])) : '';
    $email   = isset($_POST['contact_email']) ? sanitize_email(wp_unslash($_POST['contact_email'])) : '';
    $message = isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash($_POST['contact_message'])) : '';

    if ($name && $email && $message && $recipient_email && is_email($recipient_email)) {
      $subject = sprintf(__('Contact request from %1$s %2$s', 'projecttheme'), $name, $last);
      $body    = sprintf("Name: %1\$s %2\$s\nE-Mail: %3\$s\n\nMessage:\n%4\$s", $name, $last, $email, $message);
      $headers = array('Reply-To: ' . $name . ' <' . $email . '>');

      if (wp_mail($recipient_email, $subject, $body, $headers)) {
        $form_status = 'success';
      } else {
        $form_status = 'error';
      }
    } else {
      $form_status = 'invalid';
    }
  }
}

$send_icon = get_template_directory_uri() . '/assets/images/figma-contact-card/send.svg';
?>
<div class="contact-card" data-node-id="52:7672">
  <div class="contact-card__header">
    <h2 class="contact-card__heading"><?php echo esc_html($heading); ?></h2>
    <p class="contact-card__subheading"><?php echo esc_html($subheading); ?></p>
  </div>

  <form class="contact-card__form" method="post">
    <?php wp_nonce_field('projecttheme_contact_card', 'projecttheme_contact_card_nonce'); ?>

    <div class="contact-card__name-row">
      <label class="contact-card__field">
        <span class="visually-hidden"><?php echo esc_html($name_placeholder); ?></span>
        <input type="text" name="contact_name" value="<?php echo esc_attr($name); ?>" placeholder="<?php echo esc_attr($name_placeholder); ?>" autocomplete="given-name" required>
      </label>
      <label class="contact-card__field">
        <span class="visually-hidden"><?php echo esc_html($last_placeholder); ?></span>
        <input type="text" name="contact_last_name" value="<?php echo esc_attr($last); ?>" placeholder="<?php echo esc_attr($last_placeholder); ?>" autocomplete="family-name">
      </label>
    </div>

    <label class="contact-card__field">
      <span class="visually-hidden"><?php echo esc_html($email_placeholder); ?></span>
      <input type="email" name="contact_email" value="<?php echo esc_attr($email); ?>" placeholder="<?php echo esc_attr($email_placeholder); ?>" autocomplete="email" required>
    </label>

    <label class="contact-card__field contact-card__field--message">
      <span class="visually-hidden"><?php echo esc_html($message_placeholder); ?></span>
      <textarea name="contact_message" placeholder="<?php echo esc_attr($message_placeholder); ?>" required><?php echo esc_textarea($message); ?></textarea>
    </label>

    <?php if ($form_status): ?>
      <p class="contact-card__status contact-card__status--<?php echo esc_attr($form_status); ?>" role="status">
        <?php
        if ($form_status === 'success') {
          esc_html_e('Thank you! Your message has been sent.', 'projecttheme');
        } elseif ($form_status === 'invalid') {
          esc_html_e('Please complete all required fields.', 'projecttheme');
        } else {
          esc_html_e('Your message could not be sent. Please try again.', 'projecttheme');
        }
        ?>
      </p>
    <?php endif; ?>

    <button class="contact-card__submit" type="submit">
      <span><?php echo esc_html($submit_label); ?></span>
      <img src="<?php echo esc_url($send_icon); ?>" alt="" aria-hidden="true">
    </button>
  </form>
</div>
