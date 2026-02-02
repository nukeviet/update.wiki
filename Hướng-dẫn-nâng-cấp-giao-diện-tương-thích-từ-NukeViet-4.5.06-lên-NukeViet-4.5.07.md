> Chúng tôi cung cấp một công cụ tự động làm các thao tác trong tài liệu này tại đây https://github.com/vinades/updatetheme

## Các bước bắt buộc

Mở themes/ten-theme/css/style.css tìm 
```css
.text-huge {
    font-size: var(--nv-font-size-xxl);
}

```
Thêm vào sau đó 
```css
/* NV Iframe */
.nvck-iframe {
    position: relative;
    width: 100%;
    margin-bottom: 10px;
}

.nvck-iframe>.nvck-iframe-inner>.nvck-iframe-element {
    border: none;
    margin: 0 auto;
    display: block;
}

.nvck-iframe.nvck-iframe-responsive {
    height: 0;
}

.nvck-iframe.nvck-iframe-responsive>.nvck-iframe-inner {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.nvck-iframe.nvck-iframe-responsive>.nvck-iframe-inner>.nvck-iframe-element {
    width: 100%;
    height: 100%;
}

/* NV Docs */
.nvck-docs {
    position: relative;
    width: 100%;
    margin-bottom: 10px;
}

.nvck-docs>.nvck-docs-inner>.nvck-docs-element {
    border: none;
    margin: 0 auto;
    display: block;
}

.nvck-docs.nvck-docs-responsive {
    height: 0;
}

.nvck-docs.nvck-docs-responsive>.nvck-docs-inner {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.nvck-docs.nvck-docs-responsive>.nvck-docs-inner>.nvck-docs-element {
    width: 100%;
    height: 100%;
}

```

Nếu giao diện của bạn không có tệp style.css hoặc không tìm thấy đoạn `.text-huge` thì cứ thêm đoạn css bên trên vào cuối của CSS giao diện.

Nếu giao diện của bạn có themes/ten-theme/js/comment.js thì mở lên tìm
```js
        if (data.editor) {
            window.nveditor["commentcontent"].editing.view.document.on('keydown', (event, data) => {
                if (data.ctrlKey && data.keyCode == 13) {
                    commentform.submit();
                }
            });
        } else {
```
Thay lại thành
```js
        if (!data.editor) {
```

Nếu giao diện của bạn có themes/ten-theme/modules/comment/main.tpl thì mở lên tìm code trong đoạn bắt đầu bằng `<!-- BEGIN: editor -->` và kết thúc bằng `<!-- END: editor -->` tính cả 2 dòng đó, thay thế toàn bộ thành
```html
                <!-- BEGIN: editor -->
                <link rel="stylesheet" href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.css?t={TIMESTAMP}">
                <script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
                <script type="text/javascript">
                (async () => {
                    await ClassicEditor
                    .create(document.getElementById("commentcontent"), {
                        language: '{NV_LANG_INTERFACE}',
                        removePlugins: ["NVBox"],
                        image: {insert: {integrations: ["url"]}},
                        nvmedia: {insert: {integrations: ["url"]}},
                        toolbar: {
                            items: [
                                'undo',
                                'redo',
                                'selectAll',
                                '|',
                                'link',
                                'bookmark',
                                'imageInsert',
                                'nvmediaInsert',
                                'insertTable',
                                'nviframeInsert',
                                'nvdocsInsert',
                                'code',
                                'codeBlock',
                                'horizontalLine',
                                'specialCharacters',
                                'pageBreak',
                                '|',
                                'findAndReplace',
                                'showBlocks',
                                '|',
                                'bulletedList',
                                'numberedList',
                                'outdent',
                                'indent',
                                'blockQuote',
                                'heading',
                                'fontSize',
                                'fontFamily',
                                'fontColor',
                                'fontBackgroundColor',
                                'highlight',
                                'alignment',
                                '|',
                                'bold',
                                'italic',
                                'underline',
                                'emoji',
                                'strikethrough',
                                'subscript',
                                'superscript',
                                '|',
                                'sourceEditing',
                                'nvtools',
                                'removeFormat',
                                'fullscreen'
                            ],
                            shouldNotGroupWhenFull: false
                        },
                        nukeviet: {
                            editorId: 'commentcontent'
                        }
                    }).then(editor => {
                        editor.editing.view.document.on('keydown', (event, data) => {
                            if (data.ctrlKey && data.keyCode == 13) {
                                $('#formcomment form').submit();
                            }
                        });
                    }).catch(error => {
                        console.error(error);
                    });
                })();
                </script>
                <!-- END: editor -->
```

### Cập nhật giao diện module users

Nếu giao diện của bạn có themes/ten-theme/modules/users/lostpass_form.tpl thì mở lên tìm và xoá dòng
```html
                        <input type="hidden" value="" name="gcaptcha_session"/>
```
Tìm dòng:
```html
             <input type="hidden" name="checkss" value="{DATA.checkss}" />
```
Thêm xuống dưới:
```html
            <input type="hidden" value="" name="gcaptcha_session"/>
```

## Các bước tùy chọn, có thể làm hoặc không

### Giao diện chung

> Mục tiêu hỗ trợ hiển thị trình soạn thảo trong Bootstrap Modal (ít có) và tối ưu giao diện bảng biểu trong nội dung soạn thảo

Thêm vào themes/ten-theme/css/style.css
```css
:root {
    --ck-z-default: 100;
    --ck-z-panel: calc(var(--ck-z-default) + 999);
}
```

