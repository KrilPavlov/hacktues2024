<div class="card card-bordered">
    <div class="card-body">
        <div class="table-responsive">
            <div id="loading_spinner" style="display: none;">Зареждане...</div>

            <table id="top_products" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" data-load-route="{{ route('data.statistics.top_products') }}">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <th>Продукт</th>
                        <th>Поръчки</th>
                        <th>Количество</th>
                        <th>Сума</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<div class="text-muted fs-7 mt-2">*В статистиката влизат само поръчки със статус "Доставена"</div>