class AuthManager {
    constructor() {
        this.users = JSON.parse(localStorage.getItem('users')) || [];
        this.initEventListeners();
    }

    initEventListeners() {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleLogin(e.target);
            });
        }

        if (registerForm) {
            registerForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleRegister(e.target);
            });
        }
    }

    handleLogin(form) {
        const email = form.email.value;
        const password = form.password.value;

        const user = this.users.find(u => u.email === email && u.password === password);

        if (user) {
            if (user.isAdmin) {
                localStorage.setItem('adminToken', 'admin_' + Date.now());
                localStorage.setItem('userEmail', email);
                window.location.href = '../admin/products.html';
            } else {
                localStorage.setItem('userToken', 'user_' + Date.now());
                localStorage.setItem('userEmail', email);
                window.location.href = '../index.html';
            }
        } else {
            alert('Email hoặc mật khẩu không đúng!');
        }
    }

    handleRegister(form) {
        const email = form.email.value;
        const password = form.password.value;
        const confirmPassword = form.confirmPassword.value;

        if (password !== confirmPassword) {
            alert('Mật khẩu xác nhận không khớp!');
            return;
        }

        if (this.users.some(u => u.email === email)) {
            alert('Email đã tồn tại!');
            return;
        }

        const newUser = {
            id: Date.now(),
            email,
            password,
            isAdmin: false
        };

        this.users.push(newUser);
        localStorage.setItem('users', JSON.stringify(this.users));
        
        alert('Đăng ký thành công!');
        window.location.href = 'login.html';
    }

    static checkAuth() {
        const adminToken = localStorage.getItem('adminToken');
        const userToken = localStorage.getItem('userToken');

        if (!adminToken && window.location.href.includes('/admin/')) {
            window.location.href = '../auth/login.html';
        }

        if (!userToken && !adminToken && window.location.href.includes('/cart/')) {
            window.location.href = '../auth/login.html';
        }
    }

    checkLoginStatus() {
        const userToken = localStorage.getItem('userToken');
        const userEmail = localStorage.getItem('userEmail');
        const authButtons = document.getElementById('authButtons');
        const userMenu = document.getElementById('userMenu');
        const userEmailElement = document.getElementById('userEmail');

        if (userToken && userEmail) {
            if (authButtons) authButtons.style.display = 'none';
            if (userMenu) {
                userMenu.style.display = 'block';
                userEmailElement.textContent = userEmail;
            }
        } else {
            if (authButtons) authButtons.style.display = 'block';
            if (userMenu) userMenu.style.display = 'none';
        }
    }
}

// Khởi tạo Auth Manager
const authManager = new AuthManager();

// Kiểm tra xác thực
AuthManager.checkAuth(); 