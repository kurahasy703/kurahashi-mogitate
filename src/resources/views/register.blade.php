<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品登録 - もぎたて</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <h1>mogitate</h1>
    </header>

    <main class="registration-main">

        <h2 class="page-title">商品登録</h2>

        <form action="/products/register"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label class="form-label">
                    商品名 <span class="required">必須</span>
                </label>

                <input type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="input-field">

                @error('name')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    値段 <span class="required">必須</span>
                </label>

                <input type="text"
                    name="price"
                    value="{{ old('price') }}"
                    class="input-field">

                @error('price')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">商品画像 <span class="required">必須</span></label>

                <div id="image-preview-container" style="margin-bottom: 10px;">
                    <img id="preview" src="" alt="プレビュー" style="display:none; max-width:200px; height:auto; border: 1px solid #ccc;">
                    @error('image')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <input type="file" name="image" id="image-input" onchange="previewImage(this)">

            </div>
            <div class="form-group">
                <label class="form-label">
                    季節 <span class="required">必須</span>
                    <span class="sub-label">複数選択可</span>
                </label>

                <div class="season-inputs">
                    @foreach($seasons as $season)
                    <label class="season-label">
                        <input type="checkbox"
                            name="seasons[]"
                            value="{{ $season->id }}"
                            {{ is_array(old('seasons')) && in_array($season->id, old('seasons')) ? 'checked' : '' }}>
                        {{ $season->name }}
                    </label>
                    @endforeach
                </div>

                @error('seasons')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    商品説明 <span class="required">必須</span>
                </label>

                <textarea name="description"
                    class="textarea-field">{{ old('description') }}</textarea>

                @error('description')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-buttons">
                <a href="/products" class="back-btn">戻る</a>
                <button type="submit" class="save-btn">登録</button>
            </div>

        </form>

    </main>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = "";
                preview.style.display = 'none';
            }
        }
    </script>
</body>

</html>