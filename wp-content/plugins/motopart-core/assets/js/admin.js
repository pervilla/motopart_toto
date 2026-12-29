(function ($) {
	'use strict';

	function mediaLibraryType(mime) {
		if ('video' === mime) {
			return 'video';
		}
		if ('application/pdf' === mime) {
			return 'application';
		}
		return 'image';
	}

	$(function () {
		$(document).on('click', '.motopart-media__select', function (event) {
			event.preventDefault();

			var wrap = $(this).closest('.motopart-media');
			var input = wrap.find('.motopart-media__input');
			var preview = wrap.find('.motopart-media-preview');
			var remove = wrap.find('.motopart-media__remove');
			var mime = wrap.data('mime') || 'image';

			var frame = wp.media({
				title: 'Seleccionar archivo',
				button: { text: 'Usar este archivo' },
				multiple: false,
				library: { type: mediaLibraryType(mime) }
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();

				input.val(attachment.id);
				preview.removeAttr('hidden');
				remove.removeAttr('hidden');

				if ('image' === mime) {
					var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
					preview.html('<img src="' + url + '" class="motopart-media-preview__img" alt="" />');
				} else {
					preview.html('<span class="motopart-media-preview__file">' + attachment.filename + '</span>');
				}
			});

			frame.open();
		});

		$(document).on('click', '.motopart-media__remove', function (event) {
			event.preventDefault();

			var wrap = $(this).closest('.motopart-media');
			wrap.find('.motopart-media__input').val('');
			wrap.find('.motopart-media-preview').attr('hidden', true).empty();
			$(this).attr('hidden', true);
		});

		$(document).on('click', '.motopart-gallery__select', function (event) {
			event.preventDefault();

			var wrap = $(this).closest('.motopart-gallery');
			var input = wrap.find('.motopart-gallery__input');
			var preview = wrap.find('.motopart-gallery-preview');
			var current = input.val() ? input.val().split(',') : [];

			var frame = wp.media({
				title: 'Seleccionar imágenes',
				button: { text: 'Usar estas imágenes' },
				multiple: 'add',
				library: { type: 'image' }
			});

			frame.on('open', function () {
				var selection = frame.state().get('selection');
				current.forEach(function (id) {
					var attachment = wp.media.attachment(id);
					attachment.fetch();
					selection.add(attachment);
				});
			});

			frame.on('select', function () {
				var selection = frame.state().get('selection');
				var ids = [];
				var html = '';

				selection.each(function (attachment) {
					var data = attachment.toJSON();
					var url = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
					ids.push(data.id);
					html += '<span class="motopart-gallery__item" data-id="' + data.id + '"><img src="' + url + '" alt="" /></span>';
				});

				input.val(ids.join(','));
				preview.html(html);
			});

			frame.open();
		});

		$(document).on('click', '.motopart-gallery__clear', function (event) {
			event.preventDefault();

			var wrap = $(this).closest('.motopart-gallery');
			wrap.find('.motopart-gallery__input').val('');
			wrap.find('.motopart-gallery-preview').empty();
		});

		function specsRowHtml() {
			return '<div class="motopart-repeater__row motopart-specs__row">' +
				'<input type="text" name="motopart[especificaciones][label][]" value="" placeholder="Nombre" />' +
				'<input type="text" name="motopart[especificaciones][value][]" value="" placeholder="Valor" />' +
				'<button type="button" class="button-link motopart-repeater__remove">Quitar</button>' +
				'</div>';
		}

		function colorsRowHtml() {
			return '<div class="motopart-repeater__row motopart-colors__row">' +
				'<input type="text" class="motopart-color__name" name="motopart[colores][name][]" value="" placeholder="Color" />' +
				'<input type="color" class="motopart-color__hex" name="motopart[colores][hex][]" value="#e60012" />' +
				'<div class="motopart-media motopart-color__media" data-mime="image">' +
					'<input type="hidden" class="motopart-media__input" name="motopart[colores][image][]" value="" />' +
					'<div class="motopart-media-preview" hidden></div>' +
					'<button type="button" class="button motopart-media__select">Imagen</button> ' +
					'<button type="button" class="button-link motopart-media__remove" hidden>Quitar</button>' +
				'</div>' +
				'<button type="button" class="button-link motopart-repeater__remove">Eliminar</button>' +
				'</div>';
		}

		$(document).on('click', '.motopart-repeater__add', function (event) {
			event.preventDefault();

			var type = $(this).data('repeater-add');
			var wrap = $(this).closest('.motopart-repeater');
			var html = 'colors' === type ? colorsRowHtml() : specsRowHtml();

			wrap.find('.motopart-repeater__rows').append(html);
		});

		$(document).on('click', '.motopart-repeater__remove', function (event) {
			event.preventDefault();

			var row = $(this).closest('.motopart-repeater__row');
			var wrap = row.closest('.motopart-repeater');

			row.remove();

			if (!wrap.find('.motopart-repeater__row').length && 'specs' === wrap.data('repeater')) {
				wrap.find('.motopart-repeater__rows').append(specsRowHtml());
			}
		});

		// Panel Catálogo Yamaha: seleccionar todos y estado de carga.
		$(document).on('change', '[data-check-all]', function () {
			var group = $(this).data('check-all');
			$('input[data-group="' + group + '"]').prop('checked', this.checked);
		});

		$(document).on('submit', 'form.motopart-yamaha-form', function (event) {
			var form = $(this);
			var confirmText = form.data('confirm');

			if (confirmText && !window.confirm(confirmText)) {
				event.preventDefault();
				return;
			}

			var button = form.find('button[type="submit"]');

			if (button.length && button.data('loading-text')) {
				button.prop('disabled', true).text(button.data('loading-text'));
			}
		});
	});
})(jQuery);
