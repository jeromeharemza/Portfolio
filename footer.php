<footer id="site-footer" class="site-footer" role="contentinfo">
  <hr class="footer-separator">
  <div class="footer-bas">
    <span>&copy; <?php echo date('Y'); ?> – Jérôme Haremza – Tous droits réservés </span>
    <span class="divider">&ndash;</span>
    <?php
    wp_nav_menu([
      'theme_location' => 'footer',
      'container'      => false,
      'menu_class'     => 'footer-mentions',
      'depth'          => 1,
    ]);
    ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
