## Bổ sung chức năng link đến chuyên mục chứa RSS

> Đây là tùy chọn, bạn có thể làm hoặc không, nó không bắt buộc

Nếu module của bạn có modules/ten_module/rssdata.php thì bổ sung thêm `url` cho `$rssarray` ví dụ

```php
$rssarray = [];
$sql = 'SELECT catid, parentid, title, alias FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cat WHERE status=1 OR status=2 ORDER BY weight, sort';

$list = $nv_Cache->db($sql, '', $mod_name);
if (!empty($list)) {
    foreach ($list as $value) {
        $value['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '&amp;' . NV_OP_VARIABLE . '=' . $mod_info['alias']['rss'] . '/' . $value['alias'];
        $value['url'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '&amp;' . NV_OP_VARIABLE . '=' . $value['alias'];
        $rssarray[] = $value;
    }
}
```

Trong đó `$value['url']` là đường dẫn đến trang xem theo chuyên mục.
