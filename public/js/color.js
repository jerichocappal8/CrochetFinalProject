document.addEventListener('DOMContentLoaded', function () {
  const hasColors            = @json($hasColors);
  const swatchesContainer     = document.getElementById('product-swatches');
  const selectedColorInput    = document.getElementById('selectedColor');
  const selectedColorIdInput  = document.getElementById('selectedColorId');
  const selectedColorHexInput = document.getElementById('selectedColorHex');
  const qtyInput              = document.getElementById('qty');
  const selectedQuantityInput = document.getElementById('selectedQuantity');
  const addToCartForm         = document.getElementById('add-to-cart-form');
  const buyNowBtn             = document.getElementById('buy-now');
  const buyNowFlag            = document.getElementById('buyNowFlag');

  const mainImg         = document.getElementById('main-product-img');
  const thumbsContainer = document.getElementById('product-thumbnails');

  // color => [image URLs] from server
  const colorImageMap   = @json($colorImageMap ?? []);

  // base (general) main image + thumb urls
  const baseMainSrc = mainImg ? mainImg.src : null;
  const baseThumbUrls = [];

  // Wire up existing thumbnails (only general ones)
  if (thumbsContainer) {
    const thumbEls = Array.from(thumbsContainer.querySelectorAll('.thumb-img'));
    thumbEls.forEach((img, idx) => {
      const url = img.dataset.src || img.src;
      if (url) baseThumbUrls.push(url);

      img.addEventListener('click', function () {
        if (mainImg) mainImg.src = url;
        thumbEls.forEach(t => t.style.border = '2px solid transparent');
        img.style.border = '2px solid #2563eb';
      });
    });
  }

  function stringToColor(str){
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
      hash = str.charCodeAt(i) + ((hash << 5) - hash);
    }
    let color = '#';
    for (let i = 0; i < 3; i++) {
      const value = (hash >> (i * 8)) & 0xFF;
      color += ('00' + value.toString(16)).slice(-2);
    }
    return color;
  }

  // swatches behaviour
  if (swatchesContainer) {
    const swatches = Array.from(swatchesContainer.querySelectorAll('.swatch'));
    swatches.forEach((label) => {
      const dot    = label.querySelector('.dot');
      const dataHex= (label.dataset.hex || '').trim();
      const name   = (label.dataset.name || '').trim();

      const colorVal = dataHex || (name ? stringToColor(name) : '#ddd');
      if (dot) {
        dot.style.background = colorVal;
        dot.style.border = dataHex ? '1px solid rgba(0,0,0,0.06)' : '1px dashed #cbd5e1';
      }

      label.addEventListener('click', function () {
        swatches.forEach(s => s.classList.remove('selected'));
        label.classList.add('selected');

        const radio = label.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;

        const id  = label.dataset.id || '';
        const nm  = label.dataset.name || (radio ? radio.value : '');
        const hex = label.dataset.hex || '';

        if (selectedColorInput)    selectedColorInput.value    = nm;
        if (selectedColorIdInput)  selectedColorIdInput.value  = id;
        if (selectedColorHexInput) selectedColorHexInput.value = hex;

        // swap ONLY the main image; thumbnails stay as general images
        const imgs = (nm && colorImageMap[nm]) ? colorImageMap[nm] : [];
        if (mainImg) {
          if (imgs && imgs.length) {
            mainImg.src = imgs[0];
          } else if (baseMainSrc) {
            mainImg.src = baseMainSrc;
          } else if (baseThumbUrls.length) {
            mainImg.src = baseThumbUrls[0];
          }
        }
      });
    });

    // pre-checked radio (if any)
    const checked = swatchesContainer.querySelector('input[type="radio"]:checked');
    if (checked) {
      const parent = checked.closest('.swatch');
      if (parent) {
        parent.classList.add('selected');
        const nm  = parent.dataset.name || checked.value || '';
        const id  = parent.dataset.id || '';
        const hex = parent.dataset.hex || '';

        if (selectedColorInput)    selectedColorInput.value    = nm;
        if (selectedColorIdInput)  selectedColorIdInput.value  = id;
        if (selectedColorHexInput) selectedColorHexInput.value = hex;

        const imgs = (nm && colorImageMap[nm]) ? colorImageMap[nm] : [];
        if (imgs && imgs.length && mainImg) {
          mainImg.src = imgs[0];
        }
      }
    }
  } else {
    if (selectedColorInput)    selectedColorInput.value    = '';
    if (selectedColorIdInput)  selectedColorIdInput.value  = '';
    if (selectedColorHexInput) selectedColorHexInput.value = '';
  }

  // Keep quantity in sync + never exceed stock
  if (qtyInput && selectedQuantityInput) {
    const maxStock = parseInt(qtyInput.getAttribute('max'), 10) || null;

    function normalizeQty() {
      let v = parseInt(qtyInput.value, 10) || 1;
      if (v < 1) v = 1;
      if (maxStock && v > maxStock) v = maxStock;

      qtyInput.value = v;
      selectedQuantityInput.value = v;
      return v;
    }

    qtyInput.addEventListener('input', normalizeQty);
    normalizeQty();
  }

  // Form submit: ensure latest values, quantity, and color (if required)
  if (addToCartForm) {
    addToCartForm.addEventListener('submit', function (e) {
      if (hasColors && selectedColorInput && !selectedColorInput.value) {
        e.preventDefault();
        alert('Please choose a color first.');
        return false;
      }

      if (qtyInput && selectedQuantityInput) {
        let v = parseInt(qtyInput.value, 10) || 1;
        const maxStock = parseInt(qtyInput.getAttribute('max'), 10) || null;
        if (v < 1) v = 1;
        if (maxStock && v > maxStock) v = maxStock;
        qtyInput.value = v;
        selectedQuantityInput.value = v;
      }
      if (selectedColorIdInput && (selectedColorIdInput.value === null || selectedColorIdInput.value === undefined)) {
        selectedColorIdInput.value = '';
      }
      if (selectedColorHexInput && (selectedColorHexInput.value === null || selectedColorHexInput.value === undefined)) {
        selectedColorHexInput.value = '';
      }
      if (buyNowFlag) {
        if (buyNowFlag.value !== '1') {
          buyNowFlag.value = '0';
        }
      }
    });
  }

  // Buy Now
  if (buyNowBtn) {
    buyNowBtn.addEventListener('click', function () {
      if (!addToCartForm) return;

      if (hasColors && selectedColorInput && !selectedColorInput.value) {
        alert('Please choose a color first.');
        return;
      }

      if (buyNowFlag) buyNowFlag.value = '1';

      if (typeof addToCartForm.requestSubmit === 'function') {
        addToCartForm.requestSubmit();
      } else {
        addToCartForm.submit();
      }
    });
  }

  // ✅ Review image lightbox on product page
  const reviewLightbox     = document.getElementById('prod-review-lightbox');
  const reviewLightboxImg  = document.getElementById('prod-review-lightbox-img');
  const reviewLightboxClose= reviewLightbox ? reviewLightbox.querySelector('.review-image-lightbox-close') : null;

  function openReviewLightbox(src) {
    if (!reviewLightbox || !reviewLightboxImg || !src) return;
    reviewLightboxImg.src = src;
    reviewLightbox.classList.remove('hidden');
  }

  function closeReviewLightbox() {
    if (!reviewLightbox || !reviewLightboxImg) return;
    reviewLightbox.classList.add('hidden');
    reviewLightboxImg.src = '';
  }

  document.querySelectorAll('.review-photo-thumb').forEach(img => {
    img.addEventListener('click', () => {
      const full = img.getAttribute('data-full') || img.src;
      openReviewLightbox(full);
    });
  });

  if (reviewLightboxClose) {
    reviewLightboxClose.addEventListener('click', closeReviewLightbox);
  }
  if (reviewLightbox) {
    reviewLightbox.addEventListener('click', (e) => {
      if (e.target === reviewLightbox) {
        closeReviewLightbox();
      }
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && reviewLightbox && !reviewLightbox.classList.contains('hidden')) {
      closeReviewLightbox();
    }
  });

});