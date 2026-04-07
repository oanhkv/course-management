<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-medium">Tên khóa học <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $course->name ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-medium">Giá (VNĐ) <span class="text-danger">*</span></label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $course->price ?? '') }}" step="1000" min="0" required>
    </div>

    <div class="col-12">
        <label class="form-label fw-medium">Mô tả</label>
        <textarea name="description" class="form-control" rows="5">{{ old('description', $course->description ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Ảnh khóa học</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(isset($course) && $course->image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $course->image) }}" width="200" class="rounded" alt="">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label fw-medium">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="draft" {{ old('status', $course->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $course->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>
</div>