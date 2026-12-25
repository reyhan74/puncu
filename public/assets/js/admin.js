/* Panel Admin Portal Kecamatan Puncu — interaksi tambahan */
(function () {
    'use strict';

    /* ---------- Konfirmasi hapus / aksi berisiko ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (evt) {
            var msg = form.getAttribute('data-confirm') || 'Apakah Anda yakin?';
            if (!window.confirm(msg)) {
                evt.preventDefault();
            }
        });
    });

    /* ---------- Pratinjau gambar sebelum unggah ---------- */
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = input.getAttribute('data-preview-target');
            var preview = document.getElementById('imagePreview-' + target);
            var placeholder = document.getElementById('imagePlaceholder-' + target);
            var file = input.files && input.files[0];

            if (!preview) { return; }

            if (!file) {
                if (placeholder) { placeholder.hidden = false; }
                preview.hidden = true;
                preview.removeAttribute('src');
                return;
            }

            if (!file.type || file.type.indexOf('image/') !== 0) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = String(e.target.result);
                preview.hidden = false;
                if (placeholder) { placeholder.hidden = true; }
            };
            reader.readAsDataURL(file);
        });
    });

    /* ---------- Tutup otomatis alert admin setelah beberapa detik ---------- */
    if (window.bootstrap && window.bootstrap.Alert) {
        document.querySelectorAll('.admin-alert.alert-success').forEach(function (el) {
            window.setTimeout(function () {
                var inst = window.bootstrap.Alert.getOrCreateInstance(el);
                inst.close();
            }, 6000);
        });
    }
})();
