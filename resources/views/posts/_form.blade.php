@csrf

<label for="title">Tiêu đề</label>
<input id="title" name="title" value="{{ old('title', $post->title) }}" required>
@error('title') <div class="error">{{ $message }}</div> @enderror

<label for="category_id">Danh mục</label>
<select id="category_id" name="category_id" required>
    <option value="">-- Chọn danh mục --</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id') <div class="error">{{ $message }}</div> @enderror

<label for="summary">Tóm tắt</label>
<input id="summary" name="summary" value="{{ old('summary', $post->summary) }}">
@error('summary') <div class="error">{{ $message }}</div> @enderror

<label for="content">Nội dung</label>
<textarea id="content" name="content" required>{{ old('content', $post->content) }}</textarea>
@error('content') <div class="error">{{ $message }}</div> @enderror

<label for="status">Trạng thái</label>
<select id="status" name="status" required>
    <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Bản nháp</option>
    <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Đã xuất bản</option>
</select>
@error('status') <div class="error">{{ $message }}</div> @enderror

<div class="form-actions">
    <button class="btn" type="submit">Lưu</button>
    <a class="btn secondary" href="{{ route('posts.index') }}">Quay lại</a>
</div>
