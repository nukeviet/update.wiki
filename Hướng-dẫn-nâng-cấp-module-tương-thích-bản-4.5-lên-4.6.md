# Hướng dẫn nâng cấp module tương thích bản 4.5 lên 4.6

> Xin vui lòng đọc tài liệu này từ dưới lên trên

### Cập nhật quản lý tập trung Captcha

[Xem hướng dẫn tại đây](https://github.com/nukeviet/update/wiki/Hướng-dẫn-nâng-cấp-module-từ-NukeViet-4.4.02-lên-NukeViet-4.5.02#4-tích-hợp-recaptcha-v3-chuyển-captcha-về-quản-lý-tập-trung)

### Thêm phương án trình bày RSS ở cấp độ theme

Tìm đến nv_rss_generate trong chức năng rss (thường ở các file modules/modules_name/funcs/rss.php của các module không phải trong nukeviet mặc định):

```php
nv_rss_generate(...);
exit();
```

Thêm lên trên:

```php
if (file_exists(NV_ROOTDIR . '/themes/' . $module_info['template'] . '/css/rss.xsl')) {
    $channel['xsltheme'] = $module_info['template'];
}
```

### Thêm khả năng loại trừ kết nối đến các tệp js của Giao diện mặc định

Mặc định, khi ở giao diện đang sử dụng không có file js của module nào đó, nhưng tồn tại ở theme Default, thì hệ thống kết nối với file js của theme Default. Nếu không muốn module nào đó kết nối với file js của theme Default, hãy thêm file rỗng sau: themes/tên_theme_đang_sử_dụng/js/tên_module.nojs

### Kiểm tra tpl các nút submit

- Các input`[type=submit]` có `[name=submit]` được coi là lỗi JS khiến submit() không được thực thi.
- Nếu gặp trường hợp có `[name=submit]` cần thay bằng `[name=fsubmit]` (sửa trong các file TPL và PHP)

Bạn có thể tìm các file có `name=submit` bằng [tool này](https://github.com/nukeviet/nukeviet-tools/tree/master/nukeviet4.6-tools#findnamesubmitphp)
