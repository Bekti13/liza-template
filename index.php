<?php
get_header();
?>

<section class="hero">
  <div class="container">
    <div data-text="<?php the_field('main-img-text') ?>" style="background-image: url('https://tamkovaelizaveta.com/wp-content/uploads/2025/10/main.png');"
      class="hero-left">

    </div>
    <div class="hero-right">
      <h1><?php the_field('main-title') ?></h1>
      <p>
        <?php the_field('main-text') ?>
      </p>
      <div class="buttons">
        <a href="#portfolio" class="btn btn-primary"><?php the_field('main-btn-1') ?></a>
        <a href="#contact" class="btn btn-outline"><?php the_field('main-btn-2') ?></a>
      </div>
    </div>
  </div>
</section>

<section id="portfolio" class="py-20 bg-muted/50">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Заголовок -->
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold mb-6"><?php the_field('portfolio-title') ?></h2>
      <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
        <?php the_field('portfolio-text') ?>
      </p>
    </div>

    <!-- Фильтры -->
    <div id="filters" class="flex flex-wrap justify-center gap-4 mb-12"></div>

    <!-- Сетка -->
    <div id="portfolioGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"></div>
  </div>
</section>

<?php
// Определяем слово "Все" в зависимости от языка
$locale = get_locale();
$all_label = ($locale === 'es_ES') ? 'Todos' : 'Все';
?>
<script>
  const allLabel = "<?php echo esc_js($all_label); ?>";

  // Собираем категории
  const categories = [allLabel
        <?php
        $all_categories = [];
        if (have_rows('portfolio_items')):
          while (have_rows('portfolio_items')):
            the_row();
            $cat = get_sub_field('portfolio_category');
            if ($cat && !in_array($cat, $all_categories)) {
              $all_categories[] = $cat;
            }
          endwhile;
        endif;

        foreach ($all_categories as $cat) {
          echo ', "' . esc_js($cat) . '"';
        }
        ?>
  ];

  // Собираем элементы портфолио
  const portfolioItems = [
    <?php if (have_rows('portfolio_items')): ?>
                                                                            <?php while (have_rows('portfolio_items')):
                                                                              the_row();
                                                                              $category = get_sub_field('portfolio_category');
                                                                              $gallery = get_sub_field('portfolio_gallery');
                                                                              if ($gallery):
                                                                                foreach ($gallery as $image): ?>
                                                                                                                                                                                                                                                                                                    {
              category: "<?php echo esc_js($category); ?>",
              image: "<?php echo esc_url($image['url']); ?>",
            },
          <?php endforeach; ?>
                                                                                                                                                    <?php endif; ?>
                                                                            <?php endwhile; ?>
    <?php endif; ?>
  ];

  let selectedCategory = allLabel;

  const filtersEl = document.getElementById("filters");
  const gridEl = document.getElementById("portfolioGrid");

  // Рендер кнопок фильтров
  function renderFilters() {
    filtersEl.innerHTML = "";
    categories.forEach(cat => {
      const btn = document.createElement("button");
      btn.textContent = cat;
      btn.className = `px-6 py-2 rounded-md border transition ${selectedCategory === cat
        ? "bg-primary text-primary-foreground border-primary"
        : "bg-transparent text-foreground border-border hover:bg-muted"
        }`;
      btn.onclick = () => {
        selectedCategory = cat;
        renderFilters();
        renderGrid();
      };
      filtersEl.appendChild(btn);
    });
  }

  // Рендер сетки портфолио
  function renderGrid() {
    gridEl.innerHTML = "";
    const items = selectedCategory === allLabel
      ? portfolioItems
      : portfolioItems.filter(i => i.category === selectedCategory);

    items.forEach(item => {
      const card = document.createElement("div");
      card.className =
        "group relative overflow-hidden rounded-lg bg-white shadow-lg hover:shadow-xl transition-all duration-300";

      card.innerHTML = `
          <div class="relative aspect-square overflow-hidden">
            <a href = "${item.image}" data-lightbox="${item.category}" data-title="${item.title || ''}" >
                            <img  src="${item.image}" alt="" 
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"/>
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
              <div class="text-white text-center p-6">
                <h3 class="text-xl font-bold mb-2">${item.title || ""}</h3>
                <p class="text-sm mb-2 px-3 py-1 bg-white/20 rounded-full inline-block">
                  ${item.category}
                </p>
                <p class="text-sm">${item.description || ""}</p>
              </div>
            </div>
                </a>
          </div>
      `;
      gridEl.appendChild(card);
    });
  }

  renderFilters();
  renderGrid();
