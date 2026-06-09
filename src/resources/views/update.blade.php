<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} 詳細 - mogitate</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <h1 class="header-logo">mogitate</h1>
    </header>

    <main>
        <div class="breadcrumb">
            <a href="/products">商品一覧</a> ＞ {{ $product->name }}
        </div>

        <form action="/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data" class="detail-form">
            @csrf
            <div class="detail-container">

                <div class="detail-image">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    <input type="file" name="image">

                    @error('image')
                    <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="detail-info">
                    <div class="form-group">
                        <label>商品名</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}">
                        @error('name')
                        <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>値段</label>
                        <input type="text" name="price" value="{{ old('price', $product->price) }}">

                        @if ($errors->has('price'))
                        @foreach ($errors->get('price') as $message)
                        <p class="error-message">{{ $message }}</p>
                        @endforeach
                        @endif
                    </div>

                    <div class="form-group">
                        <label>季節</label>
                        <div class="season-inputs">
                            @foreach($seasons as $season)
                            <label>
                                <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                    {{ (is_array(old('seasons')) && in_array($season->id, old('seasons'))) || (empty(old('seasons')) && $product->seasons->contains($season->id)) ? 'checked' : '' }}>
                                {{ $season->name }}
                            </label>
                            @endforeach
                        </div>

                        @error('seasons')
                        <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="detail-description">
                <label>商品説明</label>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>

                @error('description')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-buttons">
                <a href="/products" class="back-btn">戻る</a>
                <button type="submit" class="save-btn">変更を保存</button>
            </div>
        </form>

        <form action="/products/{{ $product->id }}/delete" method="POST" class="delete-form">
            @csrf
            <button type="submit" class="delete-btn" onclick="return confirm('本当に削除しますか？')">
                <span class="trash-icon">🗑️</span>
            </button>
        </form>
    </main>
</body>

</html>