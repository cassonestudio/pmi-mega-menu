(function(window, document, settings){
  'use strict';

  var pmiMegaMenu = {
    closeOnEsc: true,
    closeOnClickOutside: true,
    animationDuration: 300,
    animationEasing: 'ease',

    init: function(){
      this.setupSettings();
      this.bindEvents();
    },

    setupSettings: function(){
      if(settings){
        this.closeOnEsc = settings.closeOnEsc !== false;
        this.closeOnClickOutside = settings.closeOnClickOutside !== false;
        this.animationDuration = settings.animationDuration || 300;
        this.animationEasing = settings.animationEasing || 'ease';
      }
    },

    closest: function(el, sel){
      while(el && el.nodeType === 1){
        if(el.matches(sel)) return el;
        el = el.parentElement;
      }
      return null;
    },

    setHidden: function(submenu, hidden){
      if(!submenu) return;
      if(hidden){
        submenu.setAttribute('hidden','');
      }else{
        submenu.removeAttribute('hidden');
      }
    },

    hasAnimation: function(wrap){
      return wrap && wrap.classList.contains('pmi-mm-animation-fade') ||
             wrap.classList.contains('pmi-mm-animation-fade-up') ||
             wrap.classList.contains('pmi-mm-animation-fade-down') ||
             wrap.classList.contains('pmi-mm-animation-slide-up') ||
             wrap.classList.contains('pmi-mm-animation-slide-down') ||
             wrap.classList.contains('pmi-mm-animation-scale');
    },

    closeAll: function(root){
      var items = (root || document).querySelectorAll('.pmi-mm-item.pmi-mm-enabled');
      var self = this;
      items.forEach(function(wrap){
        var btn = wrap.querySelector('.pmi-mm-toggle');
        var submenu = wrap.querySelector('.pmi-mm-submenu');
        if(btn) btn.setAttribute('aria-expanded','false');
        wrap.classList.remove('pmi-mm-active');
        self.setHidden(submenu, true);
      });
    },

    openItem: function(wrap){
      if(!wrap) return;
      var btn = wrap.querySelector('.pmi-mm-toggle');
      var submenu = wrap.querySelector('.pmi-mm-submenu');
      if(btn) btn.setAttribute('aria-expanded','true');
      wrap.classList.add('pmi-mm-active');
      this.setHidden(submenu, false);

      this.updateGrid(wrap);
    },

    updateGrid: function(wrap){
      var submenu = wrap ? wrap.querySelector('.pmi-mm-submenu') : null;
      if(!submenu) return;

      var colsDesktop = submenu.getAttribute('data-cols-desktop');
      var colsTablet = submenu.getAttribute('data-cols-tablet');
      var grid = wrap.querySelector('.pmi-mm-panel-content');
      if(!grid) return;

      var width = window.innerWidth;
      var cols = 1;
      if(width >= 1024 && colsDesktop) cols = parseInt(colsDesktop,10) || 1;
      else if(width >= 768 && colsTablet) cols = parseInt(colsTablet,10) || 1;
      grid.style.gridTemplateColumns = 'repeat(' + cols + ', minmax(0, 1fr))';
    },

    toggleItem: function(wrap){
      if(!wrap) return;
      var btn = wrap.querySelector('.pmi-mm-toggle');
      var expanded = btn && btn.getAttribute('aria-expanded') === 'true';

      this.closeAll(document);
      if(!expanded){
        this.openItem(wrap);
      }
    },

    handleClick: function(e){
      var btn = this.closest(e.target, '.pmi-mm-toggle');
      if(btn){
        e.preventDefault();
        var wrap = this.closest(btn, '.pmi-mm-item.pmi-mm-enabled');
        this.toggleItem(wrap);
        return;
      }

      if(this.closeOnClickOutside){
        if(!this.closest(e.target, '.pmi-mm-item.pmi-mm-enabled')){
          this.closeAll(document);
        }
      }
    },

    handleKeydown: function(e){
      if(this.closeOnEsc && e.key === 'Escape'){
        this.closeAll(document);
      }
    },

    handleMouseover: function(e){
      var wrap = this.closest(e.target, '.pmi-mm-item.pmi-mm-enabled.pmi-mm-trigger-hover');
      if(!wrap) return;
      if(window.innerWidth < 1024) return;
      this.closeAll(document);
      this.openItem(wrap);
    },

    handleResize: function(){
      var opened = document.querySelectorAll('.pmi-mm-toggle[aria-expanded="true"]');
      var self = this;
      opened.forEach(function(btn){
        var wrap = self.closest(btn, '.pmi-mm-item.pmi-mm-enabled');
        if(wrap) self.updateGrid(wrap);
      });
    },

    bindEvents: function(){
      var self = this;
      document.addEventListener('click', function(e){
        self.handleClick.call(self, e);
      });

      document.addEventListener('keydown', function(e){
        self.handleKeydown.call(self, e);
      });

      document.addEventListener('mouseover', function(e){
        self.handleMouseover.call(self, e);
      });

      window.addEventListener('resize', function(){
        self.handleResize.call(self);
      });
    }
  };

  if(document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', function(){
      pmiMegaMenu.init();
    });
  }else{
    pmiMegaMenu.init();
  }

  window.pmiMegaMenu = pmiMegaMenu;

})(window, document, window.pmiMegaMenu || {});
