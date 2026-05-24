@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Thêm sản phẩm</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Thương hiệu</label>
                        <select name="brand_id" class="form-control">
                            <option value="">-- Không chọn --</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected((int) old('brand_id') === (int) $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Loại</label>
                        <select name="type" id="productType" class="form-control" required>
                            <option value="single" @selected(old('type') === 'single')>Sữa lẻ</option>
                            <option value="combo" @selected(old('type') === 'combo')>Combo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="is_active" class="form-control">
                            <option value="1" @selected(old('is_active', '1') === '1')>Đang bán</option>
                            <option value="0" @selected(old('is_active') === '0')>Tạm ẩn</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Thông tin dinh dưỡng</label>
                        <textarea name="nutrition_info" class="form-control" rows="3">{{ old('nutrition_info') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hướng dẫn sử dụng</label>
                        <textarea name="usage_guide" class="form-control" rows="3">{{ old('usage_guide') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Chống chỉ định</label>
                        <textarea name="contraindications" class="form-control" rows="3">{{ old('contraindications') }}</textarea>
                    </div>
                    @php $selectedTagIds = collect(old('tag_ids', []))->map(fn ($id) => (int) $id)->all(); @endphp
                    <div class="col-md-4">
                        <label class="form-label">Độ tuối</label>
                        <select class="form-control" name="tag_ids[]" multiple size="5">
                            @foreach($ageTags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array((int) $tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nhu cầu</label>
                        <select class="form-control" name="tag_ids[]" multiple size="5">
                            @foreach($needTags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array((int) $tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Dạng sữa</label>
                        <select class="form-control" name="tag_ids[]" multiple size="5">
                            @foreach($formTags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array((int) $tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giá gốc</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giá sale</label>
                        <input type="number" name="sale_price" class="form-control" value="{{ old('sale_price') }}" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', 1) }}" min="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ảnh sản phẩm (chọn nhiều ảnh)</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">Ảnh đầu tiên được dùng làm ảnh đại diện.</small>
                    </div>
                </div>

                <hr>
                <div id="comboSection" style="display:none;">
                    <h5>Thành phần combo</h5>
                    <p class="text-muted">Chọn các sản phẩm sữa lẻ và số lượng cho combo.</p>
                    <div id="comboRows"></div>
                    <button class="btn btn-outline-primary btn-sm" type="button" id="addComboRow">Thêm dòng</button>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Lưu sản phẩm</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const typeSelect = document.getElementById('productType');
            const comboSection = document.getElementById('comboSection');
            const comboRows = document.getElementById('comboRows');
            const addButton = document.getElementById('addComboRow');
            const singleProducts = @json($singleProducts);

            function optionHtml() {
                return singleProducts.map(product => `<option value="${product.id}">${product.name}</option>`).join('');
            }

            function addRow() {
                const index = comboRows.children.length;
                const row = document.createElement('div');
                row.className = 'row g-2 mb-2';
                row.innerHTML = `
                    <div class="col-md-8">
                        <select class="form-control" name="combo_items[${index}][product_id]">
                            <option value="">-- Chon san pham --</option>
                            ${optionHtml()}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" min="1" class="form-control" name="combo_items[${index}][quantity]" value="1" />
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-row">x</button>
                    </div>
                `;
                comboRows.appendChild(row);
            }

            comboRows.addEventListener('click', function (event) {
                if (event.target.classList.contains('remove-row')) {
                    event.target.closest('.row').remove();
                }
            });

            addButton.addEventListener('click', addRow);

            typeSelect.addEventListener('change', function () {
                const isCombo = this.value === 'combo';
                comboSection.style.display = isCombo ? 'block' : 'none';
                if (isCombo && comboRows.children.length === 0) {
                    addRow();
                }
            });

            if (typeSelect.value === 'combo') {
                comboSection.style.display = 'block';
                if (comboRows.children.length === 0) {
                    addRow();
                }
            }
        })();
    </script>
@endpush
