<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品削除 - coachtech もぎたて</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="header">
        <div class="header-inner">
            <h1 class="header-logo">mogitate</h1>
        </div>
    </header>

    <main class="main-content">
        <div class="detail-container">
            <h2 class="page-title">商品を削除しますか？</h2>

            <div class="product-info-summary" style="margin-bottom: 30px; text-align: left;">
                <p>一度削除すると、この商品のデータは元に戻せません。</p>
                <div style="margin-top: 20px; padding: 15px; border: 1px solid #ddd; background-color: #f9f9f9; width: fit-content;">
                    <p><strong>商品名：</strong> {{ $product->name }}</p>
                    <p><strong>値段：</strong> ¥{{ number_format($product->price) }}</p>
                </div>
            </div>

            <form action="/products/{{ $product->id }}/delete" method="POST">
                @csrf
                <div class="form-buttons" style="display: flex; gap: 20px; justify-content: flex-start;">

                    <a href="/products/detail/{{ $product->id }}" class="back-btn" style="text-decoration: none; padding: 10px 20px; background: #ddd; color: #333;">戻る</a>

                    <button type="submit" class="delete-submit-btn" style="background-color: #ff4d4d; color: white; padding: 10px 30px; border: none; cursor: pointer;">
                        削除を実行
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>