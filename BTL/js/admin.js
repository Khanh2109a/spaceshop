// Quản lý sản phẩm
class ProductManager {
    constructor() {
        this.products = JSON.parse(localStorage.getItem('products')) || [];
        this.initEventListeners();
        this.renderProducts();
    }

    initEventListeners() {
        // Mở modal thêm sản phẩm
        document.getElementById('addProductBtn').addEventListener('click', () => {
            this.showModal();
        });

        // Đóng modal
        document.querySelector('.close-modal').addEventListener('click', () => {
            this.hideModal();
        });

        // Submit form
        document.getElementById('productForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit(e.target);
        });
    }

    showModal(product = null) {
        const modal = document.getElementById('productModal');
        const form = document.getElementById('productForm');
        
        if (product) {
            // Edit mode
            form.elements.name.value = product.name;
            form.elements.price.value = product.price;
            form.elements.brand.value = product.brand;
            form.elements.description.value = product.description;
            form.dataset.productId = product.id;
        } else {
            // Add mode
            form.reset();
            delete form.dataset.productId;
        }
        
        modal.style.display = 'block';
    }

    hideModal() {
        document.getElementById('productModal').style.display = 'none';
    }

    handleFormSubmit(form) {
        const formData = new FormData(form);
        const productData = {
            id: form.dataset.productId || Date.now(),
            name: formData.get('name'),
            price: Number(formData.get('price')),
            brand: formData.get('brand'),
            description: formData.get('description'),
            image: 'default-image.jpg' // In real app, handle image upload
        };

        if (form.dataset.productId) {
            // Update existing product
            this.updateProduct(productData);
        } else {
            // Add new product
            this.addProduct(productData);
        }

        this.hideModal();
        this.renderProducts();
    }

    addProduct(product) {
        this.products.push(product);
        this.saveProducts();
    }

    updateProduct(updatedProduct) {
        const index = this.products.findIndex(p => p.id === updatedProduct.id);
        if (index !== -1) {
            this.products[index] = updatedProduct;
            this.saveProducts();
        }
    }

    deleteProduct(productId) {
        this.products = this.products.filter(p => p.id !== productId);
        this.saveProducts();
        this.renderProducts();
    }

    saveProducts() {
        localStorage.setItem('products', JSON.stringify(this.products));
    }

    renderProducts() {
        const tbody = document.getElementById('productTableBody');
        tbody.innerHTML = this.products.map(product => `
            <tr>
                <td>${product.id}</td>
                <td><img src="../images/${product.image}" width="50"></td>
                <td>${product.name}</td>
                <td>${product.price.toLocaleString('vi-VN')}đ</td>
                <td>${product.brand}</td>
                <td>
                    <button onclick="productManager.showModal(${JSON.stringify(product)})">
                        Sửa
                    </button>
                    <button onclick="productManager.deleteProduct(${product.id})">
                        Xóa
                    </button>
                </td>
            </tr>
        `).join('');
    }
}

// Khởi tạo quản lý sản phẩm
const productManager = new ProductManager();

// Xử lý đăng xuất
document.getElementById('logoutBtn').addEventListener('click', (e) => {
    e.preventDefault();
    localStorage.removeItem('adminToken');
    window.location.href = '../auth/login.html';
}); 