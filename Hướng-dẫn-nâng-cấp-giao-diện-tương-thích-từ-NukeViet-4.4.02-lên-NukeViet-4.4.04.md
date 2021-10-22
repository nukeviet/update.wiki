### Viết lại mã JS của module Statistics khi nâng cấp Chart.js lên v3.x

Sửa file themes/ten-theme/modules/statistics/main.tpl nếu có

* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L17-L74) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L17-L70)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L91-L123) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L87-L108)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L140-L197) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L125-L178)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L214-L271) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L195-L247)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L288-L345) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L264-L317)

### Hỗ trợ đặt khối quảng cáo vào kiểu hiển thị hai cột module news

Mở file themes/ten-theme/modules/news/viewcat_two_column.tpl nếu có tìm

```html
<!-- BEGIN: loopcat -->
```

Thêm xuống dưới

```html
<!-- BEGIN: block_topcat -->
<div class="block-top clear">
    {BLOCK_TOPCAT}
</div>
<!-- END: block_topcat -->
```

Tìm:

```html
<!-- END: loopcat -->
```

Thêm lên trên:

```html
<!-- BEGIN: block_bottomcat -->
<div class="bottom-cat clear">
    {BLOCK_BOTTOMCAT}
</div>
<!-- END: block_bottomcat -->
```

### Sửa giao diện tìm kiếm của news

Mở themes/ten-theme/modules/news/search.tpl nếu có, tìm

```html
			<h3><a href="{LINK}" title="{TITLEROW}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

Thay thành

```html
			<h3><a href="{LINK}" title="{TITLE}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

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