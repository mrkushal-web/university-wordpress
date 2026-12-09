<?php

if (!defined('ABSPATH')) {
    exit;
}


/*--------- Tracking Attribute Helper Start ---------*/

function program_track_attr($event, $label, $section, $component) {

    if (!in_array($event, array('link', 'button'), true)) {
        return '';
    }

    $tracking_data = array(
        'type'  => 'click',
        'event' => $event,
        $event  => array(
            'label' => sanitize_title($label)
        ),
        'content_data' => array(
            'sectionName' => sanitize_title($section),
            'uiComponent' => sanitize_text_field($component)
        )
    );

    return esc_attr(wp_json_encode($tracking_data));

}

/*--------- Tracking Attribute Helper End ---------*/


/*--------- Tracking REST API Start ---------*/

function university_register_tracking_route() {

    register_rest_route('programs/v1', '/track', array(
        'methods'             => WP_REST_Server::CREATABLE,
        'callback'            => 'university_track_click',
        'permission_callback' => 'university_tracking_permission'
    ));

}

add_action('rest_api_init', 'university_register_tracking_route');

/*--------- Tracking REST API End ---------*/


/*--------- Tracking Permission Start ---------*/

function university_tracking_permission($request) {

    $nonce = $request->get_header('X-WP-Nonce');

    if (!$nonce || !wp_verify_nonce($nonce, 'wp_rest')) {

        return new WP_Error(
            'tracking_invalid_nonce',
            'Invalid tracking request.',
            array('status' => 403)
        );

    }

    return true;

}

/*--------- Tracking Permission End ---------*/


/*--------- Tracking Log Directory Start ---------*/

function university_tracking_log_path() {

    $uploads = wp_upload_dir();

    if (!empty($uploads['error'])) {

        return new WP_Error(
            'tracking_upload_error',
            'Unable to access tracking directory.',
            array('status' => 500)
        );

    }

    $log_path = apply_filters(
        'university_tracking_log_path',
        trailingslashit($uploads['basedir']) . 'logs/data-track.log'
    );

    $log_directory = dirname($log_path);

    if (!is_dir($log_directory)) {

        if (!wp_mkdir_p($log_directory)) {

            return new WP_Error(
                'tracking_directory_error',
                'Unable to create tracking directory.',
                array('status' => 500)
            );

        }

    }


    /*--------- Protect Log Directory ---------*/

    $htaccess_file = trailingslashit($log_directory) . '.htaccess';

    $htaccess_content = "Options -Indexes\n";
    $htaccess_content .= "<IfModule mod_authz_core.c>\n";
    $htaccess_content .= "    Require all denied\n";
    $htaccess_content .= "</IfModule>\n";
    $htaccess_content .= "<IfModule !mod_authz_core.c>\n";
    $htaccess_content .= "    Order allow,deny\n";
    $htaccess_content .= "    Deny from all\n";
    $htaccess_content .= "</IfModule>\n";

    if (
        !file_exists($htaccess_file) ||
        file_get_contents($htaccess_file) !== $htaccess_content
    ) {

        if (
            @file_put_contents(
                $htaccess_file,
                $htaccess_content,
                LOCK_EX
            ) === false
        ) {

            return new WP_Error(
                'tracking_protection_error',
                'Unable to protect tracking directory.',
                array('status' => 500)
            );

        }

    }


    /*--------- Prevent Directory Listing ---------*/

    $index_file = trailingslashit($log_directory) . 'index.php';

    if (!file_exists($index_file)) {

        if (
            @file_put_contents(
                $index_file,
                "<?php\n// Silence is golden.\n",
                LOCK_EX
            ) === false
        ) {

            return new WP_Error(
                'tracking_index_error',
                'Unable to protect tracking directory.',
                array('status' => 500)
            );

        }

    }

    if (!is_writable($log_directory)) {

        return new WP_Error(
            'tracking_directory_not_writable',
            'Tracking directory is not writable.',
            array('status' => 500)
        );

    }

    return $log_path;

}

/*--------- Tracking Log Directory End ---------*/


/*--------- Tracking Payload Validation Start ---------*/

