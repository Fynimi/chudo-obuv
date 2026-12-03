@extends('layout')

@section('title', 'Каталог')

@section('content')
    <h1>Каталог обуви</h1>

    @auth
        <form method="get" action="{{ route('catalog.index') }}" class="filters">
            <label>Поиск
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Название или производство">
            </label>

            <label>Категория
                <select name="category" id="category-select">
                    <option value="">Все категории</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Подкатегория
                <select name="subcategory" id="subcategory-select">
                    <option value="">Все подкатегории</option>
                    @foreach ($categories as $category)
                        @foreach ($category->subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}" data-category="{{ $category->id }}"
                                @selected((string) request('subcategory') === (string) $subcategory->id)>
                                {{ $category->name }} — {{ $subcategory->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </label>

            <label>Размер
                <select name="size">
                    <option value="">Любой размер</option>
                    @foreach ($sizes as $size)
                        <option value="{{ $size->id }}" @selected((string) request('size') === (string) $size->id)>
                            {{ $size->label() }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Сортировка
                <select name="sort">
                    <option value="name_asc" @selected(request('sort') === 'name_asc' || ! request('sort'))>Название (А–Я)</option>
                    <option value="name_desc" @selected(request('sort') === 'name_desc')>Название (Я–А)</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Цена (по возрастанию)</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена (по убыванию)</option>
                </select>
            </label>

            <div class="filter-actions">
                <button type="submit" class="btn-primary">Применить</button>
                <a href="{{ route('catalog.index') }}" class="btn-secondary">Сбросить</a>
            </div>
        </form>
    @else
        <p class="hint">Войдите в систему, чтобы пользоваться фильтрами, сортировкой и поиском.</p>
    @endauth

    <div class="product-grid">
        @forelse ($products as $product)
            <article class="product-card {{ $product->isLowStock() ? 'low-stock' : '' }}">
                <a href="{{ route('catalog.show', $product) }}" class="product-image">
                    <img src="{{ asset('images/products/'.$product->image) }}" alt="{{ $product->name }}">
                </a>

                <h2 class="product-title">
                    <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
                </h2>

                <p class="muted">{{ $product->category->name }} / {{ $product->subcategory->name }}</p>
                <p class="muted">Производство: {{ $product->manufacturer }}</p>
                <p class="muted">Размерный ряд: {{ $product->sizeRange() ?? '—' }}</p>
                <p class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>

                <p class="sizes">
                    @forelse ($product->availableStockItems() as $stock)
                        <span class="size-badge">{{ $stock->size->label() }} — {{ $stock->quantity }} шт.</span>
                    @empty
                        <span class="muted">Нет в наличии</span>
                    @endforelse
                </p>

                @if ($product->isLowStock())
                    <p class="low-note">Осталось мало — успейте заказать</p>
                @endif

                <a href="{{ route('catalog.show', $product) }}" class="btn-primary">Выбрать размер</a>
            </article>
        @empty
            <p>По вашему запросу товары не найдены.</p>
        @endforelse
    </div>

    <div class="pager">
        @if ($products->previousPageUrl())
            <a href="{{ $products->previousPageUrl() }}">← Назад</a>
        @endif
        <span>Страница {{ $products->currentPage() }} из {{ $products->lastPage() }}</span>
        @if ($products->nextPageUrl())
            <a href="{{ $products->nextPageUrl() }}">Вперёд →</a>
        @endif
    </div>
@endsection
