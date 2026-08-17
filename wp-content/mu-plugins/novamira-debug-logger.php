<?php
/**
 * Novamira mitigation: Elementor Pro's license refresh (elementor_pro_initialize_local_environment,
 * fires on nearly every request via 'init') writes a new 'timeout' value into
 * _elementor_pro_license_v2_data even when license status itself is unchanged. That option write
 * fires update_option__elementor_pro_license_v2_data, which Atomic_Widget_Styles listens to and
 * responds to by wiping ALL Elementor CSS cache site-wide (Files\Manager->clear_cache()) - causing
 * every page's generated CSS to be deleted repeatedly, breaking frontend styling across the site.
 *
 * Fix: normalize the value before WordPress's old/new comparison. If only 'timeout' changed
 * (license status/tier/expiry/features identical), return the OLD value so WordPress sees no
 * change, skips the DB write, and never fires the hook that triggers clear_cache. Genuine license
 * changes (revoke, upgrade, expiry, feature change) still pass through and update normally.
 */
add_filter('pre_update_option__elementor_pro_license_v2_data', function ($value, $old_value) {
    if (!is_array($value) || !is_array($old_value)) {
        return $value;
    }
    $normalize = function ($data) {
        if (!isset($data['value']) || !is_string($data['value'])) {
            return $data;
        }
        $decoded = json_decode($data['value'], true);
        if (is_array($decoded)) {
            unset($decoded['timeout']);
        }
        return $decoded;
    };
    if ($normalize($value) === $normalize($old_value)) {
        return $old_value;
    }
    return $value;
}, 10, 2);