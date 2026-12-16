document.addEventListener('DOMContentLoaded', function(){
    const picker = document.getElementById('colorPicker');
    const preview = document.getElementById('colorPreview');
    const hex = document.getElementById('colorHex');
    const copyBtn = document.getElementById('copyColor');
    if(!picker || !preview || !hex) return;

    function updateAll(value){
        preview.style.background = value;
        try{ picker.value = value; }catch(e){}
        hex.value = value.toUpperCase();
    }

    picker.addEventListener('input', e=> updateAll(e.target.value));

    hex.addEventListener('change', e=>{
        let v = e.target.value.trim();
        if(!/^#([0-9A-F]{3}|[0-9A-F]{6})$/i.test(v)){
            if(/^([0-9A-F]{3}|[0-9A-F]{6})$/i.test(v)) v = '#'+v;
            else { e.target.classList.add('is-invalid'); return; }
        }
        e.target.classList.remove('is-invalid');
        updateAll(v);
    });

    if(copyBtn){
        copyBtn.addEventListener('click', ()=>{
            if(!navigator.clipboard) return;
            navigator.clipboard.writeText(hex.value).then(()=>{
                const orig = copyBtn.innerText;
                copyBtn.innerText = 'Copied!';
                setTimeout(()=> copyBtn.innerText = orig, 1500);
            }).catch(()=>{});
        });
    }

    updateAll(picker.value || '#4E73DF');
});
// Admin JS - small helpers
$(function () {
    // Simple client side form validation highlight
    $('form[novalidate]').on('submit', function (e) {
        var valid = true;
        $(this).find('[required]').each(function () {
            if (!$(this).val()) { valid = false; $(this).addClass('is-invalid'); }
            else $(this).removeClass('is-invalid');
        });
        if (!valid) { e.preventDefault(); }
    });

    // File preview: update three preview images when a file is selected
    $('#coverInput').on('change', function (e) {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (evt) {
            var src = evt.target.result;
            $('#coverPreviewCircleLarge, #coverPreviewCircle, #coverPreviewSquare, #coverPreviewRounded').attr('src', src);
        };
        reader.readAsDataURL(file);
    });

    // Optional: show toast or small feedback (simple example)
    function showToast(message, type) {
        var toast = $('<div class="toast align-items-center text-bg-' + (type || 'primary') + ' border-0" role="alert" aria-live="assertive" aria-atomic="true">')
            .append('<div class="d-flex"><div class="toast-body">' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>');
        $('#toastContainer').append(toast);
        var b = new bootstrap.Toast(toast[0], { delay: 3000 });
        b.show();
    }

    // Live list search: filters table rows in the same card
    $('.list-search').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        var card = $(this).closest('.card');
        var tbody = card.find('table tbody');
        if (!tbody.length) return;
        if (!q) {
            tbody.find('tr').show();
            return;
        }
        tbody.find('tr').each(function () {
            var text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(q) !== -1);
        });
    });

    // Trigger filtering on page load for filled search inputs (e.g., from GET param)
    $('.list-search').each(function () { $(this).trigger('input'); });

    // Show server-sent messages (via ?msg=) using the toast helper
    try {
        var params = new URLSearchParams(window.location.search);
        var msg = params.get('msg');
        if (msg) {
            showToast(decodeURIComponent(msg), 'success');
            // optional: remove msg from URL to avoid repeated toast on refresh
            params.delete('msg');
            var newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
            history.replaceState({}, document.title, newUrl);
        }
    } catch (e) { /* ignore in old browsers */ }

    // Mobile Sidebar Toggle Functionality
    $('#sidebarToggle').on('click', function () {
        $('#mobileSidebar').toggleClass('show');
        $('#sidebarOverlay').toggleClass('show');
    });

    // Close sidebar when clicking overlay
    $('#sidebarOverlay').on('click', function () {
        $('#mobileSidebar').removeClass('show');
        $('#sidebarOverlay').removeClass('show');
    });

    // Close sidebar when clicking a link (optional, for better UX)
    $('#mobileSidebar a').on('click', function () {
        if ($(window).width() < 992) {
            $('#mobileSidebar').removeClass('show');
            $('#sidebarOverlay').removeClass('show');
        }
    });

    // Hover-delete effects: Show delete button on hover
    $(document).on('mouseenter', '.hoverdelete-wrap', function () {
        var btn = $(this).find('.hoverdelete-btn');
        var img = $(this).find('img.hoverdelete');
        
        // Add visual effects on hover
        img.stop(true, false).animate({ opacity: 0.85 }, 200);
        btn.stop(true, false).fadeIn(200);
    });

    // Hover-delete effects: Hide delete button on mouse leave
    $(document).on('mouseleave', '.hoverdelete-wrap', function () {
        var btn = $(this).find('.hoverdelete-btn');
        var img = $(this).find('img.hoverdelete');
        
        // Restore normal state on mouse leave
        img.stop(true, false).animate({ opacity: 1 }, 200);
        btn.stop(true, false).fadeOut(200);
    });

    // Handle hover-delete button clicks
    $(document).on('click', '.hoverdelete-btn', function (e) {
        e.preventDefault();
        if (!confirm('Delete this image?')) return;
        var wrap = $(this).closest('.hoverdelete-wrap');
        if (wrap.length) wrap.fadeOut(300, function() {
            $(this).remove();
        });
    });

});