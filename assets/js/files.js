document.addEventListener('DOMContentLoaded', function () {

    var dropZone  = document.getElementById('dropZone');
    var fileInput = document.getElementById('fileInput');
    var fileList  = document.getElementById('fileList');

    // ---- Drag & Drop ----
    if (dropZone && fileInput) {
        ['dragenter', 'dragover'].forEach(function (evt) {
            dropZone.addEventListener(evt, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('border-blue-500', 'bg-blue-50');
                dropZone.classList.remove('border-gray-300');
            });
        });

        ['dragleave', 'drop'].forEach(function (evt) {
            dropZone.addEventListener(evt, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
                dropZone.classList.add('border-gray-300');
            });
        });

        dropZone.addEventListener('drop', function (e) {
            var files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                renderFileList(files);
            }
        });

        dropZone.addEventListener('click', function (e) {
            if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'INPUT') {
                fileInput.click();
            }
        });

        fileInput.addEventListener('change', function () {
            renderFileList(fileInput.files);
        });
    }

    function renderFileList(files) {
        if (!fileList) return;
        fileList.innerHTML = '';
        if (!files || files.length === 0) return;

        var ul = document.createElement('div');
        ul.className = 'flex flex-wrap gap-2 justify-center';

        for (var i = 0; i < files.length; i++) {
            var f = files[i];
            var sizeKB = (f.size / 1024).toFixed(1);
            var item = document.createElement('span');
            item.className = 'inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-lg text-xs font-medium';
            item.innerHTML = '📄 ' + escapeHtml(f.name) + ' <span class="text-blue-400">(' + sizeKB + ' KB)</span>';
            ul.appendChild(item);
        }
        fileList.appendChild(ul);
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (m) {
            return ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' })[m];
        });
    }

    // ---- Preview Modal ----
    var modal = document.getElementById('previewModal');
    var modalTitle = document.getElementById('previewTitle');
    var modalBody  = document.getElementById('previewBody');

    if (modal) {
        document.querySelectorAll('[data-preview-id]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id   = btn.getAttribute('data-preview-id');
                var mime = btn.getAttribute('data-preview-mime');
                var name = btn.getAttribute('data-preview-name');
                openPreviewModal(id, mime, name);
            });
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closePreviewModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closePreviewModal();
            }
        });
    }

    window.openPreviewModal = function (id, mime, name) {
        var url = 'index.php?page=files&action=preview&id=' + id;
        modalTitle.textContent = name;

        if (mime.startsWith('image/')) {
            modalBody.innerHTML = '<img src="' + url + '" alt="" class="max-w-full max-h-[80vh] object-contain">';
        } else if (mime === 'application/pdf') {
            modalBody.innerHTML = '<iframe src="' + url + '" class="w-full h-[80vh]" frameborder="0"></iframe>';
        } else {
            modalBody.innerHTML = '<p class="p-8 text-gray-500">Preview not supported.</p>';
        }
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    window.closePreviewModal = function () {
        if (!modal) return;
        modal.classList.add('hidden');
        modalBody.innerHTML = '';
        document.body.style.overflow = '';
    };

    // ---- Filter file table (file manager only) ----
    var filterInput = document.getElementById('filterInput');
    var fileTable   = document.getElementById('fileTable');
    if (filterInput && fileTable) {
        filterInput.addEventListener('input', function () {
            var q = filterInput.value.toLowerCase();
            fileTable.querySelectorAll('.file-row').forEach(function (row) {
                var name = row.querySelector('.file-name')?.textContent.toLowerCase() || '';
                row.style.display = name.includes(q) ? '' : 'none';
            });
        });
    }
});
