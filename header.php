<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poiret+One&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <!-- Lightbox2 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox-plus-jquery.min.js"></script>


  <?php
  wp_head()
    ?>
</head>

<body class="bg-background text-foreground">

  <header class="header">

    <?php
    // Определяем текущий язык
    $current_lang = pll_current_language(); // 'ru' или 'es'
    
    // Массив с текстами меню для разных языков
    $menu_labels = [
      'ru' => [
        'home' => ['url' => '/', 'label' => 'Главная'],
        'portfolio' => ['url' => '/#portfolio', 'label' => 'Портфолио'],
        'about' => ['url' => 'https://tamkovaelizaveta.com/about/', 'label' => 'Обо мне'],
        'services' => ['url' => '/#services', 'label' => 'Услуги'],
        'contact' => ['url' => '/#contact', 'label' => 'Контакты'],
      ],
      'es' => [
        'home' => ['url' => '/es/inicio/', 'label' => 'Inicio'],
        'portfolio' => ['url' => '/es/inicio/#portfolio', 'label' => 'Portafolio'],
        'about' => ['url' => 'https://tamkovaelizaveta.com/es/sobre-mi/', 'label' => 'Sobre mí'],
        'services' => ['url' => '/es/inicio/#services', 'label' => 'Servicios'],
        'contact' => ['url' => '/es/inicio/#contact', 'label' => 'Contacto'],
      ]
    ];


    // Берем нужный язык, если его нет — используем русский по умолчанию
    $menu = $menu_labels[$current_lang] ?? $menu_labels['ru'];
    ?>

    <div class="container">
      <div class="header-inner">
        <a href="<?php echo $menu['home']['url']; ?>" class="logo">
          <span class="logo-span-1">Elizaveta Tamkova</span>
          <span class="logo-span-2">photographer</span>
        </a>



        <nav class="nav-desktop">
          <a href="<?php echo $menu['home']['url']; ?>" class="nav-link"><?php echo $menu['home']['label']; ?></a>
          <a href="<?php echo $menu['portfolio']['url']; ?>"
            class="nav-link"><?php echo $menu['portfolio']['label']; ?></a>
          <a href="<?php echo $menu['about']['url']; ?>" class="nav-link"><?php echo $menu['about']['label']; ?></a>
          <a href="<?php echo $menu['services']['url']; ?>"
            class="nav-link"><?php echo $menu['services']['label']; ?></a>
          <a href="<?php echo $menu['contact']['url']; ?>" class="nav-link"><?php echo $menu['contact']['label']; ?></a>
        </nav>


        <!-- Mobile Menu Button -->
        <button class="menu-toggle" id="menuToggle">
          <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg id="closeIcon" xmlns="http://www.w3.org/2000/svg" class="icon hidden" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <?php
        // Получаем ссылки на текущую страницу для каждого языка
        $languages = pll_get_post_translations(get_the_ID()); // массив: ['ru' => ID, 'es' => ID]
        
        $ru_url = $languages['ru'] ? get_permalink($languages['ru']) : '#';
        $es_url = $languages['es'] ? get_permalink($languages['es']) : '#';

        // Определяем текущий язык
        $current_lang = pll_current_language(); // 'ru' или 'es'
        ?>
        <div class="language-switcher relative desktop">
          <button id="langToggle"
            class="langToggle flex items-center gap-2 px-3 py-1 border rounded-full bg-white shadow hover:bg-gray-100 transition">
            <span id="currentLang"><?php echo strtoupper($current_lang); ?></span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div id="langMenu"
            class="langMenu absolute right-0 mt-2 w-20 bg-white border rounded-md shadow-lg hidden flex-col text-center z-50">
            <a href="<?php echo esc_url($ru_url); ?>" class="lang-option px-2 py-1 hover:bg-gray-200"
              data-lang="RU">RU</a>
            <a href="<?php echo esc_url($es_url); ?>" class="lang-option px-2 py-1 hover:bg-gray-200"
              data-lang="ES">ES</a>
          </div>
        </div>

      </div>

      <!-- Mobile Navigation -->
      <div class="nav-mobile hidden" id="mobileMenu">
        <a href="<?php echo $menu['home']['url']; ?>" class="nav-link"><?php echo $menu['home']['label']; ?></a>
        <a href="<?php echo $menu['portfolio']['url']; ?>"
          class="nav-link"><?php echo $menu['portfolio']['label']; ?></a>
        <a href="<?php echo $menu['about']['url']; ?>" class="nav-link"><?php echo $menu['about']['label']; ?></a>
        <a href="<?php echo $menu['services']['url']; ?>" class="nav-link"><?php echo $menu['services']['label']; ?></a>
        <a href="<?php echo $menu['contact']['url']; ?>" class="nav-link"><?php echo $menu['contact']['label']; ?></a>
        <div class="language-switcher relative mobile">
          <button id="langToggle"
            class="langToggle flex items-center gap-2 px-3 py-1 border rounded-full bg-white shadow hover:bg-gray-100 transition">
            <span id="currentLang"><?php echo strtoupper($current_lang); ?></span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div id="langMenu"
            class="langMenu langMenu absolute mt-2 w-20 bg-white border rounded-md shadow-lg hidden flex-col text-center z-50">
            <a href="<?php echo esc_url($ru_url); ?>" class="lang-option px-2 py-1 hover:bg-gray-200"
              data-lang="RU">RU</a>
            <a href="<?php echo esc_url($es_url); ?>" class="lang-option px-2 py-1 hover:bg-gray-200"
              data-lang="ES">ES</a>
          </div>
        </div>
      </div>



    </div>
  </header>

  <script>
    const menuToggle = document.getElementById("menuToggle");
    const menuIcon = document.getElementById("menuIcon");
    const closeIcon = document.getElementById("closeIcon");
    const mobileMenu = document.getElementById("mobileMenu");
    const navLinks = document.querySelectorAll(".nav-link");

    // toggle mobile menu
    menuToggle.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
      menuIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
    });

    // smooth scroll
    navLinks.forEach((btn) => {
      btn.addEventListener("click", (e) => {
        const href = btn.dataset.href;
        const element = document.querySelector(href);
        if (element) {
          element.scrollIntoView({ behavior: "smooth" });
        }
        mobileMenu.classList.add("hidden");
        menuIcon.classList.remove("hidden");
        closeIcon.classList.add("hidden");
      });
    });
  </script>

  <script>
    document.querySelectorAll('.language-switcher').forEach(switcher => {
      const toggle = switcher.querySelector('.langToggle');
      const menu = switcher.querySelector('.langMenu');
      const currentLang = switcher.querySelector('.currentLang');

      // Показ / скрытие меню
      toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        menu.classList.toggle('hidden');
      });

      // Наведение на язык
      switcher.querySelectorAll('.lang-option').forEach(btn => {
        btn.addEventListener('mouseenter', () => {
          currentLang.textContent = btn.dataset.lang;
        });
        btn.addEventListener('mouseleave', () => {
          currentLang.textContent = "<?php echo strtoupper($current_lang); ?>";
        });
      });

      // Клик вне меню — закрывает только это меню
      document.addEventListener('click', (e) => {
        if (!switcher.contains(e.target)) {
          menu.classList.add('hidden');
        }
      });
    });
  </script>
