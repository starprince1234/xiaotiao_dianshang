(function(){
  'use strict';

  function findReferenceImage(){
    var selectors = [
      '.woocommerce-product-gallery__image img',
      '.product img',
      '.single-product img',
      '.post-thumbnail img',
      '.entry-content img',
      '.product .attachment-shop_single',
      '.wp-block-image img'
    ];
    for(var i=0;i<selectors.length;i++){
      var el = document.querySelector(selectors[i]);
      if(el && el.offsetParent !== null) return el;
    }
    return null;
  }

  function adjustMenu(){
    var menu = document.querySelector('.max-mega-menu, .mega-menu');
    if(!menu) return;

    // make vertical layout class
    menu.classList.add('mega-vertical');

    var refImg = findReferenceImage();
    if(!refImg){
      // fallback: remove explicit height
      menu.style.height = '';
      return;
    }

    var imgHeight = refImg.getBoundingClientRect().height;
    if(!imgHeight || imgHeight < 50) {
      menu.style.height = '';
      return;
    }

    // count top-level items (direct children li.mega-menu-item) - avoid :scope/leading '>' selectors for compatibility
    var topItems = [];
    for (var i = 0; i < menu.children.length; i++) {
      var child = menu.children[i];
      if (child && child.classList && child.classList.contains('mega-menu-item')) topItems.push(child);
    }
    var count = topItems.length || 1;

    // allocate exact heights to avoid bottom gap: divide image height among items
    var perItemFloor = Math.floor(imgHeight / count);
    var remainder = imgHeight - (perItemFloor * count);

    // clamp font size between 12 and 18 based on per-item height
    var fontSize = Math.max(12, Math.min(18, Math.round(perItemFloor * 0.28)));

    // apply styles to menu container
    menu.style.height = imgHeight + 'px';
    menu.style.overflow = 'hidden';
    menu.style.background = '#1A2A47';
    menu.style.boxSizing = 'border-box';

    // assign heights so total equals imgHeight exactly
    topItems.forEach(function(li, index){
      // avoid using leading '>' in querySelector which is invalid in some browsers/contexts
      var link = li.querySelector('a.mega-menu-link');
      if(!link) return;
      var thisHeight = perItemFloor + (index === topItems.length - 1 ? remainder : 0);
      link.style.display = 'flex';
      link.style.alignItems = 'center';
      link.style.height = thisHeight + 'px';
      link.style.boxSizing = 'border-box';
      link.style.fontSize = fontSize + 'px';
      link.style.lineHeight = '1';
      // ensure link background inherits (CSS also sets it)
      link.style.background = 'transparent';
    });

    // If menu is inside a WP Columns layout, fix the left column width and make the right column flexible
    try {
      // robust ancestor search: walk up until we find .wp-block-columns
      var ancestor = menu.parentElement;
      var cols = null;
      while (ancestor) {
        if (ancestor.classList && ancestor.classList.contains('wp-block-columns')) {
          cols = ancestor;
          break;
        }
        ancestor = ancestor.parentElement;
      }
      if (!cols && menu.closest) cols = menu.closest('.wp-block-columns');

      if (cols) {
        var columns = cols.querySelectorAll('.wp-block-column');
        if (columns && columns.length >= 2) {
          var leftCol = columns[0];
          var rightCol = columns[1];
          // Determine desired column width. Prefer explicit CSS variable (--mega-col-width)
          // so the theme owner can control it. If the variable is a px value, use it;
          // otherwise fall back to a sensible default (200px).
          var rootStyle = window.getComputedStyle(document.documentElement);
          var varVal = rootStyle.getPropertyValue('--mega-col-width');
          var colWidth = null;
          if (varVal) {
            varVal = varVal.trim();
            if (varVal.indexOf('px') !== -1) {
              colWidth = varVal;
            }
          }
          // If CSS variable is not available or not px, use a conservative default (200px)
          if (!colWidth) colWidth = '200px';
          // set CSS variable on the columns container so stylesheet can use it
          cols.style.setProperty('--mega-col-width', colWidth);

          // mark the left column and normalize background/padding to avoid visible gaps
          leftCol.classList.add('has-mega-column');
          leftCol.style.background = '#1A2A47';
          leftCol.style.paddingLeft = '0';
          leftCol.style.paddingRight = '0';
          leftCol.style.boxSizing = 'border-box';

          // apply inline flex as a robust fallback so the column becomes fixed
          leftCol.style.flex = '0 0 ' + colWidth;
          leftCol.style.maxWidth = colWidth;
          // also explicitly set left column width to avoid percentage flex-basis interference
          leftCol.style.width = colWidth;

          // right column becomes flexible
          rightCol.style.flex = '1 1 auto';
          rightCol.style.minWidth = '0';

          // ensure menu wrap fills the column
          var wrap = leftCol.querySelector('.mega-menu-wrap');
          if (wrap) {
            wrap.style.width = '100%';
            wrap.style.padding = '0';
            wrap.style.margin = '0';
            var ul = wrap.querySelector('.max-mega-menu, .mega-menu');
            if (ul) {
              // force UL to exactly match desired column width to avoid gaps
              ul.style.width = colWidth;
              ul.style.minWidth = colWidth;
              ul.style.maxWidth = colWidth;
              ul.style.boxSizing = 'border-box';
            }
          }
        }
      }
    } catch (e) {
      // fail silently
    }

    // Force submenu min-width inline to override plugin inline styles if they are applied later
    try {
      var submenus = menu.querySelectorAll('.mega-sub-menu');
      submenus.forEach(function(sm){
        sm.style.setProperty('min-width', '160px', 'important');
        sm.style.setProperty('width', '160px', 'important');
        sm.style.setProperty('max-width', '160px', 'important');
      });
    } catch (e) {
      // ignore
    }

    // Add a MutationObserver to reapply submenu min-width if plugin updates inline styles
    try {
      if (window.MutationObserver && !menu._megaObserver) {
        var observer = new MutationObserver(function(mutations){
          mutations.forEach(function(m){
            if (m.type === 'attributes' && m.attributeName === 'style') {
              var subs = menu.querySelectorAll('.mega-sub-menu');
              subs.forEach(function(s){
                s.style.setProperty('min-width', '160px', 'important');
                s.style.setProperty('width', '160px', 'important');
                s.style.setProperty('max-width', '160px', 'important');
              });
            }
          });
        });
        observer.observe(menu, { attributes: true, subtree: true, attributeFilter: ['style'] });
        menu._megaObserver = true;
      }
    } catch (e) {
      // ignore
    }
  }

  var debounced;
  function run(){
    clearTimeout(debounced);
    debounced = setTimeout(adjustMenu, 120);
  }

  document.addEventListener('DOMContentLoaded', run);
  window.addEventListener('resize', run);
  // run after a short delay in case images load later
  setTimeout(run, 800);
})();