</script>


<section id="services" class="py-20 bg-muted/30">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Заголовок -->
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold mb-6"><?php the_field('services-title') ?></h2>
      <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
        <?php the_field('services-text') ?>
      </p>
    </div>

    <!-- Слайдер -->
    <div class="relative">
      <div class="swiper">

        <?php if (have_rows('services-swiper')): ?>
          <div class="swiper-wrapper">

            <?php while (have_rows('services-swiper')):
              the_row(); ?>

              <div class="swiper-slide px-2">
                <div style="background-image: url('<?php the_sub_field('services-img') ?>');"
                  class="services__img rounded-lg">

                </div>
                <h3 class="text-xl mb-2 font-semibold"><?php the_sub_field('services-title') ?></h3>
                <p class="text-muted-foreground">
                  <?php the_sub_field('services-subtitle') ?>
                </p>

                <?php if (have_rows('services-slide-info-wrapper')): ?>
                  <ul class="space-y-2 mb-6 flex-grow">
                    <?php while (have_rows('services-slide-info-wrapper')):
                      the_row(); ?>
                      <li class="services__info-li flex items-center text-sm text-muted-foreground">
                        <?php the_sub_field('services-slide-info-title') ?>

                      </li>
                    <?php endwhile; ?>

                  </ul>
                <?php endif; ?>

                <?php
                $raw_message = get_sub_field('whatsapp-text'); // получаем обычный текст
                $encoded_message = urlencode($raw_message);   // кодируем его
                $phone_number = '+34632746613'; // без плюса и пробелов
            
                $whatsapp_link = "https://wa.me/{$phone_number}?text={$encoded_message}";
                ?>
                <div class="services__bottom-wrapper">
                  <div class="text-xl font-bold text-primary services__price"><?php the_sub_field('services-price') ?>
                  </div>
                  <button onclick="scrollToContact()"
                    class="px-4 py-2 border rounded-md text-sm hover:bg-primary hover:text-white transition services__btn-book">
                    <?php the_sub_field('services-slide-btn') ?>
                  </button>
                  <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank"
                    class="px-4 py-2 border rounded-md text-sm hover:bg-primary hover:text-white transition services__btn-wa">
                    <?php the_sub_field('services-slide-btn-wa') ?>
                  </a>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Кнопки навигации -->
      <button class="swiper-button-prev !left-0 !text-primary"></button>
      <button class="swiper-button-next !right-0 !text-primary"></button>

      <div class="swiper-pagination"></div>
    </div>

    <!-- Дополнительный блок -->
    <div class="services__under  text-center mt-12">
      <p class="text-lg text-muted-foreground mb-6">
        <?php the_field('under-services-text') ?>
      </p>
      <button onclick="scrollToContact()"
        class="px-8 py-3 bg-primary text-white rounded-md hover:bg-primary/90 transition">
        <?php the_field('under-services-btn-text') ?>
      </button>
    </div>
  </div>
</section>

<script>
  const swiper = new Swiper(".swiper", {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 16,
    autoHeight: true,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },

    pagination: {
      el: ".swiper-pagination",
      clickable: true, // делаем dots кликабельными
      renderBullet: function (index, className) {
        return `<span class="${className}"></span>`; // кастомная верстка
      },
    },

    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });

  function scrollToContact() {
    const el = document.querySelector("#contact");
    if (el) el.scrollIntoView({ behavior: "smooth" });
  }
