Tài liệu này giúp bạn nâng cấp giao diện của mình từ NukeViet 4.5.00 lên các phiên bản cao hơn trong cùng dòng 4.5

Hướng dẫn: Bạn đọc và làm từ trên xuống dưới theo thứ tự tăng dần của phiên bản. Cập nhật này là không bắt buộc bạn có thể làm hoặc không. Nếu làm bạn giao diện của bạn sẽ sử dụng được các tính năng mới, nếu không làm các tính năng mới sẽ không có nhưng không lỗi gì.

## Từ 4.5.00 lên 4.5.01

[Hướng dẫn nâng cấp giao diện tương thích từ NukeViet 4.5.00 lên NukeViet 4.5.01](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.5.00-l%C3%AAn-NukeViet-4.5.01)

## Từ 4.5.01 lên 4.5.02

### Cập nhật giao diện module news

> Làm mục này để có tính năng báo nói trong giao diện

**Cập nhật theme.php**

Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì:

Tìm:
```php
    if ($news_contents['allowed_send'] == 1) {
```
Thêm lên trên
```php
    // Xuất giọng đọc
    if (!empty($news_contents['current_voice'])) {
        foreach ($news_contents['voicedata'] as $voice) {
            $xtpl->assign('VOICE', $voice);
            $xtpl->parse('main.show_player.loop');
        }

        $xtpl->parse('main.show_player');
    }


```

Tìm
```php
$news_contents['addtime'] = nv_date('d/m/Y h:i:s', $news_contents['addtime']);
```
Thêm xuống dưới
```php
$news_contents['css_autoplay'] = $news_contents['autoplay'] ? ' checked' : '';
```