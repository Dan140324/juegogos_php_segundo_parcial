/**
 * Validación básica en el cliente para todos los formularios con data-validar.
 * No reemplaza la validación del backend (PHP), solo mejora la experiencia
 * de usuario evitando envíos con campos vacíos o inválidos.
 */
document.querySelectorAll('form[data-validar]').forEach(function (formulario) {
  formulario.addEventListener('submit', function (evento) {
    let valido = true;

    formulario.querySelectorAll('input, select, textarea').forEach(function (campo) {
      campo.classList.remove('campo-invalido');

      const esRequerido = campo.hasAttribute('required');
      const valor = campo.value.trim();

      if (esRequerido && valor === '') {
        valido = false;
        campo.classList.add('campo-invalido');
      }

      if (campo.type === 'email' && valor !== '') {
        const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!patronCorreo.test(valor)) {
          valido = false;
          campo.classList.add('campo-invalido');
        }
      }

      if (campo.hasAttribute('minlength') && valor !== '') {
        const minimo = parseInt(campo.getAttribute('minlength'), 10);
        if (valor.length < minimo) {
          valido = false;
          campo.classList.add('campo-invalido');
        }
      }

      if (campo.type === 'number' && valor !== '') {
        const numero = Number(valor);
        const min = campo.hasAttribute('min') ? Number(campo.getAttribute('min')) : null;
        if (isNaN(numero) || (min !== null && numero < min)) {
          valido = false;
          campo.classList.add('campo-invalido');
        }
      }
    });

    if (!valido) {
      evento.preventDefault();
      alert('Por favor completa correctamente todos los campos obligatorios.');
    }
  });
});
