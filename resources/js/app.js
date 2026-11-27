import $ from 'jquery';
import * as bootstrap from 'bootstrap';

window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

$(function () {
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

    // Клик по «Подробнее»: окно вместо перехода на страницу
    $links.on('click', function (e) {
        e.preventDefault();
        load($links.index(this));
        modal.show();
    });

    $('#modalPrev').on('click', () => load(current - 1));
    $('#modalNext').on('click', () => load(current + 1));

    // Стрелки на клавиатуре, пока окно открыто
    $(document).on('keydown', function (e) {
        if (!$(modalEl).hasClass('show')) return;
        if (e.key === 'ArrowRight') load(current + 1);
        if (e.key === 'ArrowLeft') load(current - 1);
    });
});