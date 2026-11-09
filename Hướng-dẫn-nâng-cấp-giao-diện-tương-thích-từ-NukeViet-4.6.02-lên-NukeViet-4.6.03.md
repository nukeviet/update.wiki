> Hướng dẫn này không bắt buộc bạn có thể làm hoặc không. Nếu làm sẽ dọn dẹp các dữ liệu có cấu trúc micro-data thừa.

**Module page**  
Nếu giao diện của bạn có themes/ten_theme/modules/page/theme.php thì mở lên tìm hàm `nv_page_main` bên trong hàm đó xóa đoạn
```php
    // Khai báo các tham số dữ liệu có cấu trúc
    $xtpl->assign('SCHEMA_ORGNAME', $global_config['site_name']);
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $row['number_add_time']));
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $row['number_edit_time']));
    $xtpl->assign('SCHEMA_URL', $row['link']);
    $xtpl->assign('SCHEMA_ORGLOGO', NV_MAIN_DOMAIN . NV_BASE_SITEURL . $global_config['site_logo']);

    if (preg_match('/^' . nv_preg_quote(NV_BASE_SITEURL) . '/i', $row['image'])) {
        $xtpl->assign('SCHEMA_IMAGE', NV_MAIN_DOMAIN . $row['image']);
    } elseif (nv_is_url($row['image'])) {
        $xtpl->assign('SCHEMA_IMAGE', $row['image']);
    } else {
        $xtpl->assign('SCHEMA_IMAGE', NV_BASE_SITEURL . 'themes/' . $module_info['template'] . '/images/no_image.gif');
    }
 
```

Nếu giao diện của bạn có themes/ten_theme/modules/page/main.tpl thì mở lên xóa các thuộc tính có liên quan itemtype, itemscope, itemprop nếu thẻ có thuộc tính đó và có class hide, hidden, d-none thì xóa cả thẻ

**Module news**   
Nếu giao diện của bạn có themes/ten_theme/modules/news/theme.php thì mở lên tìm hàm `detail_theme` bên trong hàm đó xóa đoạn
```php
    // Khai báo dữ liệu có cấu trúc
    $news_contents['number_edittime'] = (empty($news_contents['edittime']) or $news_contents['edittime'] < $news_contents['number_publtime']) ? $news_contents['number_publtime'] : $news_contents['edittime'];

    $xtpl->assign('SCHEMA_AUTHOR', $news_contents['schema_author']);
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $news_contents['number_publtime']));
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $news_contents['number_edittime']));
    $xtpl->assign('SCHEMA_ORGLOGO', NV_MAIN_DOMAIN . NV_BASE_SITEURL . $global_config['site_logo']);
    $xtpl->assign('SCHEMA_ORGNAME', $global_config['site_name']);
    $xtpl->assign('SCHEMA_URL', $news_contents['link']);

    if (preg_match('/^' . nv_preg_quote(NV_BASE_SITEURL) . '/i', $news_contents['homeimgfile'])) {
        $xtpl->assign('SCHEMA_IMAGE', NV_MAIN_DOMAIN . $news_contents['homeimgfile']);
    } elseif (nv_is_url($news_contents['homeimgfile'])) {
        $xtpl->assign('SCHEMA_IMAGE', $news_contents['homeimgfile']);
    } else {
        $xtpl->assign('SCHEMA_IMAGE', NV_STATIC_URL . 'themes/' . $module_info['template'] . '/images/no_image.gif');
    }

```

Nếu giao diện của bạn có themes/ten_theme/modules/news/detail.tpl thì mở lên xóa các thuộc tính có liên quan itemtype, itemscope, itemprop nếu thẻ có thuộc tính đó và có class hide, hidden, d-none thì xóa cả thẻ