function university_validate_tracking_payload($payload) {

    if (
        !is_array($payload) ||
        !isset($payload['type'], $payload['event'], $payload['content_data']) ||
        $payload['type'] !== 'click'
    ) {

        return false;

    }

    $event = $payload['event'];

    if (!in_array($event, array('link', 'button'), true)) {
        return false;
    }

    if (
        !isset($payload[$event]['label']) ||
        !is_string($payload[$event]['label']) ||
        !is_array($payload['content_data'])
    ) {

        return false;

    }

    $label = $payload[$event]['label'];

    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $label)) {
        return false;
    }

    if (strlen($label) > 100) {
        return false;
    }

    if (
        !isset(
            $payload['content_data']['sectionName'],
            $payload['content_data']['uiComponent']
        ) ||
        !is_string($payload['content_data']['sectionName']) ||
        !is_string($payload['content_data']['uiComponent'])
    ) {

        return false;

    }

    $section = $payload['content_data']['sectionName'];
    $component = $payload['content_data']['uiComponent'];

    if (
        strlen($section) > 100 ||
        strlen($component) > 100 ||
        !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $section) ||
        !preg_match('/^[a-zA-Z][a-zA-Z0-9_-]*$/D', $component)
    ) {

        return false;

    }


    /*--------- Return Allowed Fields Only ---------*/

    return array(
        'type'  => 'click',
        'event' => $event,
        $event  => array(
            'label' => sanitize_title($label)
        ),
        'content_data' => array(
            'sectionName' => sanitize_title($section),
            'uiComponent' => sanitize_text_field($component)
        )
    );

}

/*--------- Tracking Payload Validation End ---------*/


/*--------- Save Tracking Event Start ---------*/

function university_track_click($request) {

    $body = $request->get_body();

    if (strlen($body) > 4096) {

        return new WP_Error(
            'tracking_payload_too_large',
            'Tracking payload is too large.',
            array('status' => 413)
        );

    }

    $data = json_decode($body, true, 16);

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($data) ||
        !isset($data['payload'], $data['page_url'])
    ) {

        return new WP_Error(
            'tracking_invalid_json',
            'Invalid tracking data.',
            array('status' => 400)
        );

    }


    /*--------- Validate Tracking Payload ---------*/

    $payload = university_validate_tracking_payload(
        $data['payload']
    );

    if (!$payload) {

        return new WP_Error(
            'tracking_invalid_payload',
            'Invalid tracking payload.',
            array('status' => 400)
        );

    }


    /*--------- Validate Page URL ---------*/

    if (
        !is_string($data['page_url']) ||
        strlen($data['page_url']) > 500 ||
        !preg_match(
            '#^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]*$#D',
            $data['page_url']
        )
    ) {

        return new WP_Error(
            'tracking_invalid_page_url',
            'Invalid page URL.',
            array('status' => 400)
        );

    }


    /*--------- Prepare Tracking Log ---------*/

    $log_data = array(
        'timestamp' => gmdate('c'),
        'page_url'  => $data['page_url'],
        'payload'   => $payload
    );

    $log_line = wp_json_encode(
        $log_data,
        JSON_UNESCAPED_SLASHES
    );

    if ($log_line === false) {

        return new WP_Error(
            'tracking_encoding_error',
            'Unable to encode tracking data.',
            array('status' => 500)
        );

    }


    /*--------- Get Protected Log Path ---------*/

    $log_path = university_tracking_log_path();

    if (is_wp_error($log_path)) {
        return $log_path;
    }


    /*--------- Append Tracking Log ---------*/

    $log_line .= PHP_EOL;

    $written = @file_put_contents(
        $log_path,
        $log_line,
        FILE_APPEND | LOCK_EX
    );

    if ($written === false || $written !== strlen($log_line)) {

        return new WP_Error(
            'tracking_write_error',
            'Unable to write tracking event.',
            array('status' => 500)
        );

    }

    return new WP_REST_Response(
        array(
            'success' => true,
            'message' => 'Tracking event recorded.'
        ),
        201
    );

}

/*--------- Save Tracking Event End ---------*/


/*--------- Tracking Template Hooks Start ---------*/

require_once get_template_directory() . '/inc/tracking-template-hooks.php';

/*--------- Tracking Template Hooks End ---------*/