// Mobile Menu Toggle
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');

if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    const navLinkItems = navLinks.querySelectorAll('a');
    navLinkItems.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });
}

// Smooth Scroll for Navigation Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offset = 80;
            const targetPosition = target.offsetTop - offset;
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Navbar Background on Scroll
const navbar = document.querySelector('.navbar');
if (navbar) {
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 50) {
            navbar.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
        } else {
            navbar.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
            navbar.style.boxShadow = 'none';
        }
    });
}

// Form Submission Handler
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };

        console.log('Form submitted:', formData);

        // Show success message
        alert('Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.');

        // Reset form
        contactForm.reset();
    });
}

// Intersection Observer for Scroll Animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all cards for animations
const animatedElements = document.querySelectorAll('.project-card, .recognition-item, .quote-item, .timeline-item, .audio-item');
animatedElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

    // Quotes carousel (automatic, 3s)
    const quoteItems = document.querySelectorAll('.press-quotes .quote-item');
    if (quoteItems.length) {
        let quoteIndex = 0;
        quoteItems.forEach((q, i) => { if (i !== 0) q.classList.remove('active'); else q.classList.add('active'); });

        setInterval(() => {
            quoteItems[quoteIndex].classList.remove('active');
            quoteIndex = (quoteIndex + 1) % quoteItems.length;
            quoteItems[quoteIndex].classList.add('active');
        }, 3000);
    }

// Add active state to navigation based on scroll position
const sections = document.querySelectorAll('section[id]');
const navLinkItems = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
    let current = '';

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (window.pageYOffset >= sectionTop - 200) {
            current = section.getAttribute('id');
        }
    });

    navLinkItems.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
});

// Media Gallery Filter Functionality
const filterButtons = document.querySelectorAll('.filter-btn');
const mediaItems = document.querySelectorAll('.media-item');

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');

        const filter = button.getAttribute('data-filter');

        mediaItems.forEach(item => {
            if (filter === 'all' || item.getAttribute('data-category') === filter) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    });
});

// Lightbox Functionality
const lightbox = document.getElementById('lightbox');
const lightboxImage = lightbox ? lightbox.querySelector('.lightbox-image') : null;
const lightboxClose = lightbox ? lightbox.querySelector('.lightbox-close') : null;

if (lightbox && lightboxImage && lightboxClose) {
    // Open lightbox when clicking on media image
    mediaItems.forEach((item) => {
        const img = item.querySelector('.media-image');
        if (img) {
            item.addEventListener('click', (e) => {
                // Don't open lightbox if clicking download button
                if (e.target.closest('.media-download')) {
                    return;
                }

                lightboxImage.src = img.src;
                lightboxImage.alt = img.alt;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }
    });

    // Close lightbox
    lightboxClose.addEventListener('click', () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    });

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
}

// Handle external link clicks
document.querySelectorAll('a[href^="http"]').forEach(link => {
    link.setAttribute('target', '_blank');
    link.setAttribute('rel', 'noopener noreferrer');
});

// Form validation
const formInputs = document.querySelectorAll('.form-input, .form-textarea');

formInputs.forEach(input => {
    input.addEventListener('blur', () => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            input.style.borderColor = '#dc2626';
        } else {
            input.style.borderColor = '';
        }
    });

    input.addEventListener('focus', () => {
        input.style.borderColor = 'var(--color-gold)';
    });
});

// Email validation
const emailInput = document.getElementById('email');
if (emailInput) {
    emailInput.addEventListener('blur', () => {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailInput.value && !emailPattern.test(emailInput.value)) {
            emailInput.style.borderColor = '#dc2626';
        } else if (emailInput.value) {
            emailInput.style.borderColor = '';
        }
    });
}

// Add scroll to top button
const scrollTopBtn = document.createElement('button');
scrollTopBtn.innerHTML = '↑';
scrollTopBtn.className = 'scroll-top-btn';
scrollTopBtn.style.cssText = `
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 0;
    background-color: var(--color-gold);
    color: var(--color-white);
    border: 1px solid var(--color-gold);
    font-size: 24px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
    font-family: var(--font-body);
`;

document.body.appendChild(scrollTopBtn);

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        scrollTopBtn.style.opacity = '1';
        scrollTopBtn.style.visibility = 'visible';
    } else {
        scrollTopBtn.style.opacity = '0';
        scrollTopBtn.style.visibility = 'hidden';
    }
});

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

scrollTopBtn.addEventListener('mouseenter', () => {
    scrollTopBtn.style.backgroundColor = 'var(--color-gold-dark)';
    scrollTopBtn.style.transform = 'translateY(-2px)';
});

scrollTopBtn.addEventListener('mouseleave', () => {
    scrollTopBtn.style.backgroundColor = 'var(--color-gold)';
    scrollTopBtn.style.transform = 'translateY(0)';
});

// Lazy loading for images
const images = document.querySelectorAll('img');

const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            }
            observer.unobserve(img);
        }
    });
});

images.forEach(img => {
    imageObserver.observe(img);
});

// Console message
console.log('%c🎤 Mawndoé Célestin - Pressbook Professionnel', 'font-size: 18px; font-weight: bold; color: #c9a961;');
console.log('%cArtiste · Créateur · Ambassadeur culturel', 'font-size: 12px; color: #666;');

