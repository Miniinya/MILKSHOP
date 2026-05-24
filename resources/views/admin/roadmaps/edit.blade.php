@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Sửa lộ trình #{{ $roadmap->id }}</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.roadmaps.update', $roadmap) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Tiêu đề</label>
                        <input class="form-control" name="title" value="{{ old('title', $roadmap->title) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-control" name="is_active">
                            <option value="1" @selected(old('is_active', $roadmap->is_active ? '1' : '0') === '1')>Hoạt động</option>
                            <option value="0" @selected(old('is_active', $roadmap->is_active ? '1' : '0') === '0')>Tạm ngưng</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mô tả tổng quan</label>
                        <textarea class="form-control" rows="3" name="summary">{{ old('summary', $roadmap->summary) }}</textarea>
                    </div>
                </div>
                <hr>
                <div id="stepRows"></div>
                <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="addStepRow">Thêm bước</button>
                <div>
                    <button class="btn btn-primary">Cập nhật</button>
                    <a href="{{ route('admin.roadmaps.index') }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection

    @php
    $initialSteps = old('steps', $roadmap->steps->map(function ($step) {
        return [
            'title' => $step->title,
            'description' => $step->description,
            'product_id' => $step->product_id,
        ];
    })->values()->all());
    @endphp
    @push('scripts')
<script>
    (function () {
        const stepRows = document.getElementById('stepRows');
        const addStepBtn = document.getElementById('addStepRow');
        const products = @json($products);
        const initialSteps = @json($initialSteps);

        function productOptions(selected) {
            return ['<option value="">-- Khong chon --</option>']
                .concat(products.map(function (product) {
                    const isSelected = Number(selected) === Number(product.id) ? 'selected' : '';
                    return `<option value="${product.id}" ${isSelected}>${product.name}</option>`;
                }))
                .join('');
        }

        function addStepRow(step = {}) {
            const index = stepRows.children.length;
            const row = document.createElement('div');
            row.className = 'card card-body mb-2';
            row.innerHTML = `
                <div class="row g-2">
                    <div class="col-md-4">
                        <input class="form-control" name="steps[${index}][title]" placeholder="Tieu de buoc" value="${step.title ?? ''}">
                    </div>
                    <div class="col-md-5">
                        <input class="form-control" name="steps[${index}][description]" placeholder="Mo ta buoc" value="${step.description ?? ''}">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="steps[${index}][product_id]">
                            ${productOptions(step.product_id)}
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-step">x</button>
                    </div>
                </div>
            `;
            stepRows.appendChild(row);
        }

        stepRows.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-step')) {
                event.target.closest('.card').remove();
            }
        });

        addStepBtn.addEventListener('click', function () {
            addStepRow();
        });

        if (Array.isArray(initialSteps) && initialSteps.length > 0) {
            initialSteps.forEach(addStepRow);
        } else {
            addStepRow();
        }
    })();
</script>
@endpush
