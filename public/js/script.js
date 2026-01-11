$(function() {

  $('#year').text(new Date().getFullYear());

  $('.nav-toggle').on('click', function() {
    const nav = $('#main-nav');
    const expanded = $(this).attr('aria-expanded') === 'true';
    $(this).attr('aria-expanded', !expanded);
    nav.toggleClass('open');
  });

  $('#main-nav a').on('click', function() {
    if ($('#main-nav').hasClass('open')) {
      $('#main-nav').removeClass('open');
      $('.nav-toggle').attr('aria-expanded', 'false');
    }
  });

  $('a[href^="#"]').on('click', function(e) {
    const target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').animate({
        scrollTop: target.offset().top - 70
      }, 500);
    }
  });

  function openModal(content) {
    if ($('#global-modal').length === 0) {
      const modalHTML = `
        <div id="global-modal" class="gm-overlay">
          <div class="gm-inner">${content}</div>
          <button class="gm-close" aria-label="Tutup">✕</button>
        </div>`;
      $('body').append(modalHTML);
      const css = `
        #global-modal {
          position: fixed; inset: 0;
          background: rgba(0,0,0,0.6);
          display: flex; align-items: center; justify-content: center;
          z-index: 9999;
        }
        #global-modal .gm-inner {
          background: white; padding: 1.5rem;
          border-radius: 12px; max-width: 90%;
          max-height: 80%; overflow: auto;
        }
        #global-modal .gm-close {
          position: absolute; top: 1rem; right: 1rem;
          background: transparent; border: none;
          color: white; font-size: 1.5rem; cursor: pointer;
        }`;
      $('head').append(`<style id="gm-style">${css}</style>`);
    }
  }

  $('body').on('click', '.gm-close', function() {
    $('#global-modal').remove();
  });

  $('body').on('click', '#global-modal', function(e) {
    if (e.target.id === 'global-modal') $('#global-modal').remove();
  });

  $('#contactForm').on('submit', function(e) {
    e.preventDefault();

    const nama = $('#nama').val().trim();
    const email = $('#email').val().trim();
    const pesan = $('#pesan').val().trim();
    const resultMsg = $('#resultMsg');

    if (!nama || !email || !pesan) {
      resultMsg.css('color', 'red').text('Mohon isi semua kolom dengan benar!');
      return;
    }

    const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    if (!emailValid) {
      resultMsg.css('color', 'red').text('Format email tidak valid!');
      return;
    }

    resultMsg.css('color', 'green').text('Terima kasih! Pesan Anda telah dikirim.');
    $(this).trigger('reset');
  });

  const revealOnScroll = function() {
    $('.card, .team-card, section.container, .features, .feature-card').each(function() {
      const top = $(this).offset().top;
      const scroll = $(window).scrollTop();
      const windowHeight = $(window).height();
      if (scroll + windowHeight - 100 > top) {
        $(this).addClass('visible');
      }
    });
  };

  $(window).on('scroll', revealOnScroll);
  revealOnScroll();
  $('.features, .feature-card').addClass('visible');

});
