import $ from 'jquery';
import * as bootstrap from 'bootstrap';

window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

// ---------- Проверка форм на лету (HTML5 Constraint Validation + Bootstrap) ----------

// Текст ошибки в зависимости от того, какое правило нарушено
function messageFor(field) {
    const v = field.validity;
    const label = $(`label[for="${field.id}"]`).text().trim();

    if (v.customError) return field.validationMessage;
    if (v.valueMissing) return field.type === 'file' ? 'Выберите файл изображения.' : 'Заполните это поле.';
    if (v.badInput) return 'Введите корректное значение.';
    if (v.rangeUnderflow) return `Значение поля «${label}» не может быть меньше ${field.min}.`;
    if (v.rangeOverflow) {
        return field.type === 'date'
            ? 'Дата не может быть позже сегодняшней.'
            : `Значение поля «${label}» не может быть больше ${field.max}.`;
    }
    if (v.tooLong) return `Не больше ${field.maxLength} символов.`;
    return 'Проверьте значение.';
}

// Файл: формат и размер проверяем сразу после выбора
function checkFile(field) {
    field.setCustomValidity('');
    const file = field.files[0];
    if (!file) return;

    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
        field.setCustomValidity('Допустимые форматы: PNG, JPG, WEBP.');
    } else if (file.size > 2 * 1024 * 1024) {
        field.setCustomValidity('Файл не должен быть больше 2 МБ.');
    }
}

// Проверяет одно поле и показывает результат (true, если поле верное)
function validateField(field) {
    const $field = $(field);

    if (field.type === 'file') checkFile(field);

    const empty = field.type === 'file' ? field.files.length === 0 : field.value === '';

    // Необязательное пустое поле (описание) не подсвечиваем
    if (empty && !field.required) {
        $field.removeClass('is-valid is-invalid');
        return true;
    }

    if (field.checkValidity()) {
        $field.removeClass('is-invalid').addClass('is-valid');
        return true;
    }

    $field.removeClass('is-valid').addClass('is-invalid');
    $field.nextAll('.invalid-feedback').first().text(messageFor(field));
    return false;
}

$(function () {
    $('form.needs-validation').each(function () {
        const $form = $(this);
        const $fields = $form.find('input, textarea').not('[type="hidden"]');

        // Поле проверяется, когда пользователь из него ушёл (или выбрал файл / дату)
        $fields.on('focusout change', function () {
            $(this).data('touched', true);
            validateField(this);
        });

        // Дальше проверяем при каждом изменении, чтобы ошибка пропадала сразу
        $fields.on('input', function () {
            if ($(this).data('touched')) validateField(this);
        });

        // При отправке проверяем всё и ставим курсор на первое неверное поле
        $form.on('submit', function (e) {
            let firstInvalid = null;

            $fields.each(function () {
                $(this).data('touched', true);
                if (!validateField(this) && !firstInvalid) firstInvalid = this;
            });

            if (firstInvalid) {
                e.preventDefault();
                e.stopPropagation();
                firstInvalid.focus();
            }
        });
    });

    // ---------- Модальное окно со списком объектов (есть только на главной) ----------
    const modalEl = document.getElementById('detailsModal');
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    const $links = $('.card__more');
    let current = 0;
    let requestId = 0;

    // Загружаем содержимое окна из действия show контроллера
    function load(index) {
        const total = $links.length;
        current = (index + total) % total;
        const id = ++requestId;

        $('#modalCounter').text(`${current + 1} / ${total}`);
        $('#modalBody').html('<div class="text-center py-5"><div class="spinner-border" role="status"></div></div>');

        $.get($links.eq(current).attr('href'))
            .done((html) => { if (id === requestId) $('#modalBody').html(html); })
            .fail(() => {
                if (id === requestId) {
                    $('#modalBody').html('<div class="alert alert-danger mb-0">Не удалось загрузить данные.</div>');
                }
            });
    }

    $links.on('click', function (e) {
        e.preventDefault();
        load($links.index(this));
        modal.show();
    });

    $('#modalPrev').on('click', () => load(current - 1));
    $('#modalNext').on('click', () => load(current + 1));

    $(document).on('keydown', function (e) {
        if (!$(modalEl).hasClass('show')) return;
        if (e.key === 'ArrowRight') load(current + 1);
        if (e.key === 'ArrowLeft') load(current - 1);
    });
});