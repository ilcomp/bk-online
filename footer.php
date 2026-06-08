<?php
/**
 * Шаблон подвала темы bk-online
 */
?>
           				</div> <!-- Закрытие main__content -->
						<?php get_template_part( 'template-parts/content-right'); ?>
					</div> <!-- Закрытие main__row -->
				</main> <!-- Закрытие тега main, открытого в header.php -->
			</div> <!-- Закрытие big-container__right-column -->
		</div> <!-- Закрытие big-container__row -->
	</div> <!-- Закрытие big-container -->

	<footer class="footer">
		<div class="big-container">
			<div class="footer__up">
				<div class="footer__line">
					<p class="footer__head tab-item-toggle">Доступ к БК</p>
					<ul class="footer__text-list">
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/prilozheniya-dlya-android/' ) ); ?>">Андроид</a>
						</li>
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/prilozheniya-dlya-iphone/' ) ); ?>">iOS</a>
						</li>
					</ul>
					<p class="footer__head tab-item-toggle">Рейтинги БК</p>
					<ul class="footer__text-list">
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/tsupis/' ) ); ?>">Рейтинг ЦУПИС БК</a>
						</li>
					</ul>
				</div>
				<div class="footer__line">
					<p class="footer__head tab-item-toggle">Основная информация</p>
					<ul class="footer__text-list">
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/regiztracia/' ) ); ?>">Регистрация в БК</a>
						</li>
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/identifikacia/' ) ); ?>">Идентификация</a>
						</li>
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/vhod/' ) ); ?>">Вход в ЛК</a>
						</li>
						<li class="footer__text-item">
							<a class="footer__text-link" href="<?php echo esc_url( home_url( '/otzyvy/' ) ); ?>">Отзывы</a>
						</li>
					</ul>
				</div>
			</div>
			
			<div class="footer__down">
				<div class="footer__old icon-rhombus">
					<span>+18</span>
				</div>
				<p class="footer__copyright">Наш сайт не занимается организацией азартных игр и приемом спортивных ставок.</p>
				<ul class="footer__copyright-list">
					<li class="footer__copyright-item">
						<a class="footer__copyright-link" href="<?php echo esc_url( home_url( '/politika-konfidentsialnosti/' ) ); ?>">Политика конфиденциальности</a>
					</li>
					<li class="footer__copyright-item">
						<a class="footer__copyright-link" href="<?php echo esc_url( home_url( '/pravila-polzovaniya-resursom/' ) ); ?>">Правила использования</a>
					</li>
				</ul>
				
				<!-- Динамический путь к логотипу в папке темы -->
				<a class="footer__logotype" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<noscript>
						<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/logo-footer.svg" alt="footer-logo">
					</noscript>
					<img class="lazyload" src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20210%20140%22%3E%3C/svg%3E" data-src="<?php echo esc_url( get_template_directory_uri() ); ?>/logo-footer.svg" alt="footer-logo">
				</a>
			</div>
			
			<div class="footer__last">
				<!-- Автоматический вывод текущего года -->
				<p>Все права защищены Букмекеры Онлайн © 2008 — <?php echo date( 'Y' ); ?></p>
			</div>
		</div>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
