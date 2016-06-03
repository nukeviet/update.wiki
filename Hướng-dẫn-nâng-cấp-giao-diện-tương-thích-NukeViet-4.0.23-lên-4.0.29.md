Bài viết này hướng dẫn các bước thực hiện để nâng cấp giao diện từ bản 4.0.23 lên 4.0.29.
> Chú ý: Bài viết chỉ hướng dẫn nâng cấp phần lõi giao diện và các module mặc định của hệ thống, nếu giao diện có các module cài từ bên ngoài thì tùy vào module đó mà sẽ cần phải thực hiện thêm.

# Phần 1: Các thay đổi đáng chú ý của giao diện mặc định
Giao diện mặc định là cơ sở để xây dựng các giao diện khác do đó cần chú ý một số thay đổi bên dưới để có thể tùy chỉnh các giao diện riêng hợp lý nhất.

## Thay đổi tên gọi các layout
Việc thay đổi tên gọi các layout không ảnh hưởng tới các giao diện khác tuy nhiên mục đích là để tránh việc nhầm lẫn trong khi sử dụng. Cụ thể các layout giao diện mặc định, cột body được thay thành cột main

```
layout.left-body-right.tpl => layout.left-main-right.tpl
layout.left-body.tpl => layout.left-main.tpl
layout.left-right-body.tpl => layout.left-right-main.tpl
layout.body-left-right.tpl => layout.main-left-right.tpl
layout.body-right.tpl => layout.main-right.tpl
layout.body.tpl => layout.main.tpl
```

## Đưa các thư viện hay dùng vào assets
Các thư viện sau được loại khỏi giao diện và đưa vào thư mục assets của site

```
font-awesome
```

## Xóa bỏ giao diện của hệ thống
Các phần sau đã được đưa cho hệ thống quản lý (1 file tpl sử dụng cho tất cả các giao diện)

```
system/flood_blocker.tpl
system/dump.tpl
layout/rss.tpl
```

## Cập nhật giao diện các module
- users
- news
- contact
- menu
- comments
- banners

# Phần 2: Hướng dẫn nâng cấp giao diện

## Bước 1: Xóa bỏ các thành phần không còn sử dụng ở giao diện:
Nếu giao diện của bạn có tồn tại những file sau

```
system/flood_blocker.tpl
system/dump.tpl
layout/rss.tpl
css/sitemapindex.xsl
css/sitemap.xsl
css/rss.xsl
```

Nên xóa các file đó vì chúng không còn được sử dụng nữa.

## Bước 2: Kiểm tra lại các thành phần gọi từ giao diện mặc định hoặc các thư viện của bên thứ 3

Nếu giao diện của bạn có gọi từ giao diện mặc định các thành phần sau:

```
apple-touch-icon.png
favicon.ico
css/font-awesome.min.css
```

Cần:
- Xóa bỏ những chỗ gọi `apple-touch-icon.png` hoặc tạo mới file apple-touch-icon.png vào giao diện của bạn và thay lại đường dẫn tới giao diện của bạn
- Xóa bỏ những chỗ gọi `favicon.ico` hoặc tạo mới file favicon.ico vào giao diện của bạn và thay lại đường dẫn tới giao diện của bạn
- Thay lại đường dẫn tới font-awesome.min.css ví dụ file theme.php có gọi

```php
$html_links[] = array( 'rel' => 'StyleSheet', 'href' => NV_BASE_SITEURL . 'themes/default/css/font-awesome.min.css' );
```

Thay lại thành

```php
$html_links[] = array( 'rel' => 'StyleSheet', 'href' => NV_BASE_SITEURL . NV_ASSETS_DIR . '/css/font-awesome.min.css' );
```

**Nếu giao diện của bạn tồn tại các file **

```
css/font-awesome.min.css
fonts/fontawesome-webfont.eot
fonts/fontawesome-webfont.svg
fonts/fontawesome-webfont.ttf
fonts/fontawesome-webfont.woff
fonts/fontawesome-webfont.woff2
fonts/FontAwesome.otf
```

Hãy kiểm tra lại, nếu chúng chưa được tùy chỉnh gì mà vẫn giữ nguyên bản gốc thì **nên** thay đổi lại những chỗ gọi file font-awesome.min.css về thư mục assets của site và xóa bỏ các file trên để giảm dung lượng.

## Bước 3: Kiểm tra và cập nhật phần lõi của giao diện

### Bổ sung giao diện ALERT
Giao diện này sẽ được sử dụng nếu trong module có những chỗ gọi hàm `nv_theme_alert`, nếu bạn không cần thiết phải làm giao diện cho phần này có thể bỏ qua, nếu cần thiết hãy sao chép file `themes/default/system/alert.tpl` sang giao diện của bạn và chỉnh sửa cho hợp lý.

