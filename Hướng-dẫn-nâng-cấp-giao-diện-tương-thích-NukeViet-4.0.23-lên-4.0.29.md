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
Nếu giao diện của bạn muốn hỗ trợ thay đổi favicon.ico theo cấu hình trong admin thì.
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
