<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<!--------- Lead Form Popup Start --------->

<dialog class="lead_popup" id="lead_popup" aria-labelledby="lead_popup_title">

    <div class="lead_popup_inner">

        <div class="lead_popup_header">

            <h2 id="lead_popup_title">Register your interest</h2>

            <button type="button" class="lead_popup_close" aria-label="Close registration form">

                &times;

            </button>

        </div>

        <form id="university_lead_form" class="university_lead_form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">

            <input type="hidden" name="action" value="university_lead_submit">

            <?php wp_nonce_field('university_lead_submit', 'lead_nonce'); ?>

            <div class="lead_form_grid">

                <div class="lead_field lead_field_full">

                    <label for="enquiry_type">I am enquiring as <span>*</span></label>

                    <select name="enquiry_type" id="enquiry_type" required>

                        <option value="">Select an option</option>
                        <option value="student">Student</option>
                        <option value="parent">Parent / Guardian</option>
                        <option value="other">Other</option>

                    </select>

                </div>

                <div class="lead_field">

                    <label for="level_of_interest">Level of interest <span>*</span></label>

                    <select name="level_of_interest" id="level_of_interest" required>

                        <option value="">Select an option</option>

                        <?php
                        $program_types = get_terms(array(
                            'taxonomy'   => 'program-type',
                            'hide_empty' => false
                        ));

                        if (!is_wp_error($program_types)) {
                            foreach ($program_types as $program_type) {
                        ?>

                            <option value="<?php echo esc_attr($program_type->term_id); ?>">

                                <?php echo esc_html($program_type->name); ?>

                            </option>

                        <?php
                            }
                        }
                        ?>

                    </select>

                </div>

                <div class="lead_field">

                    <label for="programme_of_interest">Programme of interest <span>*</span></label>

                    <select name="programme_of_interest" id="programme_of_interest" data-endpoint="<?php echo esc_url(rest_url('wp/v2/program')); ?>" required disabled>

                    <option value="">Select an option</option>

                </select>

                </div>

                <div class="lead_field">

                    <label for="first_name">First name <span>*</span></label>

                    <input type="text" name="first_name" id="first_name" autocomplete="given-name" maxlength="80" pattern="\p{L}[\p{L}\p{M} .'\-’]*" title="Please enter a valid first name without numbers." required>

                </div>

                <div class="lead_field">

                    <label for="last_name">Last name <span>*</span></label>

                    <input type="text" name="last_name" id="last_name" autocomplete="family-name" maxlength="80" pattern="\p{L}[\p{L}\p{M} .'\-’]*" title="Please enter a valid last name without numbers." required>

                </div>

                <div class="lead_field">

                    <label for="lead_country">Country <span>*</span></label>

                    <select name="country" id="lead_country" autocomplete="country-name" required>

                        <option value="">Select an option</option>
                        <option value="India">India</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="United States">United States</option>
                        <option value="Canada">Canada</option>
                        <option value="Australia">Australia</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="Other">Other</option>

                    </select>

                </div>

                <div class="lead_field">

                    <label for="lead_city">City <span>*</span></label>

                    <select name="city" id="lead_city" required disabled>

                        <option value="">Select an option</option>

                    </select>

                </div>

                <div class="lead_field">

                    <label for="lead_phone">Phone number <span>*</span></label>

                    <input type="tel" name="phone" id="lead_phone" autocomplete="tel" maxlength="25" placeholder="+91" required>

                </div>

                <div class="lead_field">

                    <label for="lead_email">Email <span>*</span></label>

                    <input type="email" name="email" id="lead_email" autocomplete="email" maxlength="254" required>

                </div>

            </div>

            <div class="lead_form_notice">

                <p>
                    By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.

                    <?php if (get_privacy_policy_url()) { ?>

                        <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy Policy</a>

                    <?php } else { ?>

                        <span>Privacy Policy</span>

                    <?php } ?>

                </p>

            </div>

            <div class="lead_form_message" role="status" aria-live="polite"></div>

            <div class="lead_form_button">

                <button type="submit" class="lead_submit_btn" disabled>

                    Submit

                </button>

            </div>

        </form>

        <!--------- Thank You Message Start --------->

        <div class="lead_success_message" role="status" aria-live="polite" tabindex="-1" hidden>

            <div class="lead_success_box">

                <div class="lead_success_icon">

                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="m8 12 3 3 5-6"></path>

                    </svg>

                </div>

                <div class="lead_success_content">

                    <strong>Thank you for registering your interest</strong>

                    <p>We'll send you helpful information and updates about this programme, the application process, and more.</p>

                </div>

            </div>

        </div>

        <!--------- Thank You Message End --------->

    </div>

</dialog>

<!--------- Lead Form Popup End --------->