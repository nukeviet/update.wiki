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

**Cập nhật news.css**

Nếu giao diện của bạn có themes/ten-theme/css/news.css thì thêm xuống dưới cùng
```css


.witdh-100p {
    width: 100%;
}
```

**Cập nhật news.js**

Nếu giao diện của bạn có themes/ten-theme/js/news.js thì:

Tìm
```js
    $('.submit-post').hover(function(){
```
Thêm lên trên
```js
    $('[data-toggle="pickaudio"]').click(function() {
        var $this = $(this);
        var area = "voice_" + $this.data('id');
        var path = CFG.uploads_dir_user;
        var currentpath = CFG.upload_current;
        var currentfile = $("#voice_" + $this.data('id')).val();
        var type = "file";
        nv_open_browse(script_name + "?" + nv_name_variable + "=upload&popup=1&area=" + area + "&path=" + encodeURIComponent(path) + "&type=" + type + "&currentpath=" + encodeURIComponent(currentpath) + '&currentfile=' + encodeURIComponent(currentfile), "NVImg", 850, 420, "resizable=no,scrollbars=no,toolbar=no,location=no,status=no");
        return false;
    });
```

Thêm xuống dưới cùng của file
```js
function nv_change_voice_weight(id, tokend) {
    var new_weight = $('#change_weight_' + id).val();
    $('#change_weight_' + id).prop('disabled', true);
    $.post(
        script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=voices&nocache=' + new Date().getTime(),
        'changeweight=' + tokend + '&id=' + id + '&new_weight=' + new_weight, function(res) {
        $('#change_weight_' + id).prop('disabled', false);
        var r_split = res.split("_");
        if (r_split[0] != 'OK') {
            alert(nv_is_change_act_confirm[2]);
        }
        location.reload();
    });
}

function nv_change_voice_status(id, tokend) {
    $('#change_status' + id).prop('disabled', true);
    $.post(
        script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=voices&nocache=' + new Date().getTime(),
        'changestatus=' + tokend + '&id=' + id, function(res) {
        $('#change_status' + id).prop('disabled', false);
        if (res != 'OK') {
            alert(nv_is_change_act_confirm[2]);
            location.reload();
        }
    });
}

function nv_delele_voice(id, tokend) {
    if (confirm(nv_is_del_confirm[0])) {
        $.post(
            script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=voices&nocache=' + new Date().getTime(),
            'delete=' + tokend + '&id=' + id, function(res) {
            var r_split = res.split("_");
            if (r_split[0] == 'OK') {
                location.reload();
            } else {
                alert(nv_is_del_confirm[2]);
            }
        });
    }
}
```