// Performance monitoring
window.addEventListener('load', () => {
    const loadTime = window.performance.timing.domContentLoadedEventEnd - window.performance.timing.navigationStart;
    console.log(`Page loaded in ${loadTime}ms`);
});

// Prevent horizontal overflow is handled in CSS

// ------- Shopping cart (localStorage) -------
const CART_KEY = 'mawndoe_cart';
const cartToggle = document.getElementById('cartToggle');
const cartDrawer = document.getElementById('cartDrawer');
const cartClose = document.getElementById('cartClose');
const cartBody = document.getElementById('cartBody');
const cartCountEl = document.getElementById('cartCount');
const cartTotalEl = document.getElementById('cartTotal');
const checkoutBtn = document.getElementById('checkoutBtn');

function loadCart() {
    try {
        const raw = localStorage.getItem(CART_KEY);
        return raw ? JSON.parse(raw) : [];
    } catch (e) {
        return [];
    }
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function getCartTotal(cart) {
    return cart.reduce((sum, item) => sum + item.price * item.qty, 0);
}

function updateCartCount() {
    const cart = loadCart();
    const qty = cart.reduce((s, i) => s + i.qty, 0);
    if (cartCountEl) cartCountEl.textContent = qty;
}

function renderCart() {
    const cart = loadCart();
    if (!cartBody) return;
    cartBody.innerHTML = '';
    if (cart.length === 0) {
        cartBody.innerHTML = '<p class="empty">Votre panier est vide.</p>';
        if (cartTotalEl) cartTotalEl.textContent = '0€';
        return;
    }

    cart.forEach(item => {
        const el = document.createElement('div');
        el.className = 'cart-item';
        el.innerHTML = `
            <img src="${item.image || 'img/galerie/galerie-00.gif'}" alt="${item.title}">
            <div class="cart-item-info">
                <div class="cart-item-title">${item.title}</div>
                <div class="cart-item-meta">SKU: ${item.sku} · ${item.price}€</div>
                <div class="cart-qty">
                    <button class="qty-decr" data-sku="${item.sku}">-</button>
                    <span class="qty" data-sku="${item.sku}">${item.qty}</span>
                    <button class="qty-incr" data-sku="${item.sku}">+</button>
                    <button class="remove-item" data-sku="${item.sku}" style="margin-left:8px">Supprimer</button>
                </div>
            </div>
        `;
        cartBody.appendChild(el);
    });

    if (cartTotalEl) cartTotalEl.textContent = getCartTotal(cart) + '€';

    // attach listeners
    cartBody.querySelectorAll('.qty-incr').forEach(btn => btn.addEventListener('click', (e) => {
        const sku = e.currentTarget.dataset.sku;
        changeQty(sku, 1);
    }));
    cartBody.querySelectorAll('.qty-decr').forEach(btn => btn.addEventListener('click', (e) => {
        const sku = e.currentTarget.dataset.sku;
        changeQty(sku, -1);
    }));
    cartBody.querySelectorAll('.remove-item').forEach(btn => btn.addEventListener('click', (e) => {
        const sku = e.currentTarget.dataset.sku;
        removeItem(sku);
    }));
}

function changeQty(sku, delta) {
    const cart = loadCart();
    const idx = cart.findIndex(i => i.sku === sku);
    if (idx === -1) return;
    cart[idx].qty = Math.max(0, cart[idx].qty + delta);
    if (cart[idx].qty === 0) cart.splice(idx, 1);
    saveCart(cart);
    renderCart();
    updateCartCount();
}

function removeItem(sku) {
    let cart = loadCart();
    cart = cart.filter(i => i.sku !== sku);
    saveCart(cart);
    renderCart();
    updateCartCount();
}

function addToCart(sku, title, price, image) {
    const cart = loadCart();
    const existing = cart.find(i => i.sku === sku);
    if (existing) existing.qty += 1; else cart.push({ sku, title, price: Number(price), qty: 1, image });
    saveCart(cart);
    updateCartCount();
}

// hook add-to-cart buttons
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', (e) => {
        const sku = btn.dataset.sku;
        const title = btn.dataset.title;
        const price = btn.dataset.price;
        // find image from parent product
        const product = btn.closest('.shop-item');
        const img = product ? product.querySelector('img') : null;
        const imageSrc = img ? img.src : '';
        addToCart(sku, title, price, imageSrc);
        // open drawer briefly
        openCart();
    });
});

function openCart() {
    if (cartDrawer) cartDrawer.classList.add('open');
    if (cartDrawer) cartDrawer.setAttribute('aria-hidden', 'false');
    renderCart();
}

function closeCart() {
    if (cartDrawer) cartDrawer.classList.remove('open');
    if (cartDrawer) cartDrawer.setAttribute('aria-hidden', 'true');
}

if (cartToggle) cartToggle.addEventListener('click', () => { openCart(); });
if (cartClose) cartClose.addEventListener('click', () => { closeCart(); });
if (checkoutBtn) checkoutBtn.addEventListener('click', () => {
    alert('Fonction de paiement non configurée. Ceci est une démo du panier.');
});

// initialize
updateCartCount();
renderCart();
