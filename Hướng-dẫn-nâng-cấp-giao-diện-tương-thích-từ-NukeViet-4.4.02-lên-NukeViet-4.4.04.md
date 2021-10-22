### Xóa google fonts khi thay đổi thiết lập giao diện

Mở themes/ten-theme/config.php tìm

```php
    $nv_Cache->delMod('settings');
```

Thêm xuống dưới

```php
    $gfonts = new NukeViet\Client\Gfonts();
    $gfonts->destroyAll();
```

### Sửa lỗi giao diện block global.login.php và global.user_button.php

Mở themes/ten-theme/modules/users/block.login.tpl (nếu có) và themes/ten-theme/modules/users/block.user_button.tpl (nếu có) tìm những đoạn

```html
{NV_BASE_SITEURL}themes/{BLOCK_THEME}/js/users.js
```

Hoặc

```html
{NV_BASE_SITEURL}themes/default/js/users.js
```

Thay lại thành

```html
{NV_BASE_SITEURL}themes/{BLOCK_JS}/js/users.js
```

### Thêm cấu hình số ký tự tiêu đề, giới thiệu, hiển thị ảnh cho global.page.php

Mở file themes/ten-theme/modules/page/block.about.tpl (nếu có) tìm đến đoạn:

```html
<h3 class="margin-bottom"><a title="{TITLE}" href="{LINK}">{TITLE}</a></h3>
```

Sửa lại thành:

```html
<!-- BEGIN: image -->
<div class="image pull-left">
    <a href="{LINK}" title="{TITLE}"> <img src="{IMAGE}" alt="{TITLE}" class="img-responsive" /></a>
</div>
<!-- END: image -->
<h3 class="margin-bottom">
    <a title="{TITLE}" href="{LINK}">{TITLE}</a>
</h3>
```