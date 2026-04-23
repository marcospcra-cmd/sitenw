    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">EMERALD SCULPTURES GALLERY</div>
                    <p class="footer-description">
                        Galeria exclusiva de esculturas em esmeralda, dedicada a apresentar obras de arte únicas e de edição limitada. Cada peça é cuidadosamente selecionada por sua raridade, beleza e valor artístico incomparável.
                    </p>
                    <div class="footer-social">
                        <a href="https://instagram.com/<?php echo htmlspecialchars(getSiteConfig('instagram')); ?>" class="social-link" title="Instagram" target="_blank" rel="noopener">📷</a>
                        <a href="https://facebook.com/<?php echo htmlspecialchars(getSiteConfig('facebook')); ?>" class="social-link" title="Facebook" target="_blank" rel="noopener">📘</a>
                        <a href="https://youtube.com/<?php echo htmlspecialchars(getSiteConfig('youtube')); ?>" class="social-link" title="YouTube" target="_blank" rel="noopener">📹</a>
                        <a href="https://wa.me/<?php echo getSiteConfig('site_whatsapp'); ?>" class="social-link" title="WhatsApp" target="_blank" rel="noopener">💬</a>
                    </div>
                </div>
                
                <div>
                    <h4 class="footer-title">Navegação</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo BASE_URL; ?>" class="footer-link">Home</a></li>
                        <li><a href="produtos.php" class="footer-link">Coleção Completa</a></li>
                        <li><a href="produtos.php?destaque=1" class="footer-link">Destaques</a></li>
                        <li><a href="sobre.php" class="footer-link">Sobre Nós</a></li>
                        <li><a href="contato.php" class="footer-link">Contato</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="footer-title">Atendimento</h4>
                    <ul class="footer-links">
                        <li><a href="faq.php" class="footer-link">Perguntas Frequentes</a></li>
                        <li><a href="politica.php?slug=frete" class="footer-link">Política de Frete</a></li>
                        <li><a href="politica.php?slug=trocas" class="footer-link">Trocas e Devoluções</a></li>
                        <li><a href="politica.php?slug=autenticidade" class="footer-link">Certificado de Autenticidade</a></li>
                        <li><a href="rastreamento.php" class="footer-link">Rastrear Pedido</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="footer-title">Contato</h4>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <span class="contact-icon">📧</span>
                            <span><?php echo htmlspecialchars(getSiteConfig('site_email')); ?></span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon">📱</span>
                            <span><?php echo htmlspecialchars(getSiteConfig('site_telefone')); ?></span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon">💬</span>
                            <span>WhatsApp: <?php echo htmlspecialchars(getSiteConfig('site_whatsapp')); ?></span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon">🕐</span>
                            <span>Seg-Sex: 9h às 18h</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="footer-copyright">
                    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(getSiteConfig('site_nome')); ?>. Todos os direitos reservados.
                </p>
                <div style="display: flex; gap: 1.5rem;">
                    <a href="politica.php?slug=privacidade" class="footer-link" style="font-size: 0.875rem;">Privacidade</a>
                    <a href="politica.php?slug=termos" class="footer-link" style="font-size: 0.875rem;">Termos de Uso</a>
                    <a href="politica.php?slug=cookies" class="footer-link" style="font-size: 0.875rem;">Cookies</a>
                </div>
                <div class="footer-payment">
                    <div class="payment-icon">PIX</div>
                    <div class="payment-icon">VISA</div>
                    <div class="payment-icon">MC</div>
                    <div class="payment-icon">ELO</div>
                    <div class="payment-icon">BOLETO</div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- WhatsApp Float -->
    <a href="https://wa.me/<?php echo getSiteConfig('site_whatsapp'); ?>" 
       class="whatsapp-float" 
       target="_blank" 
       rel="noopener"
       style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4); z-index: 1000; transition: transform 0.3s ease;"
       onmouseover="this.style.transform='scale(1.1)'" 
       onmouseout="this.style.transform='scale(1)'">
        💬
    </a>
    
    <!-- Scripts -->
    <script src="<?php echo ASSETS_URL; ?>js/main.js"></script>
    
    <!-- Toast Notification -->
    <div id="toast" style="position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: var(--emerald-primary); color: white; padding: 1rem 2rem; border-radius: var(--border-radius-md); box-shadow: var(--shadow-lg); z-index: 2000; opacity: 0; visibility: hidden; transition: all 0.3s ease;">
        <span id="toastMessage"></span>
    </div>
    
    <script>
    // Toggle Mobile Menu
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }
    
    // Header Scroll Effect
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Toast Notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');
        
        toastMessage.textContent = message;
        
        if (type === 'error') {
            toast.style.background = '#dc3545';
        } else if (type === 'warning') {
            toast.style.background = '#C9A646';
        } else {
            toast.style.background = 'var(--emerald-primary)';
        }
        
        toast.style.opacity = '1';
        toast.style.visibility = 'visible';
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.visibility = 'hidden';
        }, 3000);
    }
    
    // Add to Wishlist
    function addToWishlist(productId) {
        fetch('api/wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Adicionado aos favoritos!');
            } else {
                showToast(data.message || 'Erro ao adicionar aos favoritos', 'error');
            }
        })
        .catch(error => {
            showToast('Erro de conexão', 'error');
        });
    }
    
    // Add to Cart
    function addToCart(productId, quantity = 1) {
        fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Produto adicionado ao carrinho!');
                updateCartCount();
            } else {
                showToast(data.message || 'Erro ao adicionar ao carrinho', 'error');
            }
        })
        .catch(error => {
            showToast('Erro de conexão', 'error');
        });
    }
    
    // Update Cart Count
    function updateCartCount() {
        fetch('api/cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCountEl = document.querySelector('.cart-count');
            if (data.count > 0) {
                if (cartCountEl) {
                    cartCountEl.textContent = data.count;
                } else {
                    const cartIcon = document.querySelector('a[href="carrinho.php"]');
                    if (cartIcon) {
                        const badge = document.createElement('span');
                        badge.className = 'cart-count';
                        badge.textContent = data.count;
                        cartIcon.appendChild(badge);
                    }
                }
            } else if (cartCountEl) {
                cartCountEl.remove();
            }
        });
    }
    
    // Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
    
    // Form Validation
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;
        
        const inputs = form.querySelectorAll('[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = '#dc3545';
                isValid = false;
            } else {
                input.style.borderColor = '';
            }
            
            if (input.type === 'email' && input.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(input.value)) {
                    input.style.borderColor = '#dc3545';
                    isValid = false;
                }
            }
        });
        
        return isValid;
    }
    </script>
</body>
</html>
