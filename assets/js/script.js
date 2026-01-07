function deleteItem(id, type) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        window.location.href = '?delete=' + id + '&type=' + type;
    }
}

function editItem(id, type) {
    document.getElementById('editForm-' + id).style.display = 'block';
}

function closeEdit(id) {
    document.getElementById('editForm-' + id).style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
});