</script>


<section class="py-20 bg-white faq-section">
  <div class="faq">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold mb-6">
        <?php the_field('faq-title') ?>
      </h2>
    </div>
    <?php if (have_rows('faq-wrapper')): ?>
      <div class="space-y-4 faq__wrapper" id="faqAccordion">

        <div style="background-image: url('<?php the_field('faq-img') ?>');" class="faq__img"></div>

        <div class="faq__info">
          <?php while (have_rows('faq-wrapper')):
            the_row(); ?>

            <div class="border rounded-lg shadow-sm">
              <button
                class="w-full flex justify-between items-center px-6 py-4 text-left font-medium text-gray-900 focus:outline-none"
                data-accordion-trigger>
                <span><?php the_sub_field('faq-question') ?></span>
                <!-- Иконка -->
                <svg class="w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div class="px-6 pb-4 text-gray-600 hidden faq-answer" data-accordion-content>
                <?php the_sub_field('faq-answer') ?>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
  document.querySelectorAll("[data-accordion-trigger]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const content = btn.nextElementSibling;
      const icon = btn.querySelector("svg");

      // Если уже открыт → закрыть
      if (!content.classList.contains("hidden")) {
        content.classList.add("hidden");
        icon.classList.remove("rotate-180");
        return;
      }

      // Закрываем все открытые
      document.querySelectorAll("[data-accordion-content]").forEach((c) => {
        c.classList.add("hidden");
      });
      document.querySelectorAll("[data-accordion-trigger] svg").forEach((i) => {
        i.classList.remove("rotate-180");
      });

      // Открываем текущий
      content.classList.remove("hidden");
      icon.classList.add("rotate-180");
    });
  });
</script>

<section id="contact" class="contact">
  <div class="container">
    <div class="text-center mb-16">
      <h2 class="section-title"><?php the_field('contact-title') ?></h2>
      <p class="section-subtitle">
        <?php the_field('contact-text') ?>
      </p>
    </div>

    <div class="contact-grid">
      <!-- Contact Form -->
      <div class="card">
        <h3 class="card-title"><?php the_field('contact-form-title') ?></h3>
        <?php echo do_shortcode(get_field('form_content')); ?>
      </div>

      <!-- Contact Information -->
      <div class="contact-info">
        <div>
          <h3 class="info-title"><?php the_field('contact-info-title') ?></h3>
          <div class="info-list">
            <div class="info-item">
              <div class="icon-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-map-pin w-6 h-6 text-primary">
                  <path
                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
                  </path>
                  <circle cx="12" cy="10" r="3"></circle>
                </svg>
              </div>
              <div>
                <h4 class="info-heading"><?php the_field('contact-location-title') ?></h4>
                <p class="info-text"><?php the_field('contact-location') ?></p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-phone w-6 h-6 text-primary">
                  <path
                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                  </path>
                </svg>
              </div>
              <div>
                <h4 class="info-heading"><?php the_field('contact-phone-title') ?></h4>
                <p class="info-text"><?php the_field('contact-phone') ?></p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-mail w-6 h-6 text-primary">
                  <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
              </div>
              <div>
                <h4 class="info-heading"><?php the_field('contact-mail-title') ?></h4>
                <p class="info-text"><?php the_field('contact-mail') ?></p>
              </div>
            </div>
          </div>
        </div>

        <div>
          <h3 class="info-title"><?php the_field('contact-social-title') ?></h3>
          <div class="social-links">
            <div class="icon-circle">
              <a class="social-links-insta" href="https://www.instagram.com/eli.tamkova.photo/" target="_blank"
                aria-label="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-instagram w-6 h-6">
                  <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                  <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                  <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                </svg>
              </a>
            </div>

          </div>
          <p class="social-text">
            <?php the_field('contact-social-text') ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
get_footer()
  ?>
