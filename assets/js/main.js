/**
 * Mxd Market - JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // === Mobile Menu ===
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mainNav.classList.toggle('active');
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }

    // === Hero Slider ===
    const slides = document.querySelectorAll('.slide');
    const sliderDots = document.getElementById('sliderDots');
    const sliderPrev = document.getElementById('sliderPrev');
    const sliderNext = document.getElementById('sliderNext');
    let currentSlide = 0;
    let slideInterval;

    if (slides.length > 0 && sliderDots) {
        // Create dots
        slides.forEach((_, index) => {
            const dot = document.createElement('span');
            dot.classList.add('dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(index));
            sliderDots.appendChild(dot);
        });

        function goToSlide(index) {
            slides[currentSlide].classList.remove('active');
            sliderDots.children[currentSlide].classList.remove('active');
            currentSlide = index;
            slides[currentSlide].classList.add('active');
            sliderDots.children[currentSlide].classList.add('active');
        }

        function nextSlide() {
            goToSlide((currentSlide + 1) % slides.length);
        }

        function prevSlide() {
            goToSlide((currentSlide - 1 + slides.length) % slides.length);
        }

        if (sliderNext) sliderNext.addEventListener('click', nextSlide);
        if (sliderPrev) sliderPrev.addEventListener('click', prevSlide);

        // Auto-play
        slideInterval = setInterval(nextSlide, 5000);

        // Pause on hover
        const sliderContainer = document.querySelector('.hero-slider');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => clearInterval(slideInterval));
            sliderContainer.addEventListener('mouseleave', () => {
                slideInterval = setInterval(nextSlide, 5000);
            });
        }
    }

    // === Add to Cart (AJAX) ===
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            addToCart(productId, 1);
        });
    });

    // Detail page add to cart
    const detailCartBtn = document.querySelector('.add-to-cart-detail');
    if (detailCartBtn) {
        detailCartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const qty = document.getElementById('productQty').value;
            addToCart(productId, qty);
        });
    }

    function addToCart(productId, quantity) {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        formData.append('ajax', '1');

        // Déterminer l'URL de base du site à partir du favicon
        const iconLink = document.querySelector('link[rel="icon"]');
        let baseUrl = '';
        if (iconLink) {
            baseUrl = iconLink.href.replace('/assets/images/logo.jpg', '');
        } else {
            // Fallback: détecter depuis l'URL actuelle
            const path = window.location.pathname;
            const mxdIndex = path.indexOf('/mxd_market');
            if (mxdIndex !== -1) {
                baseUrl = window.location.origin + path.substring(0, mxdIndex + '/mxd_market'.length);
            } else {
                baseUrl = window.location.origin;
            }
        }

        fetch(baseUrl + '/pages/cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart badge
                const badge = document.querySelector('.cart-badge');
                if (badge) {
                    badge.textContent = data.cart_count;
                } else {
                    const cartIcon = document.querySelector('.cart-icon');
                    if (cartIcon) {
                        const newBadge = document.createElement('span');
                        newBadge.classList.add('cart-badge');
                        newBadge.textContent = data.cart_count;
                        cartIcon.appendChild(newBadge);
                    }
                }
                showNotification('Produit ajouté au panier !', 'success');
            }
        })
        .catch(() => {
            // Fallback: redirect to cart page
            window.location.href = baseUrl + '/pages/cart.php?action=add&product_id=' + productId + '&quantity=' + quantity;
        });
    }

    // === Quantity Selector (Detail Page) ===
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const qtyInput = document.getElementById('productQty');

    if (qtyMinus && qtyPlus && qtyInput) {
        qtyMinus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            if (val > 1) qtyInput.value = val - 1;
        });
        qtyPlus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.max);
            if (val < max) qtyInput.value = val + 1;
        });
    }

    // === Product Tabs ===
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.dataset.tab;
            
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // === Account Tabs ===
    document.querySelectorAll('.account-nav a[data-tab]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.dataset.tab;
            
            document.querySelectorAll('.account-nav a').forEach(a => a.classList.remove('active'));
            document.querySelectorAll('.account-tab').forEach(t => t.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // === Flash Message Close ===
    document.querySelectorAll('.flash-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.flash-message').style.display = 'none';
        });
    });

    // === Newsletter Form ===
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            showNotification('Merci pour votre inscription !', 'success');
            this.reset();
        });
    }

    // === Toggle Password ===
    window.togglePassword = function(fieldId) {
        const field = document.getElementById(fieldId);
        const btn = field.parentElement.querySelector('.toggle-password i');
        if (field.type === 'password') {
            field.type = 'text';
            btn.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            btn.classList.replace('fa-eye-slash', 'fa-eye');
        }
    };

    // === Notification Toast ===
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 10000;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            animation: slideIn 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100px)';
            notification.style.transition = 'all 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // === Smooth scroll for anchor links ===
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});

// CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);
