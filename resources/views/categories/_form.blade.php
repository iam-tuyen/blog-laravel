@csrf

<label for="name">Tên danh mục</label>
<input id="name" name="name" value="{{ old('name', $category->name) }}" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

<label for="description">Mô tả</label>
<textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
@error('description') <div class="error">{{ $message }}</div> @enderror

<div class="form-actions">
    <button class="btn" type="submit">Lưu</button>
    <a class="btn secondary" href="{{ route('categories.index') }}">Quay lại</a>
</div>
