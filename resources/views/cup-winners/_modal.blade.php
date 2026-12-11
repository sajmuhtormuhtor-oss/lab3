{{-- Модальное окно «Подробнее»: содержимое подгружается из действия show --}}
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Подробнее</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <span class="me-auto text-secondary" id="modalCounter"></span>
                <button type="button" class="btn btn-outline-secondary" id="modalPrev">&larr;</button>
                <button type="button" class="btn btn-outline-secondary" id="modalNext">&rarr;</button>
                <button type="button" class="btn btn-accent" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>