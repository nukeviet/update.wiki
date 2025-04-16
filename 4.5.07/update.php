<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';
require NV_ROOTDIR . '/includes/core/user_functions.php';

if (!defined('NV_IS_GODADMIN')) {
    die('Only admin can run this script');
}

// Lấy tất cả ngôn ngữ đã cài đặt
// Đoạn này của phần cập nhật
$sql = 'SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup=1 ORDER BY weight ASC';
$array_sitelangs = $db->query($sql)->fetchAll(PDO::FETCH_COLUMN);

// Thêm block tùy chỉnh cho news nếu nó đang bật
foreach ($array_sitelangs as $lang) {
    // Lấy tất cả các module và module ảo của news
    $mquery = $db->query('SELECT title, module_data FROM ' . $db_config['prefix'] . '_' . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
        // Đọc chuyên mục
        $sql = "SELECT * FROM " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat";
        $result = $db->query($sql);
        while ($cat = $result->fetch()) {
            $cat['ad_block_cat'] = array_filter(array_unique(array_map('intval', explode(',', $cat['ad_block_cat']))));

            // Block top
            if (in_array(1, $cat['ad_block_cat'])) {
                try {
                    $tag = 'TCAT' . $cat['catid'];
                    $ini_tag = '[CUSTOM_' . strtoupper($mod_data) . '_' . $tag . ']';
                    $title = 'Top: ' . nv_substr($cat['title'], 0, 150);

                    $sql = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_modblocks (
                        module_name, tag, ini_tag, title
                    ) VALUES (
                        " . $db->quote($mod) . ",
                        " . $db->quote($tag) . ",
                        " . $db->quote($ini_tag) . ",
                        " . $db->quote($title) . "
                    )";
                    $db->query($sql);
                } catch (Exception $e) {
                    trigger_error(print_r($e, true));
                }
            }

            // Block bottom
            if (in_array(2, $cat['ad_block_cat'])) {
                try {
                    $tag = 'BCAT' . $cat['catid'];
                    $ini_tag = '[CUSTOM_' . strtoupper($mod_data) . '_' . $tag . ']';
                    $title = 'Bottom: ' . nv_substr($cat['title'], 0, 150);

                    $sql = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_modblocks (
                        module_name, tag, ini_tag, title
                    ) VALUES (
                        " . $db->quote($mod) . ",
                        " . $db->quote($tag) . ",
                        " . $db->quote($ini_tag) . ",
                        " . $db->quote($title) . "
                    )";
                    $db->query($sql);
                } catch (Exception $e) {
                    trigger_error(print_r($e, true));
                }
            }
        }
        $result->closeCursor();
    }
}

// Chép block sang vị trí mới trên tất cả các ngôn ngữ
foreach ($array_sitelangs as $lang) {
    $sql = "SELECT * FROM " . $db_config['prefix'] . "_" . $lang . "_blocks_groups";
    $result = $db->query($sql);

    while ($block = $result->fetch()) {
        unset($m);
        if (!preg_match('/^\[([a-zA-Z0-9\-\_]+)\_(BOTTOMCAT|TOPCAT)\_([0-9]+)\]$/', $block['position'], $m)) {
            continue;
        }
        if ($m[2] == 'BOTTOMCAT') {
            $position = '[CUSTOM_' . strtoupper(str_replace('-', '_', $m[1])) . '_BCAT' . $m[3] . ']';
        } else {
            $position = '[CUSTOM_' . strtoupper(str_replace('-', '_', $m[1])) . '_TCAT' . $m[3] . ']';
        }

        // Tạo block mới
        try {
            $sql = "SELECT MAX(weight) FROM " . $db_config['prefix'] . "_" . $lang . "_blocks_groups
            WHERE position=" . $db->quote($position) . " AND theme=" . $db->quote($block['theme']);
            $weight = $db->query($sql)->fetchColumn();
            $weight = (int) $weight + 1;

            $sql = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_blocks_groups(
                theme, module, file_name, title, link, template,
                position, exp_time, active, act, groups_view, all_func, weight, config
            ) VALUES (
                " . $db->quote($block['theme']) . ",
                " . $db->quote($block['module']) . ",
                " . $db->quote($block['file_name']) . ",
                " . $db->quote($block['title']) . ",
                " . $db->quote($block['link']) . ",
                " . $db->quote($block['template']) . ",
                " . $db->quote($position) . ",
                " . $block['exp_time'] . ",
                " . $block['active'] . ",
                " . $block['act'] . ",
                " . $db->quote($block['groups_view']) . ",
                " . $block['all_func'] . ",
                " . $weight . ",
                " . $db->quote($block['config']) . "
            )";
            $bid = $db->insert_id($sql);
            if (empty($bid)) {
                continue;
            }

            // Chép cấu hình đặt vào các funcs
            $sql = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_blocks_weight(bid, func_id, weight)
            SELECT " . $bid . ", func_id, weight
            FROM " . $db_config['prefix'] . "_" . $lang . "_blocks_weight
            WHERE bid=" . $block['bid'];
            $db->query($sql);
        } catch (Exception $e) {
            trigger_error(print_r($e, true));
        }
    }
    $result->closeCursor();

    $db->query("OPTIMIZE TABLE " . $db_config['prefix'] . "_" . $lang . "_blocks_groups");
    $db->query("OPTIMIZE TABLE " . $db_config['prefix'] . "_" . $lang . "_blocks_weight");
}

$nv_Cache->delAll(true);

echo "Done!";
