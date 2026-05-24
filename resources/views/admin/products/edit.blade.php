@extends('admin.layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Sản phẩm #{{ $product->id }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Thương hiệu</label>
                        <select name="brand_id" class="form-control">
                            <option value="">-- Không chọn --</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === (int) $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Loại</label>
                        <select name="type" id="productType" class="form-control" required>
                            <option value="single" @selected(old('type', $product->type) === 'single')>Sữa lẻ</option>
                            <option value="combo" @selected(old('type', $product->type) === 'combo')>Combo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="is_active" class="form-control">
                            <option value="1" @selected(old('is_active', $product->is_active ? '1' : '0') === '1')>Đang bán</option>
                            <option value="0" @selected(old('is_active', $product->is_active ? '1' : '0') === '0')>Tạm ẩn</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Thông tin dinh dưỡng</label>
                        <textarea name="nutrition_info" class="form-control" rows="3">{{ old('nutrition_info', $product->nutrition_info) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hướng dẫn sử dụng</label>
                        <textarea name="usage_guide" class="form-control" rows="3">{{ old('usage_guide', $product->usage_guide) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Chống chỉ định</label>
                        <textarea name="contraindications" class="form-control" rows="3">{{ old('contraindications', $product->contraindications) }}</textarea>
                    </div>
                    @php
                        $selectedTagIds = collect(old('tag_ids', $product->tags->pluck('id')->all()))
                            ->map(fn ($id) => (int) $id)
                            ->all();
                    @endphp
                    <div class="col-md-4">
                        <label class="form-label">Độ tuổi</label>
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
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giá sale</label>
                        <input type="number" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ảnh sản phẩm (chọn nhiều ảnh)</label>
                        @if(is_array($product->gallery_images) && count($product->gallery_images))
                            <div class="mb-2">
                                <div class="small text-muted mb-2">Gallery hiện tại</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($product->gallery_images as $galleryImage)
                                        <img src="{{ asset('storage/'.$galleryImage) }}" width="110" class="img-thumbnail">
                                    @endforeach
                                </div>
                            </div>
                        @elseif($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$product->image) }}" width="120" class="img-thumbnail">
                            </div>
                        @endif

                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="replaceImages" name="replace_images">
                                    <label class="form-check-label" for="replaceImages">Ghi đè gallery cũ</label>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Ảnh đầu tiên được dùng làm ảnh đại diện.</small>
                    </div>
                </div>

                <hr>
                <div id="comboSection" style="display:none;">
                    <h5>Thành phần combo</h5>
                    <div id="comboRows"></div>
                    <button class="btn btn-outline-primary btn-sm" type="button" id="addComboRow">Thêm dòng</button>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Cập nhật</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@php
    $initialComboItems = old(
        'combo_items',
        $product->comboItems->map(function ($item) {
            return [
                'product_id' => $item->item_product_id,
                'quantity' => $item->quantity,
            ];
        })->values()->toArray()
    );
@endphp

@push('scripts')
    <script>
        (function () {
            const typeSelect = document.getElementById('productType');
            const comboSection = document.getElementById('comboSection');
            const comboRows = document.getElementById('comboRows');
            const addButton = document.getElementById('addComboRow');
            const singleProducts = @json($singleProducts);
            const initialItems = @json($initialComboItems);

            function optionHtml(selectedValue) {
                return singleProducts.map(product => {
                    const selected = Number(selectedValue) === Number(product.id) ? 'selected' : '';
                    return `<option value="${product.id}" ${selected}>${product.name}</option>`;
                }).join('');
            }

            function addRow(item = null) {
                const index = comboRows.children.length;
                const row = document.createElement('div');
                row.className = 'row g-2 mb-2';
                row.innerHTML = `
                    <div class="col-md-8">
                        <select class="form-control" name="combo_items[${index}][product_id]">
                            <option value="">-- Chon san pham --</option>
                            ${optionHtml(item?.product_id)}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" min="1" class="form-control" name="combo_items[${index}][quantity]" value="${item?.quantity ?? 1}" />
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

            addButton.addEventListener('click', () => addRow());

            function toggleComboSection() {
                const isCombo = typeSelect.value === 'combo';
                comboSection.style.display = isCombo ? 'block' : 'none';
                if (isCombo && comboRows.children.length === 0) {
                    if (initialItems.length) {
                        initialItems.forEach(item => addRow(item));
                    } else {
                        addRow();
                    }
                }
            }

            typeSelect.addEventListener('change', toggleComboSection);
            toggleComboSection();
        })();
    </script>
@endpush
