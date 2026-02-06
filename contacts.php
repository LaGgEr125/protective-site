<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Контакты ArmorCase - свяжитесь с нами для заказа защитных чехлов. Телефон, email, адрес и форма обратной связи.">
    <meta name="keywords" content="контакты ArmorCase, заказать защитные чехлы, связаться с производителем чехлов">
    <title>Контакты - Свяжитесь с ArmorCase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <strong>ArmorCase</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">О компании</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.html">Услуги</a></li>
                    <li class="nav-item"><a class="nav-link" href="portfolio.html">Портфолио</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contacts.html">Контакты</a></li>
                    <li class="nav-item"><a class="nav-link" href="order.php">Заказать чехол</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="page-header bg-primary text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="display-4">Контакты</h1>
                    <p class="lead">Свяжитесь с нами любым удобным способом</p>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5">
                    <h2 class="mb-4">Наши контакты</h2>
                    <div class="contact-info mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fa-solid fa-map-pin"></i>
                            </div>
                            <div>
                                <h5>Адрес</h5>
                                <p class="mb-0">г. Москва, ул. Промышленная, д. 42<br>Бизнес-центр "Технопарк", офис 305</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h5>Телефон</h5>
                                <p class="mb-0">+7 (495) 123-45-67<br>+7 (800) 123-45-68 (бесплатно по РФ)</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p class="mb-0">info@armorcase.ru<br>orders@armorcase.ru</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <h5>Время работы</h5>
                                <p class="mb-0">Пн-Пт: 9:00 - 18:00<br>Сб-Вс: выходные</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
    <h2 class="mb-4">Обратная связь</h2>
    
    <?php
    // Подключаемся к БД
    $conn = new mysqli('localhost', 'root', '', 'armorcase_db');
    
    // Если форма отправлена
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Берем данные из формы
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
        $agree = isset($_POST['agree']) ? 1 : 0;
        
        // Отправляем в БД
        $sql = "INSERT INTO feedback (name, phone, email, subject, message, agree) 
                VALUES ('$name', '$phone', '$email', '$subject', '$message', '$agree')";
        
        if ($conn->query($sql)) {
            echo '<div class="alert alert-success">Сообщение отправлено!</div>';
        } else {
            echo '<div class="alert alert-danger">Ошибка отправки</div>';
        }
    }
    ?>
    
    <form method="POST" action="">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Имя *</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Телефон *</label>
                <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="subject" class="form-label">Тема сообщения</label>
            <select class="form-select" id="subject" name="subject">
                <option value="order">Заказ продукции</option>
                <option value="wholesale">Оптовый заказ</option>
                <option value="cooperation">Сотрудничество</option>
                <option value="question">Вопрос по продукции</option>
                <option value="other">Другое</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Сообщение *</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
            <label class="form-check-label" for="agree">
                Я согласен на обработку персональных данных
            </label>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Отправить сообщение</button>
    </form>
</div>
            </div>
        </div>
    </section>
       <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">ArmorCase</h5>
                    <p>Производитель защитных противоударных чехлов премиум-класса для мобильных устройств.</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6 class="fw-bold">Навигация</h6>
                    <div class="footer-links d-flex flex-column">
                        <a href="index.html" class="mb-2">Главная</a>
                        <a href="about.html" class="mb-2">О компании</a>
                        <a href="services.html" class="mb-2">Услуги</a>
                        <a href="portfolio.html" class="mb-2">Портфолио</a>
                        <a href="contacts.html" class="mb-2">Контакты</a>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <h6 class="fw-bold">Продукция</h6>
                    <div class="footer-links d-flex flex-column">
                        <a href="#" class="mb-2">Для iPhone</a>
                        <a href="#" class="mb-2">Для Samsung</a>
                        <a href="#" class="mb-2">Для iPad</a>
                        <a href="#" class="mb-2">Для планшетов</a>
                        <a href="#" class="mb-2">Аксессуары</a>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <h6 class="fw-bold">Контакты</h6>
                    <div class="footer-links">
                        <p class="mb-2"><i class="fa-solid fa-phone"></i> +7 (495) 123-45-67</p>
                        <p class="mb-2"><i class="fa-regular fa-envelope"></i> info@armorcase.ru</p>
                        <p class="mb-2"><i class="fa-solid fa-map-pin"></i> Москва, ул. Промышленная, 42</p>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 ArmorCase. Все права защищены.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="text-white me-3">Политика конфиденциальности</a>
                    <a href="#" class="text-white">Условия использования</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>