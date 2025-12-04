// resources/js/bootstrap.js
window._ = require('lodash');

try {
  // For Bootstrap 5 use @popperjs/core, for Bootstrap 4 popper.js also works.
  // We try to load @popperjs/core first (works for Bootstrap 5),
  // and fall back to popper.js if necessary.
  try {
    window.Popper = require('@popperjs/core').default;
  } catch (e) {
    window.Popper = require('popper.js').default;
  }

  // If you have jquery (Bootstrap 4), expose it — safe even if not used by v5
  window.$ = window.jQuery = require('jquery');

  // Load bootstrap
  require('bootstrap');
} catch (e) {
  console.error('Bootstrap load error', e);
}