/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "./../";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = "./assets/admin/js/email-style.js");
/******/ })
/************************************************************************/
/******/ ({

/***/ "./assets/admin/js/components/preview.js":
/*!***********************************************!*\
  !*** ./assets/admin/js/components/preview.js ***!
  \***********************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }

var emailPreview = /*#__PURE__*/function () {
  function emailPreview(container) {
    _classCallCheck(this, emailPreview);

    this.container = container;
    this.preview = this.container.find('[data-emailstyle-preview]');
    this.modal = $('[data-emailstyle-preview-modal]');
    this.frame = $('[data-emailstyle-preview-frame]');
    this.bindEvents();
  }

  _createClass(emailPreview, [{
    key: "bindEvents",
    value: function bindEvents() {
      this.preview.on('click', this.setPreview.bind(this));
    }
  }, {
    key: "setPreview",
    value: function setPreview() {
      var currentPreview = $(event.currentTarget),
          ajaxUrl = currentPreview[0].attributes['data-ajax-url'].value,
          that = this;
      $.ajax({
        type: "POST",
        url: ajaxUrl,
        success: function success(data) {
          var shadow = that.frame[0].shadowRoot;

          if (!shadow) {
            shadow = that.frame[0].attachShadow({
              mode: 'open'
            });
          }

          shadow.innerHTML = data; // html pobrany z API
          //that.frame[0].atributes['src'] = data;

          that.modal.modal('show');
        }
      });
    }
  }]);

  return emailPreview;
}();

function initDataSelectors() {
  $('[data-emailstyle-templates]').each(function () {
    new emailPreview($(this));
  });
}

var init = {
  initDataSelectors: initDataSelectors
};
/* harmony default export */ __webpack_exports__["default"] = (init);

/***/ }),

/***/ "./assets/admin/js/components/settings-form.js":
/*!*****************************************************!*\
  !*** ./assets/admin/js/components/settings-form.js ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }

var settingsForm = /*#__PURE__*/function () {
  function settingsForm(container) {
    _classCallCheck(this, settingsForm);

    this.container = container;
    this.link = this.container.find('[data-emailstyle-settings-tabs-link]');
    this.bindEvents();
  }

  _createClass(settingsForm, [{
    key: "bindEvents",
    value: function bindEvents() {
      this.link.on('click', this.controlUrl.bind(this));
    }
  }, {
    key: "controlUrl",
    value: function controlUrl() {
      var currentLink = $(event.currentTarget),
          currentId = currentLink[0].attributes['href'].value,
          formattedId = currentId.replace('#', ''),
          formUrl = this.container[0].attributes['data-emailstyle-settings-form'].value;
      var url = new URL(window.location.href);
      url.searchParams.delete('tab');
      url.searchParams.set('tab', formattedId);
      window.history.replaceState({}, '', url);
      this.container[0].attributes['action'].value = formUrl + '&tab=' + formattedId;
    }
  }]);

  return settingsForm;
}();

function initDataSelectors() {
  $('[data-emailstyle-settings-form]').each(function () {
    new settingsForm($(this));
  });
}

var init = {
  initDataSelectors: initDataSelectors
};
/* harmony default export */ __webpack_exports__["default"] = (init);

/***/ }),

/***/ "./assets/admin/js/components/translations.js":
/*!****************************************************!*\
  !*** ./assets/admin/js/components/translations.js ***!
  \****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _slicedToArray(arr, i) { return _arrayWithHoles(arr) || _iterableToArrayLimit(arr, i) || _unsupportedIterableToArray(arr, i) || _nonIterableRest(); }

function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }

function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(n); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }

function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }

function _iterableToArrayLimit(arr, i) { if (typeof Symbol === "undefined" || !(Symbol.iterator in Object(arr))) return; var _arr = []; var _n = true; var _d = false; var _e = undefined; try { for (var _i = arr[Symbol.iterator](), _s; !(_n = (_s = _i.next()).done); _n = true) { _arr.push(_s.value); if (i && _arr.length === i) break; } } catch (err) { _d = true; _e = err; } finally { try { if (!_n && _i["return"] != null) _i["return"](); } finally { if (_d) throw _e; } } return _arr; }

function _arrayWithHoles(arr) { if (Array.isArray(arr)) return arr; }

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }

var translations = /*#__PURE__*/function () {
  function translations(container) {
    _classCallCheck(this, translations);

    this.container = container;
    this.button = this.container.find('[data-emailstyle-translations-btn]');
    this.input = this.container.find('[data-emailstyle-translations-input]');
    this.systemLanguage = this.container[0].attributes['data-system-language'].value;
    this.modal = $('[data-emailstyle-translation-modal]');
    this.modalSubmit = $('[data-emailstyle-translation-modal-submit]');
    this.bindEvents();
  }

  _createClass(translations, [{
    key: "bindEvents",
    value: function bindEvents() {
      this.button.on('click', this.setTranslationToModal.bind(this));
      this.input.on('input', this.setTranslationToJson.bind(this));
      this.modalSubmit.on('click', this.setModalTranslationsToInputs.bind(this));
      this.modal.on('hide.bs.modal', this.modalReset.bind(this));
    }
  }, {
    key: "setTranslationToModal",
    value: function setTranslationToModal() {
      var currentTarget = $(event.currentTarget),
          type = currentTarget[0].attributes['data-type'].value,
          title = currentTarget[0].attributes['data-modal-title'].value,
          field = currentTarget[0].attributes['data-emailstyle-translations-btn'].value,
          modal = $('[data-emailstyle-translation-modal][data-type="' + type + '"]'),
          modalField = modal[0].attributes['data-field'],
          modalTitle = modal.find('[data-emailstyle-translation-modal-title]'),
          currentInput = this.container.find('[data-emailstyle-translations-input="' + field + '"]'),
          currentJson = this.container.find('[data-emailstyle-translations-json="' + field + '"]'),
          currentValue = currentInput[0].value,
          currentInputModal = modal.find('[data-emailstyle-translation-modal-input="' + this.systemLanguage + '"]');
      modalField.value = field;
      modalTitle[0].innerText = title;

      if (this.checkIfJson(currentJson[0].value)) {
        var jsonValue = JSON.parse(currentJson[0].value);
        Object.entries(jsonValue).forEach(function (_ref) {
          var _ref2 = _slicedToArray(_ref, 2),
              key = _ref2[0],
              value = _ref2[1];

          var inputElement = modal.find('[data-emailstyle-translation-modal-input="' + key + '"]');

          if (inputElement) {
            inputElement[0].value = value;
          }
        });
      }

      currentInputModal[0].value = currentValue;
    }
  }, {
    key: "setTranslationToJson",
    value: function setTranslationToJson() {
      var currentTarget = $(event.currentTarget),
          field = currentTarget[0].attributes['data-emailstyle-translations-input'].value,
          json = $('[data-emailstyle-translations-json="' + field + '"]'),
          jsonValue = json[0].value,
          currentValue = currentTarget[0].value;

      if (jsonValue == "" || jsonValue == "null") {
        jsonValue = new Array();
      } else {
        jsonValue = JSON.parse(jsonValue);
      }

      jsonValue[this.systemLanguage] = this.escapeHTML(currentValue);
      var newJson = Object.assign({}, jsonValue);
      json[0].value = JSON.stringify(newJson);
    }
  }, {
    key: "setModalTranslationsToInputs",
    value: function setModalTranslationsToInputs() {
      var currentTarget = $(event.currentTarget),
          modal = currentTarget.closest('.modal'),
          field = modal[0].attributes['data-field'].value,
          currentInput = this.container.find('[data-emailstyle-translations-input="' + field + '"]'),
          currentJson = this.container.find('[data-emailstyle-translations-json="' + field + '"]'),
          jsonValue = currentJson[0].value,
          modalInputs = modal.find('[data-emailstyle-translation-modal-input]'),
          that = this;

      if (jsonValue == "" || jsonValue == "null") {
        jsonValue = new Array();
      } else {
        jsonValue = JSON.parse(jsonValue);
      }

      modalInputs.each(function () {
        var input = $(this),
            name = input[0].attributes['data-emailstyle-translation-modal-input'].value,
            value = input[0].value;
        jsonValue[name] = that.escapeHTML(value);

        if (name == that.systemLanguage) {
          currentInput[0].value = value;
        }
      });
      var json = Object.assign({}, jsonValue);
      currentJson[0].value = JSON.stringify(json);
      modal.modal('hide');
    }
  }, {
    key: "escapeHTML",
    value: function escapeHTML(text) {
      var map = {
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      };
      return text.replace(/[<>"']/g, function (m) {
        return map[m];
      });
    }
  }, {
    key: "checkIfJson",
    value: function checkIfJson(json) {
      try {
        JSON.parse(json);
      } catch (e) {
        return false;
      }

      return true;
    }
  }, {
    key: "modalReset",
    value: function modalReset() {
      this.modal.each(function () {
        $(this)[0].attributes['data-field'].value = '';
        var inputs = $(this).find('[data-emailstyle-translation-modal-input]');
        inputs.each(function () {
          $(this)[0].value = '';
        });
      });
    }
  }]);

  return translations;
}();

