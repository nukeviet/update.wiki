> Chúng tôi cung cấp một công cụ tự động làm các thao tác trong tài liệu này tại đây https://github.com/vinades/updatetheme

### Chuyển ckeditor 4 sang 5 và tiến tới gỡ bỏ ckeditor 4 sau 1 năm

**Làm bước này nếu bạn muốn tối ưu. Không bắt buộc**

Nếu giao diện của bạn có themes/ten_theme/module/users/theme.php thì mở lên tìm và xóa  
```php
        if (defined('CKEDITOR')) {
            $xtpl->parse('main.tab_edit_others.ckeditor');
        }
```

Nếu giao diện của bạn có themes/ten_theme/module/users/info.tpl thì mở lên tìm và xóa 
```html
            <!-- BEGIN: ckeditor --><script>for(var i in CKEDITOR.instances){CKEDITOR.instances[i].on('change',function(){CKEDITOR.instances[i].updateElement()})}</script><!-- END: ckeditor -->
```

Nếu giao diện của bạn có themes/ten_theme/js/users.js thì mở lên tìm xóa đoạn code sau trong hàm `reg_validForm`   
```js 
    // Xử lý các trình soạn thảo
    if ("undefined" != typeof CKEDITOR)
        for (var c in CKEDITOR.instances) $("#" + c).val(CKEDITOR.instances[c].getData());
```

**Bắt buộc làm các bước này**

Nếu giao diện của bạn có themes/ten_theme/module/comment/main.tpl thì mở lên tìm  
```html
                <!-- BEGIN: editor -->
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript">CKEDITOR.replace('commentcontent', { width: '100%', height: '200px', removePlugins: 'uploadfile,uploadimage,autosave' });</script>
                <!-- END: editor -->
```
Thay lại thành  
```html
                <!-- BEGIN: editor -->
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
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
                                'imageInsert',
                                'nvmediaInsert',
                                'insertTable',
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
                                'strikethrough',
                                'subscript',
                                'superscript',
                                '|',
                                'sourceEditing',
                                'restrictedEditingException',
                                'removeFormat'
                            ],
                            shouldNotGroupWhenFull: false
                        }
                    })
                    .then(editor => {
                        window.nveditor = window.nveditor || [];
                        window.nveditor["commentcontent"] = editor;
                        if (editor.sourceElement && editor.sourceElement instanceof HTMLTextAreaElement && editor.sourceElement.form) {
                            editor.sourceElement.dataset.editorname = "commentcontent";
                            editor.sourceElement.form.addEventListener("submit", event => {
                                // Xử lý khi submit form thông thường
                                editor.sourceElement.value = editor.getData();
                            });
                        }
                    })
                    .catch(error => {
                        console.error(error);
                    });
                })();
                </script>
                <!-- END: editor -->
```

Nếu giao diện của bạn có themes/ten_theme/js/comment.js thì mở lên tìm    
```js
        CKEDITOR.instances['commentcontent'].setData('', function() {
            this.updateElement()
        })
```
Sửa lại thành  
```js
        window.nveditor['commentcontent'].setData('');
        $('#commentcontent').val('');
```

Tìm  
```js
            CKEDITOR.instances['commentcontent'].insertText("@" + post_name + " ");
```
Sửa lại thành  
```js
            window.nveditor['commentcontent'].model.change(() => {
                window.nveditor['commentcontent'].model.insertContent(window.nveditor['commentcontent'].data.toModel(window.nveditor['commentcontent'].data.processor.toView("@" + post_name + "&nbsp;")), window.nveditor['commentcontent'].model.document.selection);
            });
            window.nveditor['commentcontent'].editing.view.focus();
```

Tìm  
```js
        CKEDITOR.instances['commentcontent'].updateElement()
```
Sửa lại thành  
```js
        $('#commentcontent').val(window.nveditor['commentcontent'].getData());
```

Tìm   
```js
            CKEDITOR.instances['commentcontent'].on('key', function(event) {
                if (event.data.keyCode === 1114125) {
                    commentform.submit()
                }
            });
```
Sửa lại thành  
```js
            window.nveditor["commentcontent"].editing.view.document.on('keydown', (event, data) => {
                if (data.ctrlKey && data.keyCode == 13) {
                    commentform.submit();
                }
            });
```

Nếu giao diện của bạn có themes/ten_theme/module/news/detail.tpl thì mở lên tìm  
```html
<link href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/styles/github.css" rel="stylesheet">
```
Sửa lại thành   
```html
<link href="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/highlight/github.min.css" rel="stylesheet">
```

Tìm  
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/highlight.pack.js"></script>
```
Sửa lại thành  
```html
<script type="text/javascript" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/highlight/highlight.min.js"></script>
```

### Cập nhật hỗ trợ plugin NVMedia (không bắt buộc)

Mở themes/theme-cua-ban/css/style.css tìm đoạn:
```css
/* Media */
figure.media {
    clear: both;
    margin: 5px 0 10px 0;
    display: block;
    min-width: 10px;
}
```
Thêm xuống dưới
```css

/* NV-Media */
figure.nv-media {
    clear: both;
    margin: 5px 0 10px 0;
    display: block;
    min-width: 10px;
}

figure.nv-media video,
figure.nv-media audio {
    max-width: 100%;
    margin: 0 auto;
    display: block;
}
```
Để hỗ trợ chèn media trong ckeditor 5
