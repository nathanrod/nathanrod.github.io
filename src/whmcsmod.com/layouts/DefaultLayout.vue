<script setup>
import AppHeader from '@/components/AppHeader.vue'
import AppFooter from '@/components/AppFooter.vue'
import SvgIcons from '@/components/SvgIcons.vue'
</script>

<template>
  <SvgIcons />
  <AppHeader />

  <slot />

  <AppFooter />

  <!-- Send Message Popup -->
  <div class="window-popup message-popup" style="display: none">
    <a href="#" class="popup-close js-popup-close cd-nav-trigger">
      <svg class="utouch-icon utouch-icon-cancel-1"><use xlink:href="#utouch-icon-cancel-1"></use></svg>
    </a>
    <div class="send-message-popup">
      <h5>Send a Message</h5>
      <p>Sed diam nonummy nibh euismod tincidunt ut laoreet dolore magnais.</p>
      <form class="contact-form" method="post" action="https://theme.crumina.net/html-utouch/send_mail.php">
        <div class="with-icon">
          <input name="name" placeholder="Your Name" type="text" required="required">
          <svg class="utouch-icon utouch-icon-user"><use xlink:href="#utouch-icon-user"></use></svg>
        </div>
        <div class="with-icon">
          <input name="email" placeholder="Email Adress" type="text" required="required">
          <svg class="utouch-icon utouch-icon-message-closed-envelope-1"><use xlink:href="#utouch-icon-message-closed-envelope-1"></use></svg>
        </div>
        <div class="with-icon">
          <input class="with-icon" name="phone" placeholder="Phone Number" type="tel" required="required">
          <svg class="utouch-icon utouch-icon-telephone-keypad-with-ten-keys"><use xlink:href="#utouch-icon-telephone-keypad-with-ten-keys"></use></svg>
        </div>
        <div class="with-icon">
          <input class="with-icon" name="subject" placeholder="Subject" type="text" required="required">
          <svg class="utouch-icon utouch-icon-icon-1"><use xlink:href="#utouch-icon-icon-1"></use></svg>
        </div>
        <div class="with-icon">
          <textarea name="message" required="" placeholder="Your Message" style="height: 180px;"></textarea>
          <svg class="utouch-icon utouch-icon-edit"><use xlink:href="#utouch-icon-edit"></use></svg>
        </div>
        <button class="btn btn--green btn--with-shadow full-width">Send a Message</button>
      </form>
    </div>
  </div>

  <!-- Search Popup -->
  <div class="search-popup" style="display: none">
    <a href="#" class="popup-close js-popup-close cd-nav-trigger">
      <svg class="utouch-icon utouch-icon-cancel-1"><use xlink:href="#utouch-icon-cancel-1"></use></svg>
    </a>
    <div class="search-full-screen">
      <div class="search-standard">
        <form id="search-header-1" name="form-search-header" method="post">
          <input class="search-input" name="utouch_posts[query]" placeholder="What are you looking for?" autocomplete="off" type="search" autofocus>
          <button type="submit" class="form-icon">
            <svg class="utouch-icon utouch-icon-search"><use xlink:href="#utouch-icon-search"></use></svg>
          </button>
          <span class="close js-popup-clear-input form-icon">
            <svg class="utouch-icon utouch-icon-cancel-1"><use xlink:href="#utouch-icon-cancel-1"></use></svg>
          </span>
        </form>
      </div>
    </div>
  </div>

  <div class="cd-overlay-nav"><span></span></div>
  <div class="cd-overlay-content"><span></span></div>
</template>