### Thêm chức năng hỗ trợ cấu hình favicon.ico
Nếu giao diện của bạn muốn hỗ trợ thay đổi favicon.ico theo cấu hình trong admin (Nếu không cần thiết, bỏ qua bước này) thì.
Mở theme.php tìm 

```php
    $xtpl = new XTemplate($layout_file, NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/layout');
```

Hoặc tương đương. Thêm lên trên

```php
    $site_favicon = NV_BASE_SITEURL . 'favicon.ico';
    if (! empty($global_config['site_favicon']) and file_exists(NV_ROOTDIR . '/' . $global_config['site_favicon'])) {
        $site_favicon = NV_BASE_SITEURL . $global_config['site_favicon'];
    }

```

Tìm 

```php
    $xtpl->assign('NV_COOKIE_PREFIX', $global_config['cookie_prefix']);
```

Hoặc tương đương, thêm xuống dưới

```php
    $xtpl->assign('SITE_FAVICON', $site_favicon);
```

Mở header_only.tpl (Hoặc tương đương) tìm

```html
<link rel="shortcut icon" href="{NV_BASE_SITEURL}themes/{TEMPLATE}/favicon.ico">
```

Thay lại thành

```html
<link rel="shortcut icon" href="{SITE_FAVICON}">
```

### Cập nhật do thay đổi cách thức chuyển đổi giao diện mobile, desktop
Nếu giao diện của bạn có sử dụng chức năng hỗ trợ chuyển đổi mobile, desktop thì thực hiện hướng dẫn bên dưới, nếu không hãy bỏ qua bước này.

**Nếu giao diện của bạn sử dụng nguyên bản code từ giao diện mặc định thì:**
Mở theme.php tìm các dòng từ

```php
// Change theme types
.... khoảng 8 dòng code nữa
    $xtpl->parse('main.theme_type.loop');
}
$xtpl->parse('main.theme_type');
```

Thay toàn bộ thành

```php
        // Change theme types
        if (sizeof($global_config['array_theme_type']) > 1) {
            $mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : (($module_info['mobile'] != ':pcmod' and $module_info['mobile'] != ':pcsite') ? $module_info['mobile'] : '');
            if (empty($mobile_theme) or empty($global_config['switch_mobi_des'])) {
                $array_theme_type = array_diff($global_config['array_theme_type'], array( 'm' ));
            } else {
                $array_theme_type = $global_config['array_theme_type'];
            }
            $icons = array('r' => 'random', 'd' => 'desktop', 'm' => 'mobile');
            $current_theme_type = (isset($global_config['current_theme_type']) and ! empty($global_config['current_theme_type']) and in_array($global_config['current_theme_type'], array_keys($icons))) ? $global_config['current_theme_type'] : 'd';
            foreach ($array_theme_type as $theme_type) {
                $xtpl->assign('STHEME_TYPE', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;nv' . NV_LANG_DATA . 'themever=' . $theme_type . '&amp;nv_redirect=' . nv_redirect_encrypt($client_info['selfurl']));
                $xtpl->assign('STHEME_TITLE', $lang_global['theme_type_' . $theme_type]);
                $xtpl->assign('STHEME_INFO', sprintf($lang_global['theme_type_chose'], $lang_global['theme_type_' . $theme_type]));
                $xtpl->assign('STHEME_ICON', $icons[$theme_type]);

                if ($theme_type == $current_theme_type) {
                    $xtpl->parse('main.theme_type.loop.current');
                } else {
                    $xtpl->parse('main.theme_type.loop.other');
                }

                $xtpl->parse('main.theme_type.loop');
            }
            $xtpl->parse('main.theme_type');
        }
```

**Nếu giao diện của bạn viết code theo cách riêng thì**

Lưu ý các vấn đề sau để viết lại:
- Chỉ có thể chuyển đổi giao diện khi `sizeof($global_config['array_theme_type']) > 1`
- Giao diện mobile được xác định theo nguyên tắc

```php
$mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : (($module_info['mobile'] != ':pcmod' and $module_info['mobile'] != ':pcsite') ? $module_info['mobile'] : '');
```

- Sau khi kiểm tra các vấn đề trên viết lại đoạn code hỗ trợ chuyển đổi giao diện cho hợp lý.

> Chú ý: Kiểm tra các link chuyển đổi giao diện cần thêm thuộc tính ` rel="nofollow"` tránh bị các máy chủ tìm kiếm đọc vào các link này.

## Bước 4: Cập nhật giao diện các module liên quan

### 4.1. Module banners

### 4.2. Module comment

### 4.3. Module contacts

### 4.4. Module menu

### 4.5. Module news

### 4.6. Module page

### 4.7. Module users

## Bước 5: Kiểm tra lại phần javascript của giao diện để hỗ trợ tốt các chức năng của hệ thống