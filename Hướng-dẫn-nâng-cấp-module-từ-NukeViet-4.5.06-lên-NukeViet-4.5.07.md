Xem hướng dẫn nâng cấp module lên 4.5.06 [tại đây](https://github.com/nukeviet/update/wiki/Hướng-dẫn-nâng-cấp-module-từ-NukeViet-4.5.05-lên-NukeViet-4.5.06)

## Chuyển dùng Ckeditor 4 sang Ckeditor 5

### Nếu module của bạn đang ở bản 4.5.06

Làm thêm các bước sau.

Khi gọi js của editor ví dụ như

```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
```

Thì bổ sung thêm css lên bên trên đoạn đó
```html
<link rel="stylesheet" href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.css?t={TIMESTAMP}">
```

Trong phần khởi tạo `await ClassicEditor.create(...` ở `toolbar` thêm các toolbar: bookmark, nviframeInsert, nvdocsInsert, emoji, nvtools, fullscreen. Đồng thời bỏ toolbar restrictedEditingException

Bổ sung thêm vào đoạn khởi tạo 
```
nukeviet: {
    editorId: 'commentcontent'
}
```
Trong đó commentcontent là id của trình soạn thảo (được hiểu là name của textarea). 

Xóa bỏ `.then(editor => {...})` nếu trong đó bạn không có code riêng nào.

Bạn có thể tham khảo code đầy đủ sau cập nhật như thế này:
```html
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
    }).catch(error => {
        console.error(error);
    });
})();
</script>
```

### Nếu module của bạn đang ở bản thấp hơn

Trường hợp dùng CKEditor trực tiếp qua js:
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/ckeditor.js?t={TIMESTAMP}"></script>
CKEDITOR.replace('content', {width: '100%',height: '200px',removePlugins: 'uploadfile,uploadimage,autosave'});
```
Cần thay thành dạng như
```html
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
    }).catch(error => {
        console.error(error);
    });
})();
</script>
```

Trường hợp dùng CKEditor thông qua PHP:
```php
if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
} elseif (!nv_function_exists('nv_aleditor') and file_exists(NV_ROOTDIR . '/' . NV_EDITORSDIR . '/ckeditor/ckeditor.js')) {
    define('NV_EDITOR', true);
    define('NV_IS_CKEDITOR', true);
    $my_head .= '<script type="text/javascript" src="' . NV_BASE_SITEURL . NV_EDITORSDIR . '/ckeditor/ckeditor.js"></script>';

    /**
     * nv_aleditor()
     *
     * @param mixed $textareaname
     * @param string $width
     * @param string $height
     * @param string $val
     * @param string $customtoolbar
     * @return
     */
    function nv_aleditor($textareaname, $width = '100%', $height = '450px', $val = '', $customtoolbar = '')
    {
        global $module_data;
        $return = '<textarea style="width: ' . $width . '; height:' . $height . ';" id="' . $module_data . '_' . $textareaname . '" name="' . $textareaname . '">' . $val . '</textarea>';
        $return .= "<script type=\"text/javascript\">
        CKEDITOR.replace( '" . $module_data . '_' . $textareaname . "', {" . (!empty($customtoolbar) ? 'toolbar : "' . $customtoolbar . '",' : '') . " width: '" . $width . "',height: '" . $height . "',removePlugins: 'uploadfile,uploadimage'});
        </script>";
        return $return;
    }
}
```
Thay lại thành
```php
if (!defined('NV_EDITOR')) {
    define('NV_EDITOR', 'ckeditor5-classic');
}
require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
```
