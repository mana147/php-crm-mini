// Confirm before delete
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.dataset.confirm || 'Bạn có chắc muốn xóa?')) {
                e.preventDefault();
            }
        });
    });
});
