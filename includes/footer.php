<?php
// includes/footer.php
?>
    </main>
    
    <!-- تذييل الصفحة -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <!-- معلومات عنا -->
                <div class="footer-section">
                    <h3>عن سفري</h3>
                    <p style="color: #adb5bd; line-height: 1.8;">
                        نظام متكامل لحجز تذاكر السفر عبر الطيران والنقل البري. 
                        نسعى لتقديم أفضل الخدمات بأعلى معايير الجودة والأمان.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-icon" title="فيسبوك">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" title="تويتر">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" title="إنستجرام">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" title="لينكد إن">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- روابط سريعة -->
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <ul class="footer-links">
                        <li>
                            <a href="<?php echo SITE_URL; ?>index.php">
                                <i class="fas fa-home"></i>
                                الصفحة الرئيسية
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>search.php">
                                <i class="fas fa-search"></i>
                                البحث عن رحلات
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>#">
                                <i class="fas fa-plane"></i>
                                الرحلات الجوية
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>#">
                                <i class="fas fa-bus"></i>
                                الرحلات البرية
                            </a>
                        </li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['user_type'] === 'admin'): ?>
                                <li>
                                    <a href="<?php echo SITE_URL; ?>admin/dashboard.php">
                                        <i class="fas fa-tachometer-alt"></i>
                                        لوحة التحكم
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a href="<?php echo SITE_URL; ?>user/bookings.php">
                                        <i class="fas fa-calendar-check"></i>
                                        حجوزاتي
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li>
                                <a href="<?php echo SITE_URL; ?>register.php">
                                    <i class="fas fa-user-plus"></i>
                                    إنشاء حساب
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- معلومات الاتصال -->
                <div class="footer-section">
                    <h3>اتصل بنا</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>الرياض، المملكة العربية السعودية</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+966 11 234 5678</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@travel-system.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <span>الأحد - الخميس: 8 صباحاً - 5 مساءً</span>
                        </div>
                    </div>
                </div>
                
                <!-- خدماتنا -->
                <div class="footer-section">
                    <h3>خدماتنا</h3>
                    <ul class="footer-links">
                        <li>
                            <a href="#">
                                <i class="fas fa-check-circle"></i>
                                حجز تذاكر الطيران
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-check-circle"></i>
                                حجز تذاكر الحافلات
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-check-circle"></i>
                                إدارة الحجوزات
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-check-circle"></i>
                                دفع إلكتروني آمن
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-check-circle"></i>
                                دعم فني 24/7
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- حقوق النشر -->
            <div class="copyright">
                <p>
                    © <?php echo date('Y'); ?> نظام حجز تذاكر السفر "سفري". جميع الحقوق محفوظة.
                    <br>
                    تم التطوير بواسطة فريق الطلاب - مقرر تطوير الويب
                </p>
                <p style="margin-top: 10px; font-size: 0.8rem; color: #6c757d;">
                    <i class="fas fa-exclamation-circle"></i>
                    هذا المشروع لأغراض تعليمية فقط
                </p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script>
        // التحقق من كلمة المرور
        function validatePassword(password) {
            const minLength = 6;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumbers = /\d/.test(password);
            
            if (password.length < minLength) {
                return 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
            }
            
            let strength = 0;
            if (hasUpperCase) strength++;
            if (hasLowerCase) strength++;
            if (hasNumbers) strength++;
            
            if (strength < 2) {
                return 'كلمة المرور ضعيفة، أضف أحرفاً كبيرة وصغيرة وأرقاماً';
            }
            
            return '';
        }
        
        // تأكيد قبل الحذف
        function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
            return confirm(message);
        }
        
        // تحديث السعر عند تغيير عدد المسافرين
        function updateTotalPrice(pricePerPerson, elementId) {
            const count = document.getElementById('passenger_count').value;
            const total = count * pricePerPerson;
            document.getElementById(elementId).textContent = total.toFixed(2) + ' ريال';
        }
        
        // التحقق من التواريخ
        function validateDates(startDateId, endDateId) {
            const startDate = new Date(document.getElementById(startDateId).value);
            const endDate = new Date(document.getElementById(endDateId).value);
            
            if (startDate > endDate) {
                alert('تاريخ البداية يجب أن يكون قبل تاريخ النهاية');
                return false;
            }
            
            return true;
        }
        
        // إظهار/إخفاء كلمة المرور
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
        
        // تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            // إضافة تأثيرات للروابط
            const links = document.querySelectorAll('a');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                });
            });
            
            // تحسين تجربة المستخدم على الجوال
            if (window.innerWidth <= 768) {
                // إضافة زر القائمة على الجوال
                const nav = document.querySelector('.main-nav');
                const menuButton = document.createElement('button');
                menuButton.innerHTML = '<i class="fas fa-bars"></i>';
                menuButton.className = 'mobile-menu-btn';
                menuButton.style.cssText = 'background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;';
                
                menuButton.addEventListener('click', function() {
                    nav.classList.toggle('mobile-show');
                });
                
                document.querySelector('.header-content').appendChild(menuButton);
            }
        });
    </script>
    
    <!-- إضافة CSS للجوال -->
    <style>
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .main-nav {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                right: 0;
                background: var(--primary-color);
                width: 100%;
                padding: 15px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                z-index: 1000;
            }
            
            .main-nav.mobile-show {
                display: flex;
            }
            
            .nav-link {
                width: 100%;
                justify-content: center;
                margin: 5px 0;
            }
            
            .user-welcome {
                justify-content: center;
                margin: 10px 0;
            }
        }
    </style>
</body>
</html>