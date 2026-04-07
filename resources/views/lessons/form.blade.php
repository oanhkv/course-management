<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-medium">Tiêu đề bài học <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" 
               value="{{ old('title', $lesson->title ?? '') }}" required>
    </div>
    
    <div class="col-md-4">
        <label class="form-label fw-medium">Thứ tự <span class="text-danger">*</span></label>
        <input type="number" name="order" class="form-control" 
               value="{{ old('order', $lesson->order ?? 1) }}" min="0" required>
    </div>

    <div class="col-12">
        <label class="form-label fw-medium">Nội dung bài học <span class="text-danger">*</span></label>
        <textarea name="content" class="form-control" rows="6" required>{{ old('content', $lesson->content ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-medium">Video URL (YouTube, Vimeo...)</label>
        <input type="url" name="video_url" class="form-control" 
               value="{{ old('video_url', $lesson->video_url ?? '') }}" 
               placeholder="https://www.youtube.com/watch?v=...">
    </div>
</div>