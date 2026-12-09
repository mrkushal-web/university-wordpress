<?php
if (!defined('ABSPATH')) {
    exit;
}

/*--------- Lead Form Submission Start ---------*/

function university_lead_submit() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_send_json_error(array(
            'message' => 'Invalid request method.'
        ), 405);
    }

    if (empty($_POST['lead_nonce']) || !is_string($_POST['lead_nonce']) || !check_ajax_referer('university_lead_submit', 'lead_nonce', false)) {
        wp_send_json_error(array(
            'message' => 'Security verification failed. Please refresh the page and try again.'
        ), 403);
    }

    /*--------- Sanitize Form Fields ---------*/
    $fields = array(
        'enquiry_type',
        'level_of_interest',
        'programme_of_interest',
        'first_name',
        'last_name',
        'country',
        'city',
        'phone',
        'email'
    );
    $data = array();
    foreach ($fields as $field) {
        if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
            wp_send_json_error(array(
                'message' => 'Please complete all required fields.'
            ), 400);
        }

        if (strlen($_POST[$field]) > 1024) {
            wp_send_json_error(array('message' => 'A form field is too long.'), 400);
        }

        $data[$field] = trim(sanitize_text_field(
            wp_unslash($_POST[$field])
        ));
        if ($data[$field] === '') {
            wp_send_json_error(array(
                'message' => 'Please complete all required fields.'
            ), 400);
        }
    }

    /*--------- Validate Enquiry Type ---------*/
    if (!in_array($data['enquiry_type'], array('student', 'parent', 'other'), true)) {
        wp_send_json_error(array(
            'message' => 'Please select a valid enquiry type.'
        ), 400);
    }

    /*--------- Validate Name ---------*/
    if (
        !preg_match("/^\p{L}[\p{L}\p{M} .'\-’]{0,79}$/uD", $data['first_name']) ||
        !preg_match("/^\p{L}[\p{L}\p{M} .'\-’]{0,79}$/uD", $data['last_name'])
    ) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid first and last name without numbers or invalid characters.'
        ), 400);
    }

    /*--------- Validate Email Address ---------*/
    if (
        strlen($data['email']) > 254 ||
        !is_email($data['email'])
    ) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid email address.'
        ), 400);
    }

    /*--------- Validate Phone Number ---------*/
    $autoload = get_template_directory() . '/vendor/autoload.php';
    if (!file_exists($autoload)) {
        wp_send_json_error(array(
            'message' => 'Phone validation is temporarily unavailable.'
        ), 503);
    }

    require_once $autoload;
    $raw_phone = trim(wp_unslash($_POST['phone']));
    if (strlen($raw_phone) > 25 || !preg_match('/^\+[0-9\s().-]+$/D', $raw_phone)) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid international mobile number.'
        ), 400);
    }

    $phone = preg_replace('/[\s().-]+/', '', $raw_phone);
    if (!preg_match('/^\+[1-9][0-9]{1,14}$/D', $phone)) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid mobile number with the country code.'
        ), 400);
    }

    $phone_util = \libphonenumber\PhoneNumberUtil::getInstance();
    try {
        $phone_object = $phone_util->parse($phone, null);
    } catch (\libphonenumber\NumberParseException $e) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid international mobile number.'
        ), 400);
    }

    /*--------- Validate International Number ---------*/
    if (!$phone_util->isValidNumber($phone_object)) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid mobile number.'
        ), 400);
    }

    /*--------- Validate Selected Country ---------*/
    $country_regions = array(
        'India'                => 'IN',
        'United Kingdom'       => 'GB',
        'United States'        => 'US',
        'Canada'               => 'CA',
        'Australia'            => 'AU',
        'United Arab Emirates' => 'AE'
    );
    if (
        isset($country_regions[$data['country']]) &&
        !$phone_util->isValidNumberForRegion(
            $phone_object,
            $country_regions[$data['country']]
        )
    ) {
        wp_send_json_error(array(
            'message' => 'The mobile number does not match your selected country.'
        ), 400);
    }

    /*--------- Validate Mobile Number Type ---------*/
    $phone_type = $phone_util->getNumberType($phone_object);
    if (!in_array($phone_type, array(
        \libphonenumber\PhoneNumberType::MOBILE,
        \libphonenumber\PhoneNumberType::FIXED_LINE_OR_MOBILE
    ), true)) {
        wp_send_json_error(array(
            'message' => 'Please enter a valid mobile number instead of a landline.'
        ), 400);
    }

    /*--------- Detect Dummy Mobile Numbers ---------*/
    $national_number = $phone_util->getNationalSignificantNumber(
        $phone_object
    );
    $ascending_digits = '01234567890123456789';
    $descending_digits = '98765432109876543210';
    if (
        preg_match('/^([0-9])\1+$/D', $national_number) ||
        preg_match('/^([0-9]{2,3})\1+$/D', $national_number) ||
        (
            strlen($national_number) >= 7 &&
            (
                strpos($ascending_digits, $national_number) !== false ||
                strpos($descending_digits, $national_number) !== false
            )
        )
    ) {
        wp_send_json_error(array(
            'message' => 'Repeated or sequential dummy mobile numbers are not accepted.'
        ), 400);
    }

    /*--------- Format Valid Mobile Number ---------*/
    $data['phone'] = $phone_util->format(
        $phone_object,
        \libphonenumber\PhoneNumberFormat::E164
    );
    /*--------- Validate Country and City ---------*/
    $countries = array(
        'India' => array(
            'Mumbai', 'Kolkata', 'Delhi', 'Bengaluru',
            'Chennai', 'Hyderabad', 'Pune', 'Ahmedabad',
            'Jaipur', 'Lucknow', 'Chandigarh', 'Other'
        ),
        'United Kingdom' => array(
            'London', 'Aberdeen', 'Edinburgh',
            'Glasgow', 'Manchester', 'Birmingham', 'Other'
        ),
        'United States' => array(
            'New York', 'Los Angeles', 'Chicago', 'Boston',
            'San Francisco', 'Houston', 'Other'
        ),
        'Canada' => array(
            'Toronto', 'Vancouver', 'Montreal',
            'Ottawa', 'Calgary', 'Other'
        ),
        'Australia' => array(
            'Sydney', 'Melbourne', 'Brisbane',
            'Perth', 'Adelaide', 'Other'
        ),
        'United Arab Emirates' => array(
            'Dubai', 'Abu Dhabi', 'Sharjah', 'Ajman', 'Other'
        ),
        'Other' => array('Other')
    );
    if (
        !isset($countries[$data['country']]) ||
        !in_array($data['city'], $countries[$data['country']], true)
    ) {
        wp_send_json_error(array(
            'message' => 'Please select a valid country and city.'
        ), 400);
    }

    /*--------- Validate Programme Selection ---------*/
    if (!preg_match('/^[1-9][0-9]*$/D', wp_unslash($_POST['level_of_interest'])) ||
        !preg_match('/^[1-9][0-9]*$/D', wp_unslash($_POST['programme_of_interest'])) ||
        !filter_var($data['level_of_interest'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1))) ||
        !filter_var($data['programme_of_interest'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))) {
        wp_send_json_error(array('message' => 'Please select a valid programme.'), 400);
    }

    $term_id = absint($data['level_of_interest']);
    $program_id = absint($data['programme_of_interest']);
    $term = get_term($term_id, 'program-type');
    $program = get_post($program_id);
    if (
        !$term ||
        is_wp_error($term) ||
        !$program ||
        $program->post_type !== 'program' ||
        $program->post_status !== 'publish' ||
        !has_term($term_id, 'program-type', $program_id)
    ) {
        wp_send_json_error(array(
            'message' => 'Please select a valid programme for your level of interest.'
        ), 400);
    }

    /*--------- Successful Demo Submission ---------*/
    // Assessment demonstration only.
    // Personal information is not stored or emailed.
    wp_send_json_success(array(
        'message' => 'Your form has been successfully validated.'
    ));
}

add_action('wp_ajax_university_lead_submit', 'university_lead_submit');

add_action('wp_ajax_nopriv_university_lead_submit', 'university_lead_submit');
/*--------- Lead Form Submission End ---------*/
