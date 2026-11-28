/**
 * Cotizador: navegación por pasos, consulta de DNI/RUC y envío.
 */
(function () {
	'use strict';

	var config = window.motopartCotizador || {};

	if (!config.rest) {
		return;
	}

	var i18n = config.i18n || {};

	function texto(clave, alterno) {
		return i18n[clave] || alterno || '';
	}

	function soloDigitos(valor) {
		return String(valor || '').replace(/\D+/g, '');
	}

	function inicializar(form) {
		if (!form || form.dataset.iniciado === '1') {
			return;
		}

		form.dataset.iniciado = '1';

		var pasos = Array.prototype.slice.call(form.querySelectorAll('[data-step]'));
		var progreso = Array.prototype.slice.call(form.querySelectorAll('[data-progress]'));
		var alerta = form.querySelector('[data-cotizador-alert]');
		var exito = form.parentNode.querySelector('[data-cotizador-success]');
		var actual = 0;
		var enviando = false;

		if (!pasos.length) {
			return;
		}

		var selectModelo = form.querySelector('[name="modelo_id"]');
		var distrito = form.querySelector('[name="distrito"]');
		var tipoDocumento = form.querySelector('[name="documento_tipo"]');
		var numeroDocumento = form.querySelector('[name="documento"]');
		var nombre = form.querySelector('[name="nombre"]');
		var consultar = form.querySelector('[data-consultar]');
		var estadoDocumento = form.querySelector('[data-doc-status]');
		var botonEnviar = form.querySelector('[data-enviar]');

		function mostrarAlerta(mensaje) {
			if (!alerta) {
				return;
			}

			alerta.textContent = mensaje;
			alerta.hidden = false;
			alerta.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
		}

		function limpiarAlerta() {
			if (alerta) {
				alerta.hidden = true;
				alerta.textContent = '';
			}
		}

		function irA(indice, silencioso) {
			actual = Math.max(0, Math.min(pasos.length - 1, indice));

			pasos.forEach(function (paso, i) {
				paso.classList.toggle('is-active', i === actual);
			});

			progreso.forEach(function (item, i) {
				item.classList.toggle('is-active', i <= actual);
				if (i === actual) {
					item.setAttribute('aria-current', 'step');
				} else {
					item.removeAttribute('aria-current');
				}
			});

			if (silencioso) {
				return;
			}

			var primero = pasos[actual].querySelector('input:not([type="hidden"]):not([name="website"]), select, textarea');
			if (primero) {
				primero.focus({ preventScroll: true });
			}

			pasos[actual].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
		}

		function validarPaso(paso) {
			var campos = Array.prototype.slice.call(paso.querySelectorAll('input, select, textarea'));

			for (var i = 0; i < campos.length; i++) {
				var campo = campos[i];

				if (campo.disabled || campo.type === 'hidden' || campo.name === 'website') {
					continue;
				}

				if (!campo.checkValidity()) {
					campo.setAttribute('aria-invalid', 'true');
					campo.focus();
					mostrarAlerta(campo.validationMessage || texto('camposPendientes', 'Completa los campos marcados.'));
					return false;
				}

				campo.removeAttribute('aria-invalid');
			}

			return true;
		}

		function longitudDocumento() {
			return tipoDocumento && tipoDocumento.value === 'ruc' ? 11 : 8;
		}

		function ajustarDocumento() {
			if (!numeroDocumento) {
				return;
			}

			var largo = longitudDocumento();
			numeroDocumento.setAttribute('maxlength', String(largo));
			numeroDocumento.setAttribute('placeholder', largo === 11 ? '11 dígitos' : '8 dígitos');
			numeroDocumento.value = soloDigitos(numeroDocumento.value).slice(0, largo);

			if (estadoDocumento) {
				estadoDocumento.textContent = largo === 11 ? 'Ingresa el RUC de la empresa.' : 'Ingresa tu DNI.';
				estadoDocumento.className = 'cotizador__hint';
			}
		}

		function marcarVerificado(esRuc) {
			if (estadoDocumento) {
				estadoDocumento.textContent = esRuc ? texto('verificadoRuc', 'Datos verificados con SUNAT') : texto('verificado', 'Datos verificados');
				estadoDocumento.className = 'cotizador__hint is-ok';
			}

			if (nombre) {
				nombre.dataset.verificado = '1';
			}
		}

		function consultarDocumento() {
			if (!numeroDocumento || !consultar) {
				return;
			}

			var tipo = tipoDocumento ? tipoDocumento.value : 'dni';
			var numero = soloDigitos(numeroDocumento.value);
			var esperado = longitudDocumento();

			if (numero.length !== esperado) {
				if (estadoDocumento) {
					estadoDocumento.textContent = texto('documentoRequerido', 'Revisa el número de documento.');
					estadoDocumento.className = 'cotizador__hint is-error';
				}
				numeroDocumento.focus();
				return;
			}

			consultar.disabled = true;
			consultar.textContent = texto('consultando', 'Consultando…');

			if (estadoDocumento) {
				estadoDocumento.textContent = texto('consultando', 'Consultando…');
				estadoDocumento.className = 'cotizador__hint';
			}

			window.fetch(config.rest + 'documento', {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					tipo: tipo,
					numero: numero,
					nonce: config.nonceDocumento
				})
			})
				.then(function (respuesta) {
					return respuesta.json().then(function (cuerpo) {
						return { ok: respuesta.ok, cuerpo: cuerpo };
					});
				})
				.then(function (resultado) {
					var datos = resultado.cuerpo && resultado.cuerpo.data ? resultado.cuerpo.data : null;

					if (!resultado.ok || !datos) {
						var mensaje = resultado.cuerpo && resultado.cuerpo.message ? resultado.cuerpo.message : texto('noVerificado', 'No pudimos verificar el documento.');
						throw new Error(mensaje);
					}

					if (nombre) {
						nombre.value = datos.nombre || '';
					}

					if (distrito && !distrito.value && datos.distrito) {
						distrito.value = datos.distrito;
					}

					marcarVerificado(datos.tipo === 'ruc');
				})
				.catch(function (error) {
					if (estadoDocumento) {
						estadoDocumento.textContent = error.message || texto('noVerificado', 'No pudimos verificar el documento.');
						estadoDocumento.className = 'cotizador__hint is-error';
					}
				})
				.finally(function () {
					consultar.disabled = false;
					consultar.textContent = texto('consultar', 'Consultar');
				});
		}

		function datosFormulario() {
			return {
				nombre: nombre ? nombre.value.trim() : '',
				documento_tipo: tipoDocumento ? tipoDocumento.value : 'dni',
				documento: numeroDocumento ? soloDigitos(numeroDocumento.value) : '',
				email: form.querySelector('[name="email"]') ? form.querySelector('[name="email"]').value.trim() : '',
				telefono: form.querySelector('[name="telefono"]') ? form.querySelector('[name="telefono"]').value.trim() : '',
				distrito: distrito ? distrito.value.trim() : '',
				modelo_id: selectModelo ? parseInt(selectModelo.value, 10) || 0 : 0,
				urgencia: form.querySelector('[name="urgencia"]:checked') ? form.querySelector('[name="urgencia"]:checked').value : '',
				financiamiento: !!(form.querySelector('[name="financiamiento"]') && form.querySelector('[name="financiamiento"]').checked),
				horario: form.querySelector('[name="horario"]') ? form.querySelector('[name="horario"]').value : '',
				mensaje: form.querySelector('[name="mensaje"]') ? form.querySelector('[name="mensaje"]').value.trim() : '',
				origen: form.querySelector('[name="origen"]') ? form.querySelector('[name="origen"]').value : '',
				consent: !!(form.querySelector('[name="consent"]') && form.querySelector('[name="consent"]').checked),
				website: form.querySelector('[name="website"]') ? form.querySelector('[name="website"]').value : '',
				ts: form.querySelector('[name="ts"]') ? form.querySelector('[name="ts"]').value : '',
				nonce: config.nonceCotizacion
			};
		}

		function enviar() {
			if (enviando) {
				return;
			}

			limpiarAlerta();

			for (var i = 0; i < pasos.length; i++) {
				if (!validarPaso(pasos[i])) {
					irA(i);
					return;
				}
			}

			enviando = true;

			if (botonEnviar) {
				botonEnviar.disabled = true;
				botonEnviar.dataset.texto = botonEnviar.textContent;
				botonEnviar.textContent = texto('enviando', 'Enviando…');
			}

			window.fetch(config.rest + 'cotizacion', {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(datosFormulario())
			})
				.then(function (respuesta) {
					return respuesta.json().then(function (cuerpo) {
						return { ok: respuesta.ok, cuerpo: cuerpo };
					});
				})
				.then(function (resultado) {
					if (!resultado.ok || !resultado.cuerpo || !resultado.cuerpo.ok) {
						var mensaje = resultado.cuerpo && resultado.cuerpo.message ? resultado.cuerpo.message : texto('errorEnvio', 'No pudimos enviar la solicitud.');
						throw new Error(mensaje);
					}

					form.hidden = true;

					if (exito) {
						exito.hidden = false;

						var enlace = exito.querySelector('[data-success-whatsapp]');
						if (enlace && resultado.cuerpo.whatsapp) {
							enlace.href = resultado.cuerpo.whatsapp;
						}

						var mensajeExito = exito.querySelector('[data-success-text]');
						if (mensajeExito && resultado.cuerpo.mensaje) {
							mensajeExito.textContent = resultado.cuerpo.mensaje;
						}

						exito.focus();
					}

					if (typeof window.gtag === 'function') {
						window.gtag('event', 'enviar_cotizacion', {
							modelo: selectModelo ? selectModelo.options[selectModelo.selectedIndex].text : '',
							urgencia: datosFormulario().urgencia
						});
					}
				})
				.catch(function (error) {
					mostrarAlerta(error.message || texto('errorRed', 'Revisa tu conexión.'));
				})
				.finally(function () {
					enviando = false;

					if (botonEnviar) {
						botonEnviar.disabled = false;
						botonEnviar.textContent = botonEnviar.dataset.texto || texto('enviar', 'Enviar cotización');
					}
				});
		}

		form.addEventListener('click', function (evento) {
			var siguiente = evento.target.closest('[data-siguiente]');
			var atras = evento.target.closest('[data-atras]');

			if (siguiente) {
				evento.preventDefault();
				limpiarAlerta();
				if (validarPaso(pasos[actual])) {
					irA(actual + 1);
				}
			}

			if (atras) {
				evento.preventDefault();
				irA(actual - 1);
			}
		});

		form.addEventListener('submit', function (evento) {
			evento.preventDefault();
			enviar();
		});

		if (consultar) {
			consultar.addEventListener('click', consultarDocumento);
		}

		if (numeroDocumento) {
			numeroDocumento.addEventListener('input', function () {
				numeroDocumento.value = soloDigitos(numeroDocumento.value).slice(0, longitudDocumento());
				if (nombre) {
					delete nombre.dataset.verificado;
				}
			});

			numeroDocumento.addEventListener('keydown', function (evento) {
				if (evento.key === 'Enter') {
					evento.preventDefault();
					consultarDocumento();
				}
			});
		}

		if (tipoDocumento) {
			tipoDocumento.addEventListener('change', ajustarDocumento);
			ajustarDocumento();
		}

		if (nombre) {
			nombre.addEventListener('input', function () {
				if (nombre.dataset.verificado) {
					delete nombre.dataset.verificado;
					if (estadoDocumento) {
						estadoDocumento.textContent = '';
						estadoDocumento.className = 'cotizador__hint';
					}
				}
			});
		}

		irA(0, true);
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-cotizador]'), inicializar);

	window.motopartCotizadorInit = function () {
		Array.prototype.forEach.call(document.querySelectorAll('[data-cotizador]:not([data-iniciado])'), inicializar);
	};
})();
