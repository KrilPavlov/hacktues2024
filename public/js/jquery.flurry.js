<<<<<<< HEAD
/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./resources/assets/js/jquery.flurry.js ***!
  \**********************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
/**
 * Flurry jQuery Plugin
 *
 * Flurry is an easy-to-use animated snow plugin for jQuery. It takes advantage
 * of CSS transforms, CSS transitions and requestAnimationFrame to provide
 * smooth animation for modern browsers. Props to Jonathan Nicol @f6design
 * for boilerplate code
 * (see http://jonathannicol.com/blog/2012/05/06/a-jquery-plugin-boilerplate/)
 *
 * @link      https://github.com/joshmcrty/Flurry
 * @version   1.1.0
 * @author    Josh McCarty <josh@joshmccarty.com>
 * @copyright 2016 Josh McCarty
 * @license   https://github.com/joshmcrty/Flurry/blob/master/LICENSE GPLv2
 */
;
(function ($, undefined) {
  /**
   * requestAnimationFrame polyfill by Erik Möller. fixes from Paul Irish and Tino Zijdel
   * http://paulirish.com/2011/requestanimationframe-for-smart-animating/
   * http://my.opera.com/emoller/blog/2011/12/20/requestanimationframe-for-smart-er-animating
   *
   * @link https://gist.github.com/lenville/9e13e63af075c145d662
   */
  (function () {
    var lastTime = 0;
    var vendors = ['ms', 'moz', 'webkit', 'o'];
    for (var x = 0; x < vendors.length && !window.requestAnimationFrame; ++x) {
      window.requestAnimationFrame = window[vendors[x] + 'RequestAnimationFrame'];
      window.cancelAnimationFrame = window[vendors[x] + 'CancelAnimationFrame'] || window[vendors[x] + 'CancelRequestAnimationFrame'];
    }
    if (!window.requestAnimationFrame) {
      window.requestAnimationFrame = function (callback, element) {
        var currTime = new Date().getTime();
        var timeToCall = Math.max(0, 16 - Math.abs(currTime - lastTime));
        var id = window.setTimeout(function () {
          callback(currTime + timeToCall);
        }, timeToCall);
        lastTime = currTime + timeToCall;
        return id;
      };
    }
    if (!window.cancelAnimationFrame) {
      window.cancelAnimationFrame = function (id) {
        clearTimeout(id);
      };
    }
  })();

  // Change this to your plugin name.
  var pluginName = 'flurry';

  /**
   * Behaves the same as setInterval except uses requestAnimationFrame() where possible for better performance
   *
   * http://www.joelambert.co.uk
   * Copyright 2011, Joe Lambert.
   * Free to use under the MIT license.
   *
   * @link https://gist.github.com/joelambert/1002116
   * @param {function} fn The callback function
   * @param {int} delay The delay in milliseconds
   */
  function requestInterval(fn, delay) {
    /* jshint -W010 */
    var start = new Date().getTime(),
      handle = new Object();
    function loop() {
      var current = new Date().getTime(),
        delta = current - start;
      if (delta >= delay) {
        fn.call();
        start = new Date().getTime();
      }
      handle.value = window.requestAnimationFrame(loop);
    }
    handle.value = window.requestAnimationFrame(loop);
    return handle;
  }

  /**
   * Behaves the same as clearInterval except uses cancelRequestAnimationFrame() where possible for better performance
   *
   * http://www.joelambert.co.uk
   * Copyright 2011, Joe Lambert.
   * Free to use under the MIT license.
   *
   * @link https://gist.github.com/joelambert/1002116
   * @param {int|object} fn The callback function
   */
  function clearRequestInterval(handle) {
    /* jshint -W030 */
    window.cancelAnimationFrame ? window.cancelAnimationFrame(handle.value) : window.webkitCancelAnimationFrame ? window.webkitCancelAnimationFrame(handle.value) : window.webkitCancelRequestAnimationFrame ? window.webkitCancelRequestAnimationFrame(handle.value) : /* Support for legacy API */
    window.mozCancelRequestAnimationFrame ? window.mozCancelRequestAnimationFrame(handle.value) : window.oCancelRequestAnimationFrame ? window.oCancelRequestAnimationFrame(handle.value) : window.msCancelRequestAnimationFrame ? window.msCancelRequestAnimationFrame(handle.value) : clearInterval(handle);
  }

  /**
   * Detects whether the browser supports CSS transitions (adapted from https://gist.github.com/jonraasch/373874)
   *
   * @return {boolean} True if CSS transitions are supported
   */
  function supportsTransitions() {
    var thisBody = document.body || document.documentElement,
      thisStyle = thisBody.style,
      support = thisStyle.transition !== undefined || thisStyle.WebkitTransition !== undefined || thisStyle.MozTransition !== undefined || thisStyle.MsTransition !== undefined || thisStyle.OTransition !== undefined;
    return support;
  }

  /**
   * Generate a random integer within a range provided
   *
   * @param  {number} min The lowest number of the range
   * @param  {number} max The highest number of the range
   * @return {number}     The random integer within the range
   */
  function randomNumberInRange(min, max) {
    return Math.floor(Math.random() * (max - min + 1) + min);
  }

  /**
   * Creates a snowflake with randomized movement based on the options provided
   *
   * @param {object} options    The options set for the plugin
   * @param {object} $container The jQuery element to append each snowflake to.
   */
  function createFlake(options, $container, containerWidth) {
    // Set the character. If multiple characters are provided, randomly select one.
    var character = options.character.length === 1 ? options.character : options.character.charAt(Math.round(randomNumberInRange(0, options.character.length - 1)));

    // Set the flake's starting position to a random number between the container width, including additional space for the wind setting
    var startX = randomNumberInRange(-Math.abs(options.wind), containerWidth + Math.abs(options.wind));

    // Set the flake's ending X translation to a random number based on the wind and windVariance options
    var endX = startX + randomNumberInRange(options.wind - options.windVariance, options.wind + options.windVariance);

    // Set the flake's font size to a random number between the small and large options
    var fontSize = randomNumberInRange(options.small, options.large);

    // Set the flake's speed to a random number based on the speed setting and the randomized fontSize
    var speed = options.speed / ((randomNumberInRange(fontSize * 1.2, fontSize * 0.8) - options.small) / (options.large - options.small) + 0.5);

    // Set the flake's ending Y translation based on the height setting and the randomized fontSize
    var endY = options.height - fontSize;

    // Set the flake's rotation to a random degree based on the rotation and rotationVariance options
    var endRotation = randomNumberInRange(options.rotation - options.rotationVariance, options.rotation + options.rotationVariance);

    // Set the flake's color based on color options
    var color = Array.isArray(options.color) ? options.color[Math.floor(Math.random() * options.color.length)] : options.color;

    // Create object to store final CSS properties for the flake
    var endCSS = {
      "transform": "translateX(" + endX + "px) translateY(" + endY + "px) rotateZ(" + endRotation + "deg)",
      "opacity": 0
    };

    // Create the flake, set the CSS for it, and animate it
    var $flake = $('<span></span>');
    $flake.html(character).css({
      "color": options.blur && fontSize < (options.large + options.small) / 2 ? "transparent" : color,
      "text-shadow": options.blur && fontSize < (options.large + options.small) / 2 ? "0 0 1px " + color : "none",
      "display": "inline-block",
      "line-height": 1,
      "margin": 0,
      "padding": "2px",
      "pointer-events": "none",
      "font-size": fontSize + "px",
      "opacity": options.startTransparency,
      "position": "absolute",
      "top": "-" + options.large * 1.2 + "px",
      "transform": "translateX(" + startX + "px) translateY(0px) rotateZ(" + options.startRotation + "deg)",
      "transition": "transform " + speed / 1000 + "s linear, opacity " + speed / 1000 + "s " + options.opacityEasing,
      "z-index": options.zIndex
    }).appendTo($container);
    if (supportsTransitions) {
      // Remove the flake element when it finishes transitioning
      $flake.on('transitionend.flurry', function (event) {
        $(event.target).remove();
      });

      // Set the endCSS to trigger the transition
      window.requestAnimationFrame(function () {
        $flake.css(endCSS);
      });
    } else {
      // Use jQuery .animate()
      $flake.animate(endCSS, speed, 'linear', function () {
        $(this).remove();
      });
    }
  }

  /**
   * Plugin object constructor.
   * Implements the Revealing Module Pattern.
   */
  function Plugin(element, options) {
    // References to this plugin instance, DOM and jQuery versions of element.
    var self = this;
    var el = element;
    var $el = $(element);

    // Extend default options with those supplied by user.
    options = $.extend({
      height: $el.height() > 200 ? 200 : $el.height(),
      // default to 200px or the height of the element, whichever is smaller
      useRelative: $el.is('body') ? false : true // default to false for the body element and true for all other elements
    }, $.fn[pluginName].defaults, options);

    // Ensure options that should be numbers are numbers
    $.each(options, function (key, val) {
      if (parseInt(val)) {
        options[key] = parseInt(val);
      }
    });

    /**
     * Initialize plugin.
     */
    function init() {
      // Add any initialization logic here...

      // Set element position to relative if currently static
      if (options.useRelative === true && $el.css('position') === 'static') {
        $el.css({
          'position': 'relative'
        });
      }

      // Create container element to hold snowflakes
      var $container = $(document.createElement('div')).addClass('flurry-container').css({
        'margin': 0,
        'padding': 0,
        'position': 'absolute',
        'top': 0,
        'right': 0,
        'left': 0,
        'height': options.height,
        'overflow': options.overflow,
        'pointer-events': 'none'
      }).prependTo($el);

      // On window resize, recalculate the width used to generate flakes within
      var containerWidth = $container.width();
      $(window).resize(function () {
        containerWidth = $container.width();
      });

      // Generate flakes at the interval set by the frequency setting
      self.flakeInterval = requestInterval(function () {
        createFlake(options, $container, containerWidth);
      }, options.frequency);

      // Call onInit hook
      hook('onInit');
    }

    /**
     * Get/set a plugin option.
     * Get usage: $('#el').demoplugin('option', 'key');
     * Set usage: $('#el').demoplugin('option', 'key', value);
     */
    function option(key, val) {
      if (val) {
        options[key] = parseInt(val) || val;
      } else {
        return options[key];
      }
    }

    /**
     * Destroy plugin.
     * Usage: $('#el').demoplugin('destroy');
     */
    function destroy() {
      // Iterate over each matching element.
      $el.each(function () {
        var el = this;
        var $el = $(this);

        // Add code to restore the element to its original state...

        // Cancel snowflake generation
        clearRequestInterval(self.flakeInterval);

        // Remove container
        $el.find('.flurry-container').remove();

        // Call onDestroy hook
        hook('onDestroy');

        // Remove Plugin instance from the element.
        $el.removeData('plugin_' + pluginName);
      });
    }

    /**
     * Callback hooks.
     * Usage: In the defaults object specify a callback function:
     * hookName: function() {}
     * Then somewhere in the plugin trigger the callback:
     * hook('hookName');
     */
    function hook(hookName) {
      if (options[hookName] !== undefined) {
        // Call the user defined function.
        // Scope is set to the jQuery element we are operating on.
        options[hookName].call(el);
      }
    }

    // Initialize the plugin instance.
    init();

    // Expose methods of Plugin we wish to be public.
    return {
      option: option,
      destroy: destroy
    };
  }

  /**
   * Plugin definition.
   */
  $.fn[pluginName] = function (options) {
    // If the first parameter is a string, treat this as a call to a public method.
    if (typeof arguments[0] === 'string') {
      var methodName = arguments[0];
      var args = Array.prototype.slice.call(arguments, 1);
      var returnVal;
      this.each(function () {
        // Check that the element has a plugin instance, and that the requested public method exists.
        if ($.data(this, 'plugin_' + pluginName) && typeof $.data(this, 'plugin_' + pluginName)[methodName] === 'function') {
          // Call the method of the Plugin instance, and Pass it the supplied arguments.
          returnVal = $.data(this, 'plugin_' + pluginName)[methodName].apply(this, args);
        } else {
          throw new Error('Method ' + methodName + ' does not exist on jQuery.' + pluginName);
        }
      });
      if (returnVal !== undefined) {
        // If the method returned a value, return the value.
        return returnVal;
      } else {
        // Otherwise, returning 'this' preserves chainability.
        return this;
      }

      // If the first parameter is an object (options), or was omitted, instantiate a new instance of the plugin.
    } else if (_typeof(options) === "object" || !options) {
      return this.each(function () {
        // Only allow the plugin to be instantiated once.
        if (!$.data(this, 'plugin_' + pluginName)) {
          // Pass options to Plugin constructor, and store Plugin instance in the elements jQuery data object.
          $.data(this, 'plugin_' + pluginName, new Plugin(this, options));
        }
      });
    }
  };

  // Default plugin options.
  // Options can be overwritten when initializing plugin, by
  // passing an object literal, or after initialization:
  // $('#el').demoplugin('option', 'key', value);
  // The `height` and `useRelative` defaults are set in
  // the `Plugin()` function as they rely on the selected
  // element(s) to determine a default value
  $.fn[pluginName].defaults = {
    onInit: function onInit() {},
    onDestroy: function onDestroy() {},
    /* height: 200, */
    /* useRelative: false, */
    character: "❄",
    color: "white",
    frequency: 120,
    speed: 3000,
    small: 10,
    large: 20,
    wind: 40,
    windVariance: 20,
    rotation: 90,
    rotationVariance: 180,
    startRotation: 0,
    startOpacity: 1,
    endOpacity: 0,
    opacityEasing: "cubic-bezier(1,.3,.6,.74)",
    blur: true,
    overflow: "hidden",
    zIndex: 9999
  };
})(jQuery);
$(document).ready(function () {
  $('html.christmas-snow').flurry({
    character: '❅*❆',
    color: "white",
    frequency: 180,
    speed: 6000,
    small: 10,
    large: 60,
    wind: 60,
    windVariance: 20,
    rotation: 90,
    rotationVariance: 180,
    startOpacity: 1,
    endOpacity: 0,
    height: 800,
    opacityEasing: "cubic-bezier(1,.3,.6,.74)",
    blur: true,
    overflow: "hidden",
    zIndex: 9999
  });
});
/******/ })()
;
=======
/*! For license information please see jquery.flurry.js.LICENSE.txt */
(()=>{function n(t){return(n="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(n){return typeof n}:function(n){return n&&"function"==typeof Symbol&&n.constructor===Symbol&&n!==Symbol.prototype?"symbol":typeof n})(t)}!function(t,e){!function(){for(var n=0,t=["ms","moz","webkit","o"],e=0;e<t.length&&!window.requestAnimationFrame;++e)window.requestAnimationFrame=window[t[e]+"RequestAnimationFrame"],window.cancelAnimationFrame=window[t[e]+"CancelAnimationFrame"]||window[t[e]+"CancelRequestAnimationFrame"];window.requestAnimationFrame||(window.requestAnimationFrame=function(t,e){var a=(new Date).getTime(),i=Math.max(0,16-Math.abs(a-n)),o=window.setTimeout((function(){t(a+i)}),i);return n=a+i,o}),window.cancelAnimationFrame||(window.cancelAnimationFrame=function(n){clearTimeout(n)})}();var a="flurry";function i(){var n=(document.body||document.documentElement).style;return n.transition!==e||n.WebkitTransition!==e||n.MozTransition!==e||n.MsTransition!==e||n.OTransition!==e}function o(n,t){return Math.floor(Math.random()*(t-n+1)+n)}function r(n,e,a){var r=1===n.character.length?n.character:n.character.charAt(Math.round(o(0,n.character.length-1))),l=o(-Math.abs(n.wind),a+Math.abs(n.wind)),c=l+o(n.wind-n.windVariance,n.wind+n.windVariance),s=o(n.small,n.large),u=n.speed/((o(1.2*s,.8*s)-n.small)/(n.large-n.small)+.5),m=n.height-s,d=o(n.rotation-n.rotationVariance,n.rotation+n.rotationVariance),w=Array.isArray(n.color)?n.color[Math.floor(Math.random()*n.color.length)]:n.color,f={transform:"translateX("+c+"px) translateY("+m+"px) rotateZ("+d+"deg)",opacity:0},h=t("<span></span>");h.html(r).css({color:n.blur&&s<(n.large+n.small)/2?"transparent":w,"text-shadow":n.blur&&s<(n.large+n.small)/2?"0 0 1px "+w:"none",display:"inline-block","line-height":1,margin:0,padding:"2px","pointer-events":"none","font-size":s+"px",opacity:n.startTransparency,position:"absolute",top:"-"+1.2*n.large+"px",transform:"translateX("+l+"px) translateY(0px) rotateZ("+n.startRotation+"deg)",transition:"transform "+u/1e3+"s linear, opacity "+u/1e3+"s "+n.opacityEasing,"z-index":n.zIndex}).appendTo(e),i?(h.on("transitionend.flurry",(function(n){t(n.target).remove()})),window.requestAnimationFrame((function(){h.css(f)}))):h.animate(f,u,"linear",(function(){t(this).remove()}))}function l(n,a){var i=this,o=n,l=t(n);function c(n){a[n]!==e&&a[n].call(o)}return a=t.extend({height:l.height()>200?200:l.height(),useRelative:!l.is("body")},t.fn.flurry.defaults,a),t.each(a,(function(n,t){parseInt(t)&&(a[n]=parseInt(t))})),function(){!0===a.useRelative&&"static"===l.css("position")&&l.css({position:"relative"});var n,e,o,s,u=t(document.createElement("div")).addClass("flurry-container").css({margin:0,padding:0,position:"absolute",top:0,right:0,left:0,height:a.height,overflow:a.overflow,"pointer-events":"none"}).prependTo(l),m=u.width();t(window).resize((function(){m=u.width()})),i.flakeInterval=(n=function(){r(a,u,m)},e=a.frequency,o=(new Date).getTime(),(s=new Object).value=window.requestAnimationFrame((function t(){(new Date).getTime()-o>=e&&(n.call(),o=(new Date).getTime()),s.value=window.requestAnimationFrame(t)})),s),c("onInit")}(),{option:function(n,t){if(!t)return a[n];a[n]=parseInt(t)||t},destroy:function(){l.each((function(){var n,e=t(this);n=i.flakeInterval,window.cancelAnimationFrame?window.cancelAnimationFrame(n.value):window.webkitCancelAnimationFrame?window.webkitCancelAnimationFrame(n.value):window.webkitCancelRequestAnimationFrame?window.webkitCancelRequestAnimationFrame(n.value):window.mozCancelRequestAnimationFrame?window.mozCancelRequestAnimationFrame(n.value):window.oCancelRequestAnimationFrame?window.oCancelRequestAnimationFrame(n.value):window.msCancelRequestAnimationFrame?window.msCancelRequestAnimationFrame(n.value):clearInterval(n),e.find(".flurry-container").remove(),c("onDestroy"),e.removeData("plugin_flurry")}))}}}t.fn.flurry=function(i){if("string"==typeof arguments[0]){var o,r=arguments[0],c=Array.prototype.slice.call(arguments,1);return this.each((function(){if(!t.data(this,"plugin_flurry")||"function"!=typeof t.data(this,"plugin_flurry")[r])throw new Error("Method "+r+" does not exist on jQuery."+a);o=t.data(this,"plugin_flurry")[r].apply(this,c)})),o!==e?o:this}if("object"===n(i)||!i)return this.each((function(){t.data(this,"plugin_flurry")||t.data(this,"plugin_flurry",new l(this,i))}))},t.fn.flurry.defaults={onInit:function(){},onDestroy:function(){},character:"❄",color:"white",frequency:120,speed:3e3,small:10,large:20,wind:40,windVariance:20,rotation:90,rotationVariance:180,startRotation:0,startOpacity:1,endOpacity:0,opacityEasing:"cubic-bezier(1,.3,.6,.74)",blur:!0,overflow:"hidden",zIndex:9999}}(jQuery),$(document).ready((function(){$("html.christmas-snow").flurry({character:"❅*❆",color:"white",frequency:180,speed:6e3,small:10,large:60,wind:60,windVariance:20,rotation:90,rotationVariance:180,startOpacity:1,endOpacity:0,height:800,opacityEasing:"cubic-bezier(1,.3,.6,.74)",blur:!0,overflow:"hidden",zIndex:9999})}))})();
>>>>>>> 79e2382a39232b78d6aa822a58b0a2aed2cd74d3
