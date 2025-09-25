// Dữ liệu sản phẩm mẫu
const products = [
    {
        id: 1,
        name: "iPhone 13 Pro Max",
        price: 28990000,
        brand: "apple",
        image: "images/iphone-13-pro-max.jpg",
        description: "iPhone 13 Pro Max 128GB"
    },
    {
        id: 2,
        name: "Samsung Galaxy S21 Ultra",
        price: 25990000,
        brand: "samsung",
        image: "images/samsung-s21-ultra.jpg",
        description: "Samsung Galaxy S21 Ultra 5G"
    },
    // Thêm các sản phẩm khác...
];

// Format giá tiền
function formatPrice(price) {
    return price.toLocaleString('vi-VN', {
        style: 'currency',
        currency: 'VND'
    });
}

// Render sản phẩm
function renderProducts(productList = products) {
    const productGrid = document.querySelector('.product-grid');
    productGrid.innerHTML = '';

    productList.forEach(product => {
        const productCard = `
            <div class="product-card" data-brand="${product.brand}">
                <img src="${product.image}" alt="${product.name}">
                <h3>${product.name}</h3>
                <p class="price">${formatPrice(product.price)}</p>
                <p>${product.description}</p>
                <button onclick="addToCart(${product.id})">Thêm vào giỏ hàng</button>
            </div>
        `;
        productGrid.innerHTML += productCard;
    });
} 