function initDataSelectors() {
  $('[data-emailstyle-translations]').each(function () {
    new translations($(this));
  });
}

var init = {
  initDataSelectors: initDataSelectors
};
/* harmony default export */ __webpack_exports__["default"] = (init);

/***/ }),

/***/ "./assets/admin/js/email-style.js":
/*!****************************************!*\
  !*** ./assets/admin/js/email-style.js ***!
  \****************************************/
/*! no exports provided */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _components_translations__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./components/translations */ "./assets/admin/js/components/translations.js");
/* harmony import */ var _components_settings_form__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./components/settings-form */ "./assets/admin/js/components/settings-form.js");
/* harmony import */ var _components_preview__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./components/preview */ "./assets/admin/js/components/preview.js");



$(document).ready(function () {
  _components_translations__WEBPACK_IMPORTED_MODULE_0__["default"].initDataSelectors();
  _components_settings_form__WEBPACK_IMPORTED_MODULE_1__["default"].initDataSelectors();
  _components_preview__WEBPACK_IMPORTED_MODULE_2__["default"].initDataSelectors();
});

/***/ })

/******/ });
//# sourceMappingURL=data:application/json;charset=utf-8;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8vd2VicGFjay9ib290c3RyYXAiLCJ3ZWJwYWNrOi8vLy4vYXNzZXRzL2FkbWluL2pzL2NvbXBvbmVudHMvcHJldmlldy5qcyIsIndlYnBhY2s6Ly8vLi9hc3NldHMvYWRtaW4vanMvY29tcG9uZW50cy9zZXR0aW5ncy1mb3JtLmpzIiwid2VicGFjazovLy8uL2Fzc2V0cy9hZG1pbi9qcy9jb21wb25lbnRzL3RyYW5zbGF0aW9ucy5qcyIsIndlYnBhY2s6Ly8vLi9hc3NldHMvYWRtaW4vanMvZW1haWwtc3R5bGUuanMiXSwibmFtZXMiOlsiZW1haWxQcmV2aWV3IiwiY29udGFpbmVyIiwicHJldmlldyIsImZpbmQiLCJtb2RhbCIsIiQiLCJmcmFtZSIsImJpbmRFdmVudHMiLCJvbiIsInNldFByZXZpZXciLCJiaW5kIiwiY3VycmVudFByZXZpZXciLCJldmVudCIsImN1cnJlbnRUYXJnZXQiLCJhamF4VXJsIiwiYXR0cmlidXRlcyIsInZhbHVlIiwidGhhdCIsImFqYXgiLCJ0eXBlIiwidXJsIiwic3VjY2VzcyIsImRhdGEiLCJzaGFkb3ciLCJzaGFkb3dSb290IiwiYXR0YWNoU2hhZG93IiwibW9kZSIsImlubmVySFRNTCIsImluaXREYXRhU2VsZWN0b3JzIiwiZWFjaCIsImluaXQiLCJzZXR0aW5nc0Zvcm0iLCJsaW5rIiwiY29udHJvbFVybCIsImN1cnJlbnRMaW5rIiwiY3VycmVudElkIiwiZm9ybWF0dGVkSWQiLCJyZXBsYWNlIiwiZm9ybVVybCIsIlVSTCIsIndpbmRvdyIsImxvY2F0aW9uIiwiaHJlZiIsInNlYXJjaFBhcmFtcyIsImRlbGV0ZSIsInNldCIsImhpc3RvcnkiLCJyZXBsYWNlU3RhdGUiLCJ0cmFuc2xhdGlvbnMiLCJidXR0b24iLCJpbnB1dCIsInN5c3RlbUxhbmd1YWdlIiwibW9kYWxTdWJtaXQiLCJzZXRUcmFuc2xhdGlvblRvTW9kYWwiLCJzZXRUcmFuc2xhdGlvblRvSnNvbiIsInNldE1vZGFsVHJhbnNsYXRpb25zVG9JbnB1dHMiLCJtb2RhbFJlc2V0IiwidGl0bGUiLCJmaWVsZCIsIm1vZGFsRmllbGQiLCJtb2RhbFRpdGxlIiwiY3VycmVudElucHV0IiwiY3VycmVudEpzb24iLCJjdXJyZW50VmFsdWUiLCJjdXJyZW50SW5wdXRNb2RhbCIsImlubmVyVGV4dCIsImNoZWNrSWZKc29uIiwianNvblZhbHVlIiwiSlNPTiIsInBhcnNlIiwiT2JqZWN0IiwiZW50cmllcyIsImZvckVhY2giLCJrZXkiLCJpbnB1dEVsZW1lbnQiLCJqc29uIiwiQXJyYXkiLCJlc2NhcGVIVE1MIiwibmV3SnNvbiIsImFzc2lnbiIsInN0cmluZ2lmeSIsImNsb3Nlc3QiLCJtb2RhbElucHV0cyIsIm5hbWUiLCJ0ZXh0IiwibWFwIiwibSIsImUiLCJpbnB1dHMiLCJkb2N1bWVudCIsInJlYWR5Il0sIm1hcHBpbmdzIjoiO1FBQUE7UUFDQTs7UUFFQTtRQUNBOztRQUVBO1FBQ0E7UUFDQTtRQUNBO1FBQ0E7UUFDQTtRQUNBO1FBQ0E7UUFDQTtRQUNBOztRQUVBO1FBQ0E7O1FBRUE7UUFDQTs7UUFFQTtRQUNBO1FBQ0E7OztRQUdBO1FBQ0E7O1FBRUE7UUFDQTs7UUFFQTtRQUNBO1FBQ0E7UUFDQSwwQ0FBMEMsZ0NBQWdDO1FBQzFFO1FBQ0E7O1FBRUE7UUFDQTtRQUNBO1FBQ0Esd0RBQXdELGtCQUFrQjtRQUMxRTtRQUNBLGlEQUFpRCxjQUFjO1FBQy9EOztRQUVBO1FBQ0E7UUFDQTtRQUNBO1FBQ0E7UUFDQTtRQUNBO1FBQ0E7UUFDQTtRQUNBO1FBQ0E7UUFDQSx5Q0FBeUMsaUNBQWlDO1FBQzFFLGdIQUFnSCxtQkFBbUIsRUFBRTtRQUNySTtRQUNBOztRQUVBO1FBQ0E7UUFDQTtRQUNBLDJCQUEyQiwwQkFBMEIsRUFBRTtRQUN2RCxpQ0FBaUMsZUFBZTtRQUNoRDtRQUNBO1FBQ0E7O1FBRUE7UUFDQSxzREFBc0QsK0RBQStEOztRQUVySDtRQUNBOzs7UUFHQTtRQUNBOzs7Ozs7Ozs7Ozs7Ozs7Ozs7OztJQ2hGTUEsWTtBQUNGLHdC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QUFpQjNDLENBQUMsQ0FBQyxJQUFELENBQWxCO0FBQ0gsR0FGRDtBQUdIOztBQUVELElBQU15QixJQUFJLEdBQUc7QUFDVEYsbUJBQWlCLEVBQWpCQTtBQURTLENBQWI7QUFJZUUsbUVBQWYsRTs7Ozs7Ozs7Ozs7O0FDeElBO0FBQUE7QUFBQTtBQUFBO0FBQUE7QUFDQTtBQUNBO0FBRUF6QixDQUFDLENBQUNvRixRQUFELENBQUQsQ0FBWUMsS0FBWixDQUFrQixZQUFVO0FBQ3hCMUMsa0VBQVksQ0FBQ3BCLGlCQUFiO0FBQ0FHLG1FQUFZLENBQUNILGlCQUFiO0FBQ0ExQiw2REFBTyxDQUFDMEIsaUJBQVI7QUFDSCxDQUpELEUiLCJmaWxlIjoibW9kdWxlcy9hZGRvbnMvUlNUaGVtZXMvdmlld3MvYWRtaW5hcmVhL2V4dGVuc2lvbnMvZW1haWxzdHlsZS9hc3NldHMvanMvZW1haWwtc3R5bGUuanMiLCJzb3VyY2VzQ29udGVudCI6WyIgXHQvLyBUaGUgbW9kdWxlIGNhY2hlXG4gXHR2YXIgaW5zdGFsbGVkTW9kdWxlcyA9IHt9O1xuXG4gXHQvLyBUaGUgcmVxdWlyZSBmdW5jdGlvblxuIFx0ZnVuY3Rpb24gX193ZWJwYWNrX3JlcXVpcmVfXyhtb2R1bGVJZCkge1xuXG4gXHRcdC8vIENoZWNrIGlmIG1vZHVsZSBpcyBpbiBjYWNoZVxuIFx0XHRpZihpbnN0YWxsZWRNb2R1bGVzW21vZHVsZUlkXSkge1xuIFx0XHRcdHJldHVybiBpbnN0YWxsZWRNb2R1bGVzW21vZHVsZUlkXS5leHBvcnRzO1xuIFx0XHR9XG4gXHRcdC8vIENyZWF0ZSBhIG5ldyBtb2R1bGUgKGFuZCBwdXQgaXQgaW50byB0aGUgY2FjaGUpXG4gXHRcdHZhciBtb2R1bGUgPSBpbnN0YWxsZWRNb2R1bGVzW21vZHVsZUlkXSA9IHtcbiBcdFx0XHRpOiBtb2R1bGVJZCxcbiBcdFx0XHRsOiBmYWxzZSxcbiBcdFx0XHRleHBvcnRzOiB7fVxuIFx0XHR9O1xuXG4gXHRcdC8vIEV4ZWN1dGUgdGhlIG1vZHVsZSBmdW5jdGlvblxuIFx0XHRtb2R1bGVzW21vZHVsZUlkXS5jYWxsKG1vZHVsZS5leHBvcnRzLCBtb2R1bGUsIG1vZHVsZS5leHBvcnRzLCBfX3dlYnBhY2tfcmVxdWlyZV9fKTtcblxuIFx0XHQvLyBGbGFnIHRoZSBtb2R1bGUgYXMgbG9hZGVkXG4gXHRcdG1vZHVsZS5sID0gdHJ1ZTtcblxuIFx0XHQvLyBSZXR1cm4gdGhlIGV4cG9ydHMgb2YgdGhlIG1vZHVsZVxuIFx0XHRyZXR1cm4gbW9kdWxlLmV4cG9ydHM7XG4gXHR9XG5cblxuIFx0Ly8gZXhwb3NlIHRoZSBtb2R1bGVzIG9iamVjdCAoX193ZWJwYWNrX21vZHVsZXNfXylcbiBcdF9fd2VicGFja19yZXF1aXJlX18ubSA9IG1vZHVsZXM7XG5cbiBcdC8vIGV4cG9zZSB0aGUgbW9kdWxlIGNhY2hlXG4gXHRfX3dlYnBhY2tfcmVxdWlyZV9fLmMgPSBpbnN0YWxsZWRNb2R1bGVzO1xuXG4gXHQvLyBkZWZpbmUgZ2V0dGVyIGZ1bmN0aW9uIGZvciBoYXJtb255IGV4cG9ydHNcbiBcdF9fd2VicGFja19yZXF1aXJlX18uZCA9IGZ1bmN0aW9uKGV4cG9ydHMsIG5hbWUsIGdldHRlcikge1xuIFx0XHRpZighX193ZWJwYWNrX3JlcXVpcmVfXy5vKGV4cG9ydHMsIG5hbWUpKSB7XG4gXHRcdFx0T2JqZWN0LmRlZmluZVByb3BlcnR5KGV4cG9ydHMsIG5hbWUsIHsgZW51bWVyYWJsZTogdHJ1ZSwgZ2V0OiBnZXR0ZXIgfSk7XG4gXHRcdH1cbiBcdH07XG5cbiBcdC8vIGRlZmluZSBfX2VzTW9kdWxlIG9uIGV4cG9ydHNcbiBcdF9fd2VicGFja19yZXF1aXJlX18uciA9IGZ1bmN0aW9uKGV4cG9ydHMpIHtcbiBcdFx0aWYodHlwZW9mIFN5bWJvbCAhPT0gJ3VuZGVmaW5lZCcgJiYgU3ltYm9sLnRvU3RyaW5nVGFnKSB7XG4gXHRcdFx0T2JqZWN0LmRlZmluZVByb3BlcnR5KGV4cG9ydHMsIFN5bWJvbC50b1N0cmluZ1RhZywgeyB2YWx1ZTogJ01vZHVsZScgfSk7XG4gXHRcdH1cbiBcdFx0T2JqZWN0LmRlZmluZVByb3BlcnR5KGV4cG9ydHMsICdfX2VzTW9kdWxlJywgeyB2YWx1ZTogdHJ1ZSB9KTtcbiBcdH07XG5cbiBcdC8vIGNyZWF0ZSBhIGZha2UgbmFtZXNwYWNlIG9iamVjdFxuIFx0Ly8gbW9kZSAmIDE6IHZhbHVlIGlzIGEgbW9kdWxlIGlkLCByZXF1aXJlIGl0XG4gXHQvLyBtb2RlICYgMjogbWVyZ2UgYWxsIHByb3BlcnRpZXMgb2YgdmFsdWUgaW50byB0aGUgbnNcbiBcdC8vIG1vZGUgJiA0OiByZXR1cm4gdmFsdWUgd2hlbiBhbHJlYWR5IG5zIG9iamVjdFxuIFx0Ly8gbW9kZSAmIDh8MTogYmVoYXZlIGxpa2UgcmVxdWlyZVxuIFx0X193ZWJwYWNrX3JlcXVpcmVfXy50ID0gZnVuY3Rpb24odmFsdWUsIG1vZGUpIHtcbiBcdFx0aWYobW9kZSAmIDEpIHZhbHVlID0gX193ZWJwYWNrX3JlcXVpcmVfXyh2YWx1ZSk7XG4gXHRcdGlmKG1vZGUgJiA4KSByZXR1cm4gdmFsdWU7XG4gXHRcdGlmKChtb2RlICYgNCkgJiYgdHlwZW9mIHZhbHVlID09PSAnb2JqZWN0JyAmJiB2YWx1ZSAmJiB2YWx1ZS5fX2VzTW9kdWxlKSByZXR1cm4gdmFsdWU7XG4gXHRcdHZhciBucyA9IE9iamVjdC5jcmVhdGUobnVsbCk7XG4gXHRcdF9fd2VicGFja19yZXF1aXJlX18ucihucyk7XG4gXHRcdE9iamVjdC5kZWZpbmVQcm9wZXJ0eShucywgJ2RlZmF1bHQnLCB7IGVudW1lcmFibGU6IHRydWUsIHZhbHVlOiB2YWx1ZSB9KTtcbiBcdFx0aWYobW9kZSAmIDIgJiYgdHlwZW9mIHZhbHVlICE9ICdzdHJpbmcnKSBmb3IodmFyIGtleSBpbiB2YWx1ZSkgX193ZWJwYWNrX3JlcXVpcmVfXy5kKG5zLCBrZXksIGZ1bmN0aW9uKGtleSkgeyByZXR1cm4gdmFsdWVba2V5XTsgfS5iaW5kKG51bGwsIGtleSkpO1xuIFx0XHRyZXR1cm4gbnM7XG4gXHR9O1xuXG4gXHQvLyBnZXREZWZhdWx0RXhwb3J0IGZ1bmN0aW9uIGZvciBjb21wYXRpYmlsaXR5IHdpdGggbm9uLWhhcm1vbnkgbW9kdWxlc1xuIFx0X193ZWJwYWNrX3JlcXVpcmVfXy5uID0gZnVuY3Rpb24obW9kdWxlKSB7XG4gXHRcdHZhciBnZXR0ZXIgPSBtb2R1bGUgJiYgbW9kdWxlLl9fZXNNb2R1bGUgP1xuIFx0XHRcdGZ1bmN0aW9uIGdldERlZmF1bHQoKSB7IHJldHVybiBtb2R1bGVbJ2RlZmF1bHQnXTsgfSA6XG4gXHRcdFx0ZnVuY3Rpb24gZ2V0TW9kdWxlRXhwb3J0cygpIHsgcmV0dXJuIG1vZHVsZTsgfTtcbiBcdFx0X193ZWJwYWNrX3JlcXVpcmVfXy5kKGdldHRlciwgJ2EnLCBnZXR0ZXIpO1xuIFx0XHRyZXR1cm4gZ2V0dGVyO1xuIFx0fTtcblxuIFx0Ly8gT2JqZWN0LnByb3RvdHlwZS5oYXNPd25Qcm9wZXJ0eS5jYWxsXG4gXHRfX3dlYnBhY2tfcmVxdWlyZV9fLm8gPSBmdW5jdGlvbihvYmplY3QsIHByb3BlcnR5KSB7IHJldHVybiBPYmplY3QucHJvdG90eXBlLmhhc093blByb3BlcnR5LmNhbGwob2JqZWN0LCBwcm9wZXJ0eSk7IH07XG5cbiBcdC8vIF9fd2VicGFja19wdWJsaWNfcGF0aF9fXG4gXHRfX3dlYnBhY2tfcmVxdWlyZV9fLnAgPSBcIi4vLi4vXCI7XG5cblxuIFx0Ly8gTG9hZCBlbnRyeSBtb2R1bGUgYW5kIHJldHVybiBleHBvcnRzXG4gXHRyZXR1cm4gX193ZWJwYWNrX3JlcXVpcmVfXyhfX3dlYnBhY2tfcmVxdWlyZV9fLnMgPSBcIi4vYXNzZXRzL2FkbWluL2pzL2VtYWlsLXN0eWxlLmpzXCIpO1xuIiwiXHJcblxyXG5jbGFzcyBlbWFpbFByZXZpZXd7XHJcbiAgICBjb25zdHJ1Y3Rvcihjb250YWluZXIpe1xyXG4gICAgICAgIHRoaXMuY29udGFpbmVyID0gY29udGFpbmVyO1xyXG4gICAgICAgIHRoaXMucHJldmlldyA9IHRoaXMuY29udGFpbmVyLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtcHJldmlld10nKTtcclxuICAgICAgICB0aGlzLm1vZGFsID0gJCgnW2RhdGEtZW1haWxzdHlsZS1wcmV2aWV3LW1vZGFsXScpO1xyXG4gICAgICAgIHRoaXMuZnJhbWUgPSAkKCdbZGF0YS1lbWFpbHN0eWxlLXByZXZpZXctZnJhbWVdJyk7XHJcbiAgICAgICAgdGhpcy5iaW5kRXZlbnRzKCk7XHJcbiAgICB9XHJcbiAgICBiaW5kRXZlbnRzKCl7XHJcbiAgICAgICAgdGhpcy5wcmV2aWV3Lm9uKCdjbGljaycsIHRoaXMuc2V0UHJldmlldy5iaW5kKHRoaXMpKTtcclxuICAgIH1cclxuICAgIHNldFByZXZpZXcoKXtcclxuICAgICAgICBsZXQgY3VycmVudFByZXZpZXcgPSAkKGV2ZW50LmN1cnJlbnRUYXJnZXQpLFxyXG4gICAgICAgICAgICBhamF4VXJsID0gY3VycmVudFByZXZpZXdbMF0uYXR0cmlidXRlc1snZGF0YS1hamF4LXVybCddLnZhbHVlLFxyXG4gICAgICAgICAgICB0aGF0ID0gdGhpcztcclxuXHJcbiAgICAgICAgJC5hamF4KHtcclxuICAgICAgICAgICAgdHlwZTogXCJQT1NUXCIsXHJcbiAgICAgICAgICAgIHVybDogYWpheFVybCxcclxuICAgICAgICAgICAgc3VjY2VzczogZnVuY3Rpb24oZGF0YSkge1xyXG4gICAgICAgICAgICAgICAgbGV0IHNoYWRvdyA9IHRoYXQuZnJhbWVbMF0uc2hhZG93Um9vdDtcclxuXHJcbiAgICAgICAgICAgICAgICBpZiAoIXNoYWRvdykge1xyXG4gICAgICAgICAgICAgICAgICAgIHNoYWRvdyA9IHRoYXQuZnJhbWVbMF0uYXR0YWNoU2hhZG93KHsgbW9kZTogJ29wZW4nIH0pO1xyXG4gICAgICAgICAgICAgICAgfVxyXG4gICAgICAgICAgICAgICAgc2hhZG93LmlubmVySFRNTCA9IGRhdGE7IC8vIGh0bWwgcG9icmFueSB6IEFQSVxyXG5cclxuICAgICAgICAgICAgICAgIC8vdGhhdC5mcmFtZVswXS5hdHJpYnV0ZXNbJ3NyYyddID0gZGF0YTtcclxuICAgICAgICAgICAgICAgIHRoYXQubW9kYWwubW9kYWwoJ3Nob3cnKTtcclxuICAgICAgICAgICAgfVxyXG4gICAgICAgIH0pO1xyXG4gICAgfVxyXG59XHJcblxyXG5mdW5jdGlvbiBpbml0RGF0YVNlbGVjdG9ycygpIHtcclxuICAgICQoJ1tkYXRhLWVtYWlsc3R5bGUtdGVtcGxhdGVzXScpLmVhY2goZnVuY3Rpb24oKXtcclxuICAgICAgICBuZXcgZW1haWxQcmV2aWV3KCQodGhpcykpO1xyXG4gICAgfSk7XHJcbn1cclxuXHJcbmNvbnN0IGluaXQgPSB7XHJcbiAgICBpbml0RGF0YVNlbGVjdG9ycyxcclxufTtcclxuXHJcbmV4cG9ydCBkZWZhdWx0IGluaXQ7IiwiXHJcblxyXG5jbGFzcyBzZXR0aW5nc0Zvcm17XHJcbiAgICBjb25zdHJ1Y3Rvcihjb250YWluZXIpe1xyXG4gICAgICAgIHRoaXMuY29udGFpbmVyID0gY29udGFpbmVyO1xyXG4gICAgICAgIHRoaXMubGluayA9IHRoaXMuY29udGFpbmVyLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtc2V0dGluZ3MtdGFicy1saW5rXScpO1xyXG4gICAgICAgIHRoaXMuYmluZEV2ZW50cygpO1xyXG4gICAgfVxyXG4gICAgYmluZEV2ZW50cygpe1xyXG4gICAgICAgIHRoaXMubGluay5vbignY2xpY2snLCB0aGlzLmNvbnRyb2xVcmwuYmluZCh0aGlzKSk7XHJcbiAgICB9XHJcbiAgICBjb250cm9sVXJsKCl7XHJcbiAgICAgICAgbGV0IGN1cnJlbnRMaW5rID0gJChldmVudC5jdXJyZW50VGFyZ2V0KSxcclxuICAgICAgICAgICAgY3VycmVudElkID0gY3VycmVudExpbmtbMF0uYXR0cmlidXRlc1snaHJlZiddLnZhbHVlLFxyXG4gICAgICAgICAgICBmb3JtYXR0ZWRJZCA9IGN1cnJlbnRJZC5yZXBsYWNlKCcjJywnJyksXHJcbiAgICAgICAgICAgIGZvcm1VcmwgPSB0aGlzLmNvbnRhaW5lclswXS5hdHRyaWJ1dGVzWydkYXRhLWVtYWlsc3R5bGUtc2V0dGluZ3MtZm9ybSddLnZhbHVlO1xyXG5cclxuICAgICAgICBjb25zdCB1cmwgPSBuZXcgVVJMKHdpbmRvdy5sb2NhdGlvbi5ocmVmKTtcclxuICAgICAgICB1cmwuc2VhcmNoUGFyYW1zLmRlbGV0ZSgndGFiJyk7XHJcbiAgICAgICAgdXJsLnNlYXJjaFBhcmFtcy5zZXQoJ3RhYicsIGZvcm1hdHRlZElkKTtcclxuICAgICAgICB3aW5kb3cuaGlzdG9yeS5yZXBsYWNlU3RhdGUoe30sICcnLCB1cmwpO1xyXG5cclxuICAgICAgICB0aGlzLmNvbnRhaW5lclswXS5hdHRyaWJ1dGVzWydhY3Rpb24nXS52YWx1ZSA9IGZvcm1VcmwgKyAnJnRhYj0nICsgZm9ybWF0dGVkSWQ7XHJcbiAgICB9XHJcbn1cclxuXHJcbmZ1bmN0aW9uIGluaXREYXRhU2VsZWN0b3JzKCkge1xyXG4gICAgJCgnW2RhdGEtZW1haWxzdHlsZS1zZXR0aW5ncy1mb3JtXScpLmVhY2goZnVuY3Rpb24oKXtcclxuICAgICAgICBuZXcgc2V0dGluZ3NGb3JtKCQodGhpcykpO1xyXG4gICAgfSk7XHJcbn1cclxuXHJcbmNvbnN0IGluaXQgPSB7XHJcbiAgICBpbml0RGF0YVNlbGVjdG9ycyxcclxufTtcclxuXHJcbmV4cG9ydCBkZWZhdWx0IGluaXQ7IiwiY2xhc3MgdHJhbnNsYXRpb25ze1xyXG4gICAgY29uc3RydWN0b3IoY29udGFpbmVyKXtcclxuICAgICAgICB0aGlzLmNvbnRhaW5lciA9IGNvbnRhaW5lcjtcclxuICAgICAgICB0aGlzLmJ1dHRvbiA9IHRoaXMuY29udGFpbmVyLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb25zLWJ0bl0nKTtcclxuICAgICAgICB0aGlzLmlucHV0ID0gdGhpcy5jb250YWluZXIuZmluZCgnW2RhdGEtZW1haWxzdHlsZS10cmFuc2xhdGlvbnMtaW5wdXRdJyk7XHJcbiAgICAgICAgdGhpcy5zeXN0ZW1MYW5ndWFnZSA9IHRoaXMuY29udGFpbmVyWzBdLmF0dHJpYnV0ZXNbJ2RhdGEtc3lzdGVtLWxhbmd1YWdlJ10udmFsdWU7XHJcbiAgICAgICAgdGhpcy5tb2RhbCA9ICQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWxdJyk7XHJcbiAgICAgICAgdGhpcy5tb2RhbFN1Ym1pdCA9ICQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWwtc3VibWl0XScpO1xyXG4gICAgICAgIHRoaXMuYmluZEV2ZW50cygpO1xyXG4gICAgfVxyXG4gICAgYmluZEV2ZW50cygpe1xyXG4gICAgICAgIHRoaXMuYnV0dG9uLm9uKCdjbGljaycsIHRoaXMuc2V0VHJhbnNsYXRpb25Ub01vZGFsLmJpbmQodGhpcykpO1xyXG4gICAgICAgIHRoaXMuaW5wdXQub24oJ2lucHV0JywgdGhpcy5zZXRUcmFuc2xhdGlvblRvSnNvbi5iaW5kKHRoaXMpKTtcclxuICAgICAgICB0aGlzLm1vZGFsU3VibWl0Lm9uKCdjbGljaycsIHRoaXMuc2V0TW9kYWxUcmFuc2xhdGlvbnNUb0lucHV0cy5iaW5kKHRoaXMpKTtcclxuICAgICAgICB0aGlzLm1vZGFsLm9uKCdoaWRlLmJzLm1vZGFsJywgdGhpcy5tb2RhbFJlc2V0LmJpbmQodGhpcykpO1xyXG5cclxuICAgIH1cclxuICAgIHNldFRyYW5zbGF0aW9uVG9Nb2RhbCgpe1xyXG4gICAgICAgIGxldCBjdXJyZW50VGFyZ2V0ID0gJChldmVudC5jdXJyZW50VGFyZ2V0KSxcclxuICAgICAgICAgICAgdHlwZSA9IGN1cnJlbnRUYXJnZXRbMF0uYXR0cmlidXRlc1snZGF0YS10eXBlJ10udmFsdWUsXHJcbiAgICAgICAgICAgIHRpdGxlID0gY3VycmVudFRhcmdldFswXS5hdHRyaWJ1dGVzWydkYXRhLW1vZGFsLXRpdGxlJ10udmFsdWUsXHJcbiAgICAgICAgICAgIGZpZWxkID0gY3VycmVudFRhcmdldFswXS5hdHRyaWJ1dGVzWydkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb25zLWJ0biddLnZhbHVlLFxyXG4gICAgICAgICAgICBtb2RhbCA9ICQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWxdW2RhdGEtdHlwZT1cIicrdHlwZSsnXCJdJyksXHJcbiAgICAgICAgICAgIG1vZGFsRmllbGQgPSBtb2RhbFswXS5hdHRyaWJ1dGVzWydkYXRhLWZpZWxkJ10sXHJcbiAgICAgICAgICAgIG1vZGFsVGl0bGUgPSBtb2RhbC5maW5kKCdbZGF0YS1lbWFpbHN0eWxlLXRyYW5zbGF0aW9uLW1vZGFsLXRpdGxlXScpLFxyXG4gICAgICAgICAgICBjdXJyZW50SW5wdXQgPSB0aGlzLmNvbnRhaW5lci5maW5kKCdbZGF0YS1lbWFpbHN0eWxlLXRyYW5zbGF0aW9ucy1pbnB1dD1cIicrZmllbGQrJ1wiXScpLFxyXG4gICAgICAgICAgICBjdXJyZW50SnNvbiA9IHRoaXMuY29udGFpbmVyLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb25zLWpzb249XCInK2ZpZWxkKydcIl0nKSxcclxuICAgICAgICAgICAgY3VycmVudFZhbHVlID0gY3VycmVudElucHV0WzBdLnZhbHVlLFxyXG4gICAgICAgICAgICBjdXJyZW50SW5wdXRNb2RhbCA9IG1vZGFsLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWwtaW5wdXQ9XCInK3RoaXMuc3lzdGVtTGFuZ3VhZ2UrJ1wiXScpO1xyXG4gICAgICAgICAgICBcclxuICAgICAgICAgICAgbW9kYWxGaWVsZC52YWx1ZSA9IGZpZWxkO1xyXG4gICAgICAgICAgICBtb2RhbFRpdGxlWzBdLmlubmVyVGV4dCA9IHRpdGxlO1xyXG4gICAgICAgICAgICBpZiAodGhpcy5jaGVja0lmSnNvbihjdXJyZW50SnNvblswXS52YWx1ZSkpe1xyXG4gICAgICAgICAgICAgICAgbGV0IGpzb25WYWx1ZSA9IEpTT04ucGFyc2UoY3VycmVudEpzb25bMF0udmFsdWUpO1xyXG4gICAgICAgICAgICAgICAgT2JqZWN0LmVudHJpZXMoanNvblZhbHVlKS5mb3JFYWNoKChba2V5LCB2YWx1ZV0pID0+IHtcclxuICAgICAgICAgICAgICAgICAgICBsZXQgaW5wdXRFbGVtZW50ID0gbW9kYWwuZmluZCgnW2RhdGEtZW1haWxzdHlsZS10cmFuc2xhdGlvbi1tb2RhbC1pbnB1dD1cIicra2V5KydcIl0nKTtcclxuICAgICAgICAgICAgICAgICAgICBpZiAoaW5wdXRFbGVtZW50KSB7XHJcbiAgICAgICAgICAgICAgICAgICAgICAgIGlucHV0RWxlbWVudFswXS52YWx1ZSA9IHZhbHVlO1xyXG4gICAgICAgICAgICAgICAgICAgIH1cclxuICAgICAgICAgICAgICAgIH0pO1xyXG4gICAgICAgICAgICB9XHJcbiAgICAgICAgICAgIGN1cnJlbnRJbnB1dE1vZGFsWzBdLnZhbHVlID0gY3VycmVudFZhbHVlO1xyXG4gICAgfVxyXG4gICAgc2V0VHJhbnNsYXRpb25Ub0pzb24oKXtcclxuICAgICAgICBsZXQgY3VycmVudFRhcmdldCA9ICQoZXZlbnQuY3VycmVudFRhcmdldCksXHJcbiAgICAgICAgICAgIGZpZWxkID0gY3VycmVudFRhcmdldFswXS5hdHRyaWJ1dGVzWydkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb25zLWlucHV0J10udmFsdWUsXHJcbiAgICAgICAgICAgIGpzb24gPSAkKCdbZGF0YS1lbWFpbHN0eWxlLXRyYW5zbGF0aW9ucy1qc29uPVwiJytmaWVsZCsnXCJdJyksXHJcbiAgICAgICAgICAgIGpzb25WYWx1ZSA9IGpzb25bMF0udmFsdWUsXHJcbiAgICAgICAgICAgIGN1cnJlbnRWYWx1ZSA9IGN1cnJlbnRUYXJnZXRbMF0udmFsdWU7XHJcblxyXG4gICAgICAgICAgICBpZiAoanNvblZhbHVlID09IFwiXCIgfHwganNvblZhbHVlID09IFwibnVsbFwiKXtcclxuICAgICAgICAgICAgICAgIGpzb25WYWx1ZSA9IG5ldyBBcnJheTtcclxuICAgICAgICAgICAgfVxyXG4gICAgICAgICAgICBlbHNle1xyXG4gICAgICAgICAgICAgICAganNvblZhbHVlID0gSlNPTi5wYXJzZShqc29uVmFsdWUpO1xyXG4gICAgICAgICAgICB9XHJcbiAgICAgICAgXHJcbiAgICAgICAganNvblZhbHVlW3RoaXMuc3lzdGVtTGFuZ3VhZ2VdID0gdGhpcy5lc2NhcGVIVE1MKGN1cnJlbnRWYWx1ZSk7XHJcblxyXG4gICAgICAgIGxldCBuZXdKc29uID0gT2JqZWN0LmFzc2lnbih7fSxqc29uVmFsdWUpO1xyXG5cclxuICAgICAgICBqc29uWzBdLnZhbHVlID0gSlNPTi5zdHJpbmdpZnkobmV3SnNvbik7XHJcbiAgICB9XHJcblxyXG4gICAgc2V0TW9kYWxUcmFuc2xhdGlvbnNUb0lucHV0cygpe1xyXG4gICAgICAgIGxldCBjdXJyZW50VGFyZ2V0ID0gJChldmVudC5jdXJyZW50VGFyZ2V0KSxcclxuICAgICAgICAgICAgbW9kYWwgPSBjdXJyZW50VGFyZ2V0LmNsb3Nlc3QoJy5tb2RhbCcpLFxyXG4gICAgICAgICAgICBmaWVsZCA9IG1vZGFsWzBdLmF0dHJpYnV0ZXNbJ2RhdGEtZmllbGQnXS52YWx1ZSxcclxuICAgICAgICAgICAgY3VycmVudElucHV0ID0gdGhpcy5jb250YWluZXIuZmluZCgnW2RhdGEtZW1haWxzdHlsZS10cmFuc2xhdGlvbnMtaW5wdXQ9XCInK2ZpZWxkKydcIl0nKSxcclxuICAgICAgICAgICAgY3VycmVudEpzb24gPSB0aGlzLmNvbnRhaW5lci5maW5kKCdbZGF0YS1lbWFpbHN0eWxlLXRyYW5zbGF0aW9ucy1qc29uPVwiJytmaWVsZCsnXCJdJyksXHJcbiAgICAgICAgICAgIGpzb25WYWx1ZSA9IGN1cnJlbnRKc29uWzBdLnZhbHVlLFxyXG4gICAgICAgICAgICBtb2RhbElucHV0cyA9IG1vZGFsLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWwtaW5wdXRdJyksXHJcbiAgICAgICAgICAgIHRoYXQgPSB0aGlzO1xyXG5cclxuICAgICAgICBpZiAoanNvblZhbHVlID09IFwiXCIgfHwganNvblZhbHVlID09IFwibnVsbFwiKXtcclxuICAgICAgICAgICAganNvblZhbHVlID0gbmV3IEFycmF5O1xyXG4gICAgICAgIH0gICAgXHJcbiAgICAgICAgZWxzZXtcclxuICAgICAgICAgICAganNvblZhbHVlID0gSlNPTi5wYXJzZShqc29uVmFsdWUpO1xyXG4gICAgICAgIH1cclxuXHJcbiAgICAgICAgbW9kYWxJbnB1dHMuZWFjaChmdW5jdGlvbigpe1xyXG4gICAgICAgICAgICBsZXQgaW5wdXQgPSAkKHRoaXMpLFxyXG4gICAgICAgICAgICAgICAgbmFtZSA9IGlucHV0WzBdLmF0dHJpYnV0ZXNbJ2RhdGEtZW1haWxzdHlsZS10cmFuc2xhdGlvbi1tb2RhbC1pbnB1dCddLnZhbHVlLFxyXG4gICAgICAgICAgICAgICAgdmFsdWUgPSBpbnB1dFswXS52YWx1ZTtcclxuXHJcbiAgICAgICAgICAgIGpzb25WYWx1ZVtuYW1lXSA9IHRoYXQuZXNjYXBlSFRNTCh2YWx1ZSk7XHJcblxyXG4gICAgICAgICAgICBpZiAobmFtZSA9PSB0aGF0LnN5c3RlbUxhbmd1YWdlKXtcclxuICAgICAgICAgICAgICAgIGN1cnJlbnRJbnB1dFswXS52YWx1ZSA9IHZhbHVlO1xyXG4gICAgICAgICAgICB9XHJcbiAgICAgICAgICAgIFxyXG4gICAgICAgIH0pO1xyXG5cclxuICAgICAgICBsZXQganNvbiA9IE9iamVjdC5hc3NpZ24oe30sanNvblZhbHVlKTtcclxuICAgICAgICBjdXJyZW50SnNvblswXS52YWx1ZSA9IEpTT04uc3RyaW5naWZ5KGpzb24pO1xyXG4gICAgICAgIG1vZGFsLm1vZGFsKCdoaWRlJyk7XHJcbiAgICB9XHJcbiAgICBlc2NhcGVIVE1MKHRleHQpIHtcclxuICAgICAgICB2YXIgbWFwID0ge1xyXG4gICAgICAgICAgICAnPCc6ICcmbHQ7JyxcclxuICAgICAgICAgICAgJz4nOiAnJmd0OycsXHJcbiAgICAgICAgICAgICdcIic6ICcmcXVvdDsnLFxyXG4gICAgICAgICAgICBcIidcIjogJyYjMDM5OydcclxuICAgICAgICB9O1xyXG4gICAgICAgIHJldHVybiB0ZXh0LnJlcGxhY2UoL1s8PlwiJ10vZywgZnVuY3Rpb24obSkgeyByZXR1cm4gbWFwW21dOyB9KTsgIFxyXG4gICAgfVxyXG4gICAgY2hlY2tJZkpzb24oanNvbil7XHJcbiAgICAgICAgdHJ5IHtcclxuICAgICAgICAgICAgSlNPTi5wYXJzZShqc29uKTtcclxuICAgICAgICB9IGNhdGNoIChlKSB7XHJcbiAgICAgICAgICAgIHJldHVybiBmYWxzZTtcclxuICAgICAgICB9XHJcbiAgICAgICAgcmV0dXJuIHRydWU7XHJcbiAgICB9XHJcbiAgICBtb2RhbFJlc2V0KCl7XHJcbiAgICAgICAgdGhpcy5tb2RhbC5lYWNoKGZ1bmN0aW9uKCl7XHJcbiAgICAgICAgICAgICQodGhpcylbMF0uYXR0cmlidXRlc1snZGF0YS1maWVsZCddLnZhbHVlID0gJyc7XHJcbiAgICAgICAgICAgIGxldCBpbnB1dHMgPSAkKHRoaXMpLmZpbmQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb24tbW9kYWwtaW5wdXRdJyk7XHJcbiAgICAgICAgICAgIGlucHV0cy5lYWNoKGZ1bmN0aW9uKCl7XHJcbiAgICAgICAgICAgICAgICAkKHRoaXMpWzBdLnZhbHVlID0gJyc7XHJcbiAgICAgICAgICAgIH0pO1xyXG4gICAgICAgIH0pO1xyXG4gICAgfVxyXG59XHJcblxyXG5mdW5jdGlvbiBpbml0RGF0YVNlbGVjdG9ycygpIHtcclxuICAgICQoJ1tkYXRhLWVtYWlsc3R5bGUtdHJhbnNsYXRpb25zXScpLmVhY2goZnVuY3Rpb24oKXtcclxuICAgICAgICBuZXcgdHJhbnNsYXRpb25zKCQodGhpcykpO1xyXG4gICAgfSk7XHJcbn1cclxuXHJcbmNvbnN0IGluaXQgPSB7XHJcbiAgICBpbml0RGF0YVNlbGVjdG9ycyxcclxufTtcclxuXHJcbmV4cG9ydCBkZWZhdWx0IGluaXQ7IiwiaW1wb3J0IHRyYW5zbGF0aW9ucyBmcm9tICcuL2NvbXBvbmVudHMvdHJhbnNsYXRpb25zJztcclxuaW1wb3J0IHNldHRpbmdzRm9ybSBmcm9tICcuL2NvbXBvbmVudHMvc2V0dGluZ3MtZm9ybSc7XHJcbmltcG9ydCBwcmV2aWV3IGZyb20gJy4vY29tcG9uZW50cy9wcmV2aWV3JztcclxuXHJcbiQoZG9jdW1lbnQpLnJlYWR5KGZ1bmN0aW9uKCl7XHJcbiAgICB0cmFuc2xhdGlvbnMuaW5pdERhdGFTZWxlY3RvcnMoKTtcclxuICAgIHNldHRpbmdzRm9ybS5pbml0RGF0YVNlbGVjdG9ycygpO1xyXG4gICAgcHJldmlldy5pbml0RGF0YVNlbGVjdG9ycygpO1xyXG59KTsiXSwic291cmNlUm9vdCI6IiJ9