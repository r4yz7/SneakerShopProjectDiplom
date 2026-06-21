function changeImage(url, element) {
    const mainImg = document.getElementById('mainImage');
    if (!mainImg) return;

    mainImg.style.opacity = '0'; 
    setTimeout(() => {
        mainImg.src = url;
        mainImg.style.opacity = '1';
    }, 200);

    // Скидаємо бордери всім мініатюрам
    document.querySelectorAll('.thumb-item').forEach(item => {
        item.style.borderColor = '#eee';
    });
    // Підсвічуємо поточну
    element.style.borderColor = '#20b2aa';
}

document.addEventListener('DOMContentLoaded', function() {
    const sizeButtons = document.querySelectorAll('.size-selector');
    const sizeInput = document.getElementById('selectedSize');
    const cartBtn = document.getElementById('addToCartBtn');

    if (sizeButtons.length > 0) {
        sizeButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // 1. Скидаємо стиль всіх кнопок розмірів
                sizeButtons.forEach(b => {
                    b.style.borderColor = '#ddd';
                    b.style.color = '#000';
                    b.style.background = 'white';
                });

                this.style.borderColor = '#20b2aa';
                this.style.color = '#20b2aa';
                this.style.background = '#f0fdfd';

                if (sizeInput) sizeInput.value = this.innerText;
                if (cartBtn) {
                    cartBtn.disabled = false;
                    cartBtn.style.opacity = '1';
                    cartBtn.style.cursor = 'pointer';
                }
            });
        });
    }

    const firstThumb = document.querySelector('.thumb-item');
    if (firstThumb) {
        firstThumb.style.borderColor = '#20b2aa';
    }
});