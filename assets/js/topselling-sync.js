(function(){
  'use strict';

  // 精准选择器：仅针对你提供的片段
  var topsellingSelector = '.wp-block-group.has-border-color.has-light-background-color.has-background.is-layout-constrained.wp-container-core-group-is-layout-a4526767.wp-block-group-is-layout-constrained';
  var imgSelector = 'img.wp-image-452';
  var figureSelector = 'figure.wp-block-image.aligncenter.size-full.is-resized.has-custom-border.is-style-grocery-and-organic-store-hover-zoom-in';

  function getElements(){
    var img = document.querySelector(imgSelector);
    if (!img) return null;
    var topselling = document.querySelector(topsellingSelector);
    var figure = img.closest('figure') || document.querySelector(figureSelector);
    return { img: img, topselling: topselling, figure: figure };
  }

  function syncToImage(img, topselling, figure){
    if (!img) return;
    var w = Math.round(img.getBoundingClientRect().width);
    // also adjust the immediate column that contains these elements
    var column = img.closest('.wp-block-column') || topselling && topselling.closest('.wp-block-column');
    if(column){
      // lock column width to image width so column doesn't leave large white gap
      column.style.width = w + 'px';
      column.style.flex = '0 0 ' + w + 'px';
      column.style.maxWidth = w + 'px';
      column.style.boxSizing = 'border-box';
    }
    if (topselling) {
      topselling.style.width = w + 'px';
      topselling.style.boxSizing = 'border-box';
    }
    if (figure) {
      figure.style.width = w + 'px';
      figure.style.boxSizing = 'border-box';
    }
  }

  // Align figure to the same left edge as topselling and make vertical spacing tight
  function alignLeftAndTighten(topselling, figure){
    if (!topselling || !figure) return;
    // compute left offset relative to figure's offsetParent
    var topRect = topselling.getBoundingClientRect();
    var figParent = figure.offsetParent || figure.parentElement;
    var parentRect = figParent ? figParent.getBoundingClientRect() : { left: 0 };
    var leftInParent = Math.round(topRect.left - parentRect.left);
    // apply left margin so figure's left aligns with topselling
    figure.style.marginLeft = leftInParent + 'px';
    // tighten vertical spacing
    topselling.style.marginBottom = '8px';
    figure.style.marginTop = '8px';
  }

  function init(){
    var els = getElements();
    if (!els) return;
    var img = els.img;
    var topselling = els.topselling;
    var figure = els.figure;

    // initial sync
    syncToImage(img, topselling, figure);
    // initial alignment
    alignLeftAndTighten(topselling, figure);

    // Use ResizeObserver when available to respond to image size changes
    if (window.ResizeObserver) {
      try{
        var ro = new ResizeObserver(function(){ syncToImage(img, topselling, figure); alignLeftAndTighten(topselling, figure); });
        ro.observe(img);
      }catch(e){
        window.addEventListener('resize', function(){ syncToImage(img, topselling, figure); alignLeftAndTighten(topselling, figure); });
      }
    } else {
      window.addEventListener('resize', function(){ syncToImage(img, topselling, figure); });
      img.addEventListener('load', function(){ syncToImage(img, topselling, figure); });
    }

    // Observe attribute changes (src, srcset, style) for lazy-loaded images
    if (window.MutationObserver) {
      try{
        var mo = new MutationObserver(function(muts){ syncToImage(img, topselling, figure); alignLeftAndTighten(topselling, figure); });
        mo.observe(img, { attributes: true, attributeFilter: ['src','srcset','style','class'] });
      }catch(e){/* noop */}
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
