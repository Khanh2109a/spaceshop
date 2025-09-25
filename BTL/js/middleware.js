class AuthMiddleware {
    static checkAuth() {
        const userToken = localStorage.getItem('userToken');
        const adminToken = localStorage.getItem('adminToken');
        const currentPath = window.location.pathname;

        // Các route yêu cầu đăng nhập
        const protectedRoutes = [
            '/cart.html',
            '/checkout.html',
            '/profile.html'
        ];

        // Các route chỉ dành cho admin
        const adminRoutes = [
            '/admin/'
        ];

        // Kiểm tra route admin
        if (currentPath.includes('/admin/') && !adminToken) {
            window.location.href = '/auth/login.html';
            return;
        }

        // Kiểm tra route protected
        if (protectedRoutes.some(route => currentPath.includes(route)) && !userToken && !adminToken) {
            window.location.href = '/auth/login.html';
            return;
        }

        // Redirect nếu đã đăng nhập mà vào trang login/register
        if ((currentPath.includes('/login.html') || currentPath.includes('/register.html')) 
            && (userToken || adminToken)) {
            window.location.href = '/';
            return;
        }
    }
}

// Chạy kiểm tra khi trang load
document.addEventListener('DOMContentLoaded', () => {
    AuthMiddleware.checkAuth();
}); 