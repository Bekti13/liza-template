<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <!-- Brand & Description -->
      <div class="footer-brand">
        <div class="brand-title">
          <!-- Camera icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 7h4l2-3h6l2 3h4a2 2 0 012 2v10a2 2 0 01-2 2H3a2 2 0 01-2-2V9a2 2 0 012-2z" />
            <circle cx="12" cy="13" r="4" stroke="currentColor" stroke-width="2" />
          </svg>
          <h3>Elizaveta Tamkova</h3>
        </div>
        <p class="footer-text">
          <?php the_field('footer-text') ?>
        </p>
        <div class="social-links">
          <a href="https://www.instagram.com/eli.tamkova.photo/" target="_blank" rel="noopener">
            <!-- Instagram icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <circle cx="12" cy="12" r="4" />
              <circle cx="18" cy="6" r="1" />
            </svg>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="footer-heading"><?php the_field('footer-menu-title') ?></h4>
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
            'policy' => ['url' => 'https://tamkovaelizaveta.com/politika/', 'label' => 'Политика конфиденциальности'],
          ],
          'es' => [
            'home' => ['url' => '/es/inicio/', 'label' => 'Inicio'],
            'portfolio' => ['url' => '/es/inicio/#portfolio', 'label' => 'Portafolio'],
            'about' => ['url' => 'https://tamkovaelizaveta.com/es/sobre-mi/', 'label' => 'Sobre mí'],
            'services' => ['url' => '/es/inicio/#services', 'label' => 'Servicios'],
            'contact' => ['url' => '/es/inicio/#contact', 'label' => 'Contacto'],
            'policy' => ['url' => 'https://tamkovaelizaveta.com/policy/', 'label' => 'Política de privacidad'],
          ]
        ];

        // Берем нужный язык, если его нет — используем русский по умолчанию
        $menu = $menu_labels[$current_lang] ?? $menu_labels['ru'];
        ?>
        <ul class="footer-list">
          <li><a href="<?php echo $menu['home']['url']; ?>" ><?php echo $menu['home']['label']; ?></a>
          </li>
          <li> <a href="<?php echo $menu['portfolio']['url']; ?>"
              ><?php echo $menu['portfolio']['label']; ?></a></li>
          <li><a href="<?php echo $menu['about']['url']; ?>" ><?php echo $menu['about']['label']; ?></a>
          </li>
          <li> <a href="<?php echo $menu['services']['url']; ?>"
              ><?php echo $menu['services']['label']; ?></a></li>
          <li><a href="<?php echo $menu['contact']['url']; ?>"
              ><?php echo $menu['contact']['label']; ?></a></li>

        </ul>
      </div>

      <!-- Services -->
      <div>
        <h4 class="footer-heading"><?php the_field('footer-services-title') ?></h4>

        <?php if (have_rows('footer-services-wrapper')): ?>
          <ul class="footer-list">
            <?php while (have_rows('footer-services-wrapper')):
              the_row(); ?>
              <li class="footer-text">
                <?php the_sub_field('footer-services-text') ?>

              </li>
            <?php endwhile; ?>

          </ul>
        <?php endif; ?>
      </div>

      <!-- Contact Info -->
      <div>
        <h4 class="footer-heading"><?php the_field('footer-contact-title') ?></h4>
        <div class="footer-contact">
          <div class="contact-item">
            <!-- Phone icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 5a2 2 0 012-2h3.6a1 1 0 01.95.68l1.12 3.36a1 1 0 01-.27 1.06l-2.1 2.1a16 16 0 006.36 6.36l2.1-2.1a1 1 0 011.06-.27l3.36 1.12a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.163 21 3 14.837 3 7V5z" />
            </svg>
            <span class="footer-text"><?php the_field('footer-contact-phone') ?></span>
          </div>
          <div class="contact-item">
            <!-- Mail icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-sm" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span class="footer-text"><?php the_field('footer-contact-mail') ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="container">
    <div class="footer-bottom">
      <p class="footer-copy">
        © <span id="year"></span> Elizaveta Tamkova Photography.
      </p>
      <div>
        <a href="<?php echo $menu['policy']['url']; ?>" class="footer-link"><?php echo $menu['policy']['label']; ?></a>
      </div>
    </div>
  </div>
</footer>


<script>
  // Плавный скролл для меню
  document.querySelectorAll(".footer-link[data-href]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const href = btn.dataset.href;
      const element = document.querySelector(href);
      if (element) {
        element.scrollIntoView({ behavior: "smooth" });
      }
    });
  });

  // Текущий год
  document.getElementById("year").textContent = new Date().getFullYear();
</script>

</div>
<?php
wp_footer()
  ?>
</body>

</html>
