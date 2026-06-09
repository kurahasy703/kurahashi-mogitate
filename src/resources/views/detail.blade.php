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

    <main class="registration-main">
        <h2 class="page-title">商品詳細</h2>

        <form action="/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="detail-container">
                <div class="detail-image-section">
                    <div class="image-upload-area">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="form-group image-file-group">
                        <input type="file" name="image" class="image-file-input">
                    </div>
                </div>

                <div class="detail-info-section">
                    <div class="form-group">
                        <label class="form-label">商品名</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input-field">
                    </div>

                    <div class="form-group">
                        <label class="form-label">値段</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="input-field">
                    </div>

                    <div class="form-group">
                        <label class="form-label">季節</label>
                        <div class="season-inputs">
                            @foreach($seasons as $season)
                            <label class="season-label">
                                <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                    {{ in_array($season->id, old('seasons', $product->seasons->pluck('id')->toArray())) ? 'checked' : '' }}>
                                {{ $season->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail-description-section">
                <div class="form-group">
                    <label class="form-label">商品説明</label>
                    <textarea name="description" class="textarea-field">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="form-buttons">

                <a href="/products" class="back-btn">
                    戻る
                </a>

                <button type="submit" class="save-btn">
                    変更を保存
                </button>

                <form action="/products/{{ $product->id }}/delete"
                    method="POST"
                    class="delete-form">
                    @csrf
                    <button type="submit"
                        class="delete-btn"
                        onclick="return confirm('本当に削除しますか？')">
                        🗑️
                    </button>
                </form>

            </div>
    </main>