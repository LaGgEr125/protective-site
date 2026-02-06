document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;
            
            if (name && phone && email && message) {
                alert('Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.');
                contactForm.reset();
            } else {
                alert('Пожалуйста, заполните все обязательные поля.');
            }
        });
    }
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.feature-card, .card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const customOrderForm = document.getElementById('customOrderForm');
    const orderSuccessModal = new bootstrap.Modal(document.getElementById('orderSuccessModal'));
    
    if (customOrderForm) {
        // Обработка отправки формы
        customOrderForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Проверяем валидность формы
            if (!customOrderForm.checkValidity()) {
                customOrderForm.classList.add('was-validated');
                showAlert('Пожалуйста, заполните все обязательные поля правильно', 'danger');
                return;
            }
            
            // Проверка согласия с условиями
            if (!document.getElementById('agreeTerms').checked) {
                showAlert('Вы должны согласиться с условиями обработки данных', 'danger');
                return;
            }
            
            // Собираем данные из формы
            const formData = {
                material: document.getElementById('material').value,
                size: document.getElementById('size').value,
                deviceName: document.getElementById('deviceName').value,
                color: document.getElementById('color').value,
                additionalFeatures: Array.from(document.getElementById('additionalFeatures').selectedOptions)
                    .map(option => option.value),
                quantity: document.getElementById('quantity').value,
                additionalInfo: document.getElementById('additionalInfo').value,
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                deliveryAddress: document.getElementById('deliveryAddress').value,
                deliveryType: document.getElementById('deliveryType').value,
                urgent: document.getElementById('urgent').checked ? 'yes' : 'no'
            };
            
            // Показываем индикатор загрузки
            const submitBtn = customOrderForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Отправка...';
            submitBtn.disabled = true;
            
            try {
                // Отправка данных на сервер
                const response = await fetch('api/submit-order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Показываем номер заказа
                    document.getElementById('orderNumber').textContent = result.order_number;
                    orderSuccessModal.show();
                    
                    // Сбрасываем форму
                    customOrderForm.reset();
                    customOrderForm.classList.remove('was-validated');
                    
                    // Отправка данных в Google Analytics (опционально)
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'order_completed', {
                            'event_category': 'order',
                            'event_label': result.order_number,
                            'value': 1
                        });
                    }
                } else {
                    showAlert(result.message || 'Произошла ошибка при отправке заказа', 'danger');
                }
                
            } catch (error) {
                console.error('Ошибка отправки формы:', error);
                showAlert('Ошибка соединения с сервером. Попробуйте позже.', 'danger');
            } finally {
                // Восстанавливаем кнопку
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            }
        });
        
        // Валидация формы в реальном времени
        const formInputs = customOrderForm.querySelectorAll('input, select, textarea');
        formInputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                }
            });
        });
        
        // Исправленная маска для телефона
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                
                if (value.length === 0) {
                    this.value = '';
                    return;
                }
                
                // Начинаем с +7
                let formatted = '+7';
                
                // Убираем уже введенную 7 если она есть
                if (value[0] === '7') {
                    value = value.substring(1);
                }
                
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                
                if (value.length > 0) {
                    formatted += ' (' + value.substring(0, 3);
                }
                
                if (value.length >= 4) {
                    formatted += ') ' + value.substring(3, 6);
                }
                
                if (value.length >= 7) {
                    formatted += '-' + value.substring(6, 8);
                }
                
                if (value.length >= 9) {
                    formatted += '-' + value.substring(8, 10);
                }
                
                this.value = formatted;
            });
            
            phoneInput.addEventListener('focus', function() {
                if (!this.value) {
                    this.value = '+7 ';
                }
            });
        }
    }
    
    // Функция валидации поля
    function validateField(field) {
        if (field.hasAttribute('required') && !field.value.trim()) {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
            return false;
        }
        
        // Специальная валидация для email
        if (field.type === 'email' && field.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(field.value)) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
                return false;
            }
        }
        
        // Специальная валидация для телефона
        if (field.id === 'phone' && field.value) {
            const phoneRegex = /^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/;
            if (!phoneRegex.test(field.value)) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
                return false;
            }
        }
        
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        return true;
    }
    
    // Функция показа уведомлений
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.container');
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
});