Cũng trong tệp themes/ten-theme/css/style.css tìm 
```css
figure {
...
}
```
Nếu bên trong dấu ... có `text-align: center;` thì sửa `figure {` thành `figure:not(.table):not(.media):not(.nv-media) {`  
Đồng thời bên trong `margin: 5px 0 10px 0;` hai tham số left right cần để auto ví dụ `margin: 5px auto 10px auto`;

Tìm
```css
.image-style-block-align-right {
    margin-right: 0;
    margin-left: auto;
}

.image-style-block-align-left {
    margin-left: 0;
    margin-right: auto;
}
```
Sửa thành
```css
.image-style-block-align-right {
    margin-right: 0 !important;
    margin-left: auto !important;
}

.image-style-block-align-left {
    margin-left: 0 !important;
    margin-right: auto !important;
}
```

### Module news

> Mục tiêu hỗ trợ block tùy chỉnh dạng mới, nếu không cập nhật thì dùng dạng cũ (block bên trên chuyên mục)

Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì mở lên:

Tìm hàm `viewsubcat_main`, bên trong nó xác định đoạn code tương tự:
```php
            $_block_topcat_by_id = '[' . strtoupper($module_name) . '_TOPCAT_' . $array_row_i['catid'] . ']';
            if (in_array('1', $array_row_i['ad_block_cat'], true)) {
                if (!nv_check_block_topcat_news($array_row_i['catid'])) {
                    nv_add_block_topcat_news($array_row_i['catid']);
                }
                $xtpl->assign('BLOCK_TOPCAT', $_block_topcat_by_id);
                $xtpl->parse('main.listcat.block_topcat');
            } else {
                if (nv_check_block_topcat_news($array_row_i['catid'])) {
                    nv_remove_block_topcat_news($array_row_i['catid']);
                }
            }

            $_block_bottomcat_by_id = '[' . strtoupper($module_name) . '_BOTTOMCAT_' . $array_row_i['catid'] . ']';
            if (in_array('2', $array_row_i['ad_block_cat'], true)) {
                if (!nv_check_block_block_botcat_news($array_row_i['catid'])) {
                    nv_add_block_botcat_news($array_row_i['catid']);
                }
                $xtpl->assign('BLOCK_BOTTOMCAT', $_block_bottomcat_by_id);
                $xtpl->parse('main.listcat.block_bottomcat');
            } else {
                if (nv_check_block_block_botcat_news($array_row_i['catid'])) {
                    nv_remove_block_botcat_news($array_row_i['catid']);
                }
            }
```
Thay lại thành
```php
            if (in_array('1', $array_row_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_TOPCAT', nv_tag2pos_block(nv_get_blcat_tag($array_row_i['catid'], 1)));
                $xtpl->parse('main.listcat.block_topcat');
            }
            if (in_array('2', $array_row_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_BOTTOMCAT', nv_tag2pos_block(nv_get_blcat_tag($array_row_i['catid'], 2)));
                $xtpl->parse('main.listcat.block_bottomcat');
            }
```

Tìm hàm `viewcat_two_column`, bên trong nó xác định đoạn code tương tự
```php
            // Block Top
            $array_catpage_i['ad_block_cat'] = isset($array_catpage_i['ad_block_cat']) ? explode(',', $array_catpage_i['ad_block_cat']) : [];
            if (($a + 1) % 2) {
                $_block_topcat_by_id = '[' . strtoupper($module_name) . '_TOPCAT_' . $array_catpage_i['catid'] . ']';
                if (in_array('1', $array_catpage_i['ad_block_cat'], true)) {
                    if (!nv_check_block_topcat_news($array_catpage_i['catid'])) {
                        nv_add_block_topcat_news($array_catpage_i['catid']);
                    }
                    $xtpl->assign('BLOCK_TOPCAT', $_block_topcat_by_id);
                    $xtpl->parse('main.loopcat.block_topcat');
                } else {
                    if (nv_check_block_topcat_news($array_catpage_i['catid'])) {
                        nv_remove_block_topcat_news($array_catpage_i['catid']);
                    }
                }
            }

            // Block Bottom
            if ($a % 2) {
                $_block_bottomcat_by_id = '[' . strtoupper($module_name) . '_BOTTOMCAT_' . $array_catpage_i['catid'] . ']';
                if (in_array('2', $array_catpage_i['ad_block_cat'], true)) {
                    if (!nv_check_block_block_botcat_news($array_catpage_i['catid'])) {
                        nv_add_block_botcat_news($array_catpage_i['catid']);
                    }
                    $xtpl->assign('BLOCK_BOTTOMCAT', $_block_bottomcat_by_id);
                    $xtpl->parse('main.loopcat.block_bottomcat');
                } else {
                    if (nv_check_block_block_botcat_news($array_catpage_i['catid'])) {
                        nv_remove_block_botcat_news($array_catpage_i['catid']);
                    }
                }
            }
```
Thay lại thành
```php
            // Block Top
            $array_catpage_i['ad_block_cat'] = isset($array_catpage_i['ad_block_cat']) ? explode(',', $array_catpage_i['ad_block_cat']) : [];
            if (($a + 1) % 2 and in_array('1', $array_catpage_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_TOPCAT', nv_tag2pos_block(nv_get_blcat_tag($array_catpage_i['catid'], 1)));
                $xtpl->parse('main.loopcat.block_topcat');
            }

            // Block Bottom
            if ($a % 2 and in_array('2', $array_catpage_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_BOTTOMCAT', nv_tag2pos_block(nv_get_blcat_tag($array_catpage_i['catid'], 2)));
                $xtpl->parse('main.loopcat.block_bottomcat');
            }
```