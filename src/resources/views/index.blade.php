<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧 - もぎたて</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <h1>mogitate</h1>
    </header>
    <main>
        <h2>商品一覧</h2>

        <div class="products-layout">
            <aside class="sidebar">
                <form action="/products/search" method="GET">

                    <input
                        type="text"
                        name="name"
                        placeholder="商品名で検索"
                        value="{{ request('name') }}">

                    <button type="submit">検索</button>

                    <p class="sort-label">価格順で表示</p>

                    <select name="sort" onchange="this.form.submit()">
                        <option value="">価格で並べ替え</option>

                        <option value="high"
                            {{ request('sort') == 'high' ? 'selected' : '' }}>
                            高い順に表示
                        </option>

                        <option value="low"
                            {{ request('sort') == 'low' ? 'selected' : '' }}>
                            低い順に表示
                        </option>
                    </select>

                    @if(request('sort'))
                    <div class="sort-tag">
                        {{ request('sort') == 'high' ? '高い順に表示' : '低い順に表示' }}
                        <a href="/products">×</a>
                    </div>
                    @endif

                </form>
            </aside>

            <div class="content-area">

                <div class="add-button">
                    <a href="/products/register">+ 商品を追加</a>
                </div>

                <div class="product-grid">
                    @foreach($products as $product)
                    <a href="/products/detail/{{ $product->id }}" class="product-card">

                        <div class="product-image">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}">
                        </div>

                        <div class="product-info">
                            <p class="product-name">{{ $product->name }}</p>
                            <p class="product-price">
                                ¥{{ number_format($product->price) }}
                            </p>
                        </div>

                    </a>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $products->appends(request()->query())->links() }}
                </div>

            </div>

        </div>
    </main>
</body>

</html>