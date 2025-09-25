// Initialize Swiper for main product images
const productSwiper = new Swiper('.product-slider', {
    loop: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
});

// Initialize thumbnail slider
const thumbnailSwiper = new Swiper('.thumbnail-slider', {
    spaceBetween: 10,
    slidesPerView: 4,
    freeMode: true,
    watchSlidesProgress: true,
});

// Link main slider with thumbnail slider
productSwiper.controller.control = thumbnailSwiper;
thumbnailSwiper.controller.control = productSwiper;

// Handle color selection
const colorButtons = document.querySelectorAll('.color-btn');
colorButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons
        colorButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');
        // Update product image based on color (if needed)
        updateProductImages(button.getAttribute('data-color'));
    });
});

// Handle storage selection
const storageButtons = document.querySelectorAll('.storage-btn');
storageButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons
        storageButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');
        // Update price based on storage option
        updatePrice(button.textContent);
    });
});

// Function to update product images based on color
function updateProductImages(color) {
    // Add logic to change product images based on color selection
    console.log(`Updating images for color: ${color}`);
}

// Function to update price based on storage
function updatePrice(storage) {
    const basePrice = 34990000;
    let finalPrice = basePrice;
    
    // Add price difference based on storage
    switch(storage) {
        case '512GB':
            finalPrice += 4000000;
            break;
        case '1TB':
            finalPrice += 8000000;
            break;
    }
    
    // Update price display
    document.querySelector('.current-price').textContent = 
        new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' })
        .format(finalPrice);
}

// Handle Buy Now button
document.querySelector('.buy-now').addEventListener('click', () => {
    const selectedColor = document.querySelector('.color-btn.active').querySelector('.color-name').textContent;
    const selectedStorage = document.querySelector('.storage-btn.active').textContent;
    
    // Add to cart and redirect to checkout
    console.log(`Buying: iPhone 15 Pro Max - ${selectedColor} - ${selectedStorage}`);
    // Implement checkout logic here
});

// Handle Add to Cart button
document.querySelector('.add-to-cart').addEventListener('click', () => {
    const selectedColor = document.querySelector('.color-btn.active').querySelector('.color-name').textContent;
    const selectedStorage = document.querySelector('.storage-btn.active').textContent;
    
    // Add to cart logic
    console.log(`Added to cart: iPhone 15 Pro Max - ${selectedColor} - ${selectedStorage}`);
    // Implement cart update logic here
}); 