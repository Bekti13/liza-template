<?php
/*
Template Name: about
*/
?>

<?php
get_header();
?>


<section id="about" class="about">
    <div class="container">
        <div class="about-grid">
            <!-- Текст -->
            <div class="about-text">
                <h2 class="section-title"><?php the_field('about-title') ?></h2>
                <div class="about-description">
                    <?php the_field('about-text') ?>
                </div>

                <!-- Статистика -->
                <div class="stats">
                    <div class="stat-item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path
                                d="M23 19V8a2 2 0 0 0-2-2h-3l-2-3h-6L8 6H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2z" />
                            <circle cx="12" cy="13" r="4" />
                        </svg>
                        <div class="stat-value"><?php the_field('about-stat-number-1') ?></div>
                        <div class="stat-label"><?php the_field('about-stat-title-1') ?></div>
                    </div>

                    <div class="stat-item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path
                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z" />
                        </svg>
                        <div class="stat-value"><?php the_field('about-stat-number-2') ?></div>
                        <div class="stat-label"><?php the_field('about-stat-title-2') ?></div>
                    </div>

                    <div class="stat-item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <div class="stat-value"><?php the_field('about-stat-number-3') ?></div>
                        <div class="stat-label"><?php the_field('about-stat-title-3') ?></div>
                    </div>
                </div>
            </div>

            <!-- Фото -->
            <div class="about-photo">
                <div class="photo-wrapper">
                    <img src="<?php the_field('about-img') ?>" alt="Elizaveta Tamkova - Professional Photographer" />
                    <div class="photo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon white" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path
                                d="M23 19V8a2 2 0 0 0-2-2h-3l-2-3h-6L8 6H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2z" />
                            <circle cx="12" cy="13" r="4" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Цитата -->
        <div class="about-quote">
            <blockquote>
                <?php the_field('about-quote') ?>
            </blockquote>
            <cite><?php the_field('about-quote-name') ?></cite>
        </div>
    </div>
</section>

<?php
get_footer()
?>
