Xem hướng dẫn nâng cấp module lên 4.5.07 [tại đây](https://github.com/nukeviet/update/wiki/Hướng-dẫn-nâng-cấp-module-từ-NukeViet-4.5.06-lên-NukeViet-4.5.07) (từ 4.5.07 đến 4.5.08 không cần cập nhật)

## Chỉnh sửa chức năng bình luận

Tìm trong code chỗ tạo checkss như sau:
```php
        $checkss = md5($module_name . '-' . $area . '-' . NV_COMM_ID . '-' . $allowed . '-' . NV_CACHE_PREFIX);
```
Sửa thành
```php
        $checkss = md5($module_name . '-' . $area . '-' . NV_COMM_ID . '-' . $allowed . '-' . NV_CHECK_SESSION);
```

Tức đổi `NV_CACHE_PREFIX` thành `NV_CHECK_SESSION`. Xác định module có dùng comment của hệ thống bằng cách kiểm tra modules/ten-module/action_mysql.php có insert activecomm vào bảng `NV_CONFIG_GLOBALTABLE` hay không
