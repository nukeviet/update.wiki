> Chúng tôi cung cấp một công cụ tự động làm các thao tác trong tài liệu này tại đây https://github.com/vinades/updatetheme

**Các bước bắt buộc**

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

**Các bước tùy chọn, có thể làm hoặc không**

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
