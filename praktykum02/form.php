<?php
$errors = [];
$isSuccess = false;

$name = '';
$price = '';
$sku = '';
$stock = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $stock = trim($_POST['stock'] ?? '');

    //Назва товару обовʼязкова
    if ($name === '') {
        $errors['name'] = 'Назва товару є обов\'язковою.';
    }

    // Ціна число більше 0
    if ($price === '' || !is_numeric($price) || (float)$price <= 0) {
        $errors['price'] = 'Ціна має бути числом більшим за 0.';
    }

    //SKU: формат «ABC-123»
    if ($sku === '' || !preg_match('/^[A-Za-z]+-\d+$/', $sku)) {
        $errors['sku'] = 'SKU має відповідати формату «ABC-123» (літери-дефіс-цифри).';
    }

    // Залишок на складі ціле невід'ємне число
    if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false || (int)$stock < 0) {
        $errors['stock'] = 'Кількість на складі має бути цілим невід\'ємним числом.';
    }

    if (empty($errors)) {
        $isSuccess = true;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Інтернет-магазин — Додавання товару</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 30px auto; padding: 0 15px; line-height: 1.5; }
        .block { border: 1px solid #ccc; padding: 16px; border-radius: 6px; margin-bottom: 20px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: #b00020; font-size: 0.9em; margin-top: 4px; }
        .success { background: #e8f5e9; border: 1px solid #66bb6a; padding: 14px; border-radius: 6px; margin-bottom: 20px; }
        button { padding: 10px 16px; cursor: pointer; }
    </style>
</head>
<body>

<div class="block">
    <div class="field" style="margin-bottom: 0;">
        <label for="categoryFilter">Фільтр каталогу за категорією:</label>
        <select id="categoryFilter">
            <option value="all">Усі категорії</option>
            <option value="electronics">Електроніка</option>
            <option value="clothing">Одяг</option>
            <option value="books">Книги</option>
            <option value="home">Дім і сад</option>
        </select>
    </div>
</div>

<?php if ($isSuccess): ?>
    <div class="success">
        <strong>Товар успішно додано:</strong>
        <ul>
            <li>Назва: <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></li>
            <li>Ціна: <?= htmlspecialchars((string)(float)$price, ENT_QUOTES, 'UTF-8') ?> грн</li>
            <li>SKU: <?= htmlspecialchars($sku, ENT_QUOTES, 'UTF-8') ?></li>
            <li>Кількість на складі: <?= htmlspecialchars((string)(int)$stock, ENT_QUOTES, 'UTF-8') ?> шт.</li>
        </ul>
    </div>
    <?php
    // Очищення полів після успішного додавання товару
    $name = $price = $sku = $stock = '';
    ?>
<?php endif; ?>

<div class="block">
    <h2>Додавання товару до каталогу</h2>
    <form id="productForm" method="post" action="form.php">
        <div class="field">
            <label for="name">Назва товару (name):</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <div class="error" id="js-error-name"><?= isset($errors['name']) ? htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') : '' ?></div>
        </div>

        <div class="field">
            <label for="price">Ціна (price):</label>
            <input
                type="number"
                id="price"
                name="price"
                step="0.01"
                min="0.01"
                value="<?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <div class="error" id="js-error-price"><?= isset($errors['price']) ? htmlspecialchars($errors['price'], ENT_QUOTES, 'UTF-8') : '' ?></div>
        </div>

        <div class="field">
            <label for="sku">Артикул (sku, формат ABC-123):</label>
            <input
                type="text"
                id="sku"
                name="sku"
                pattern="[A-Za-z]+-[0-9]+"
                title="Формат: літери-дефіс-цифри (наприклад, ABC-123)"
                value="<?= htmlspecialchars($sku, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <div class="error" id="js-error-sku"><?= isset($errors['sku']) ? htmlspecialchars($errors['sku'], ENT_QUOTES, 'UTF-8') : '' ?></div>
        </div>

        <div class="field">
            <label for="stock">Кількість на складі (stock):</label>
            <input
                type="number"
                id="stock"
                name="stock"
                step="1"
                min="0"
                value="<?= htmlspecialchars($stock, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <div class="error" id="js-error-stock"><?= isset($errors['stock']) ? htmlspecialchars($errors['stock'], ENT_QUOTES, 'UTF-8') : '' ?></div>
        </div>

        <button type="submit">Додати товар</button>
    </form>
</div>

<script>
    const categoryFilter = document.getElementById('categoryFilter');
    const FILTER_STORAGE_KEY = 'catalog_filter_category';

    const savedCategory = localStorage.getItem(FILTER_STORAGE_KEY);
    if (savedCategory !== null) {
        categoryFilter.value = savedCategory;
    }

    categoryFilter.addEventListener('change', function () {
        localStorage.setItem(FILTER_STORAGE_KEY, categoryFilter.value);
    });

    const productForm = document.getElementById('productForm');

    productForm.addEventListener('submit', function (event) {
        let hasError = false;

        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const skuInput = document.getElementById('sku');
        const stockInput = document.getElementById('stock');

        const errName = document.getElementById('js-error-name');
        const errPrice = document.getElementById('js-error-price');
        const errSku = document.getElementById('js-error-sku');
        const errStock = document.getElementById('js-error-stock');

        errName.textContent = '';
        errPrice.textContent = '';
        errSku.textContent = '';
        errStock.textContent = '';

        if (nameInput.value.trim() === '') {
            errName.textContent = 'Назва товару не може складатися лише з пробілів.';
            hasError = true;
        }

        const priceVal = Number(priceInput.value);
        if (priceInput.value.trim() === '' || Number.isNaN(priceVal) || priceVal <= 0) {
            errPrice.textContent = 'Ціна має бути числом більшим за 0.';
            hasError = true;
        }

        if (!/^[A-Za-z]+-\d+$/.test(skuInput.value.trim())) {
            errSku.textContent = 'SKU має відповідати формату «ABC-123» (літери-дефіс-цифри).';
            hasError = true;
        }

        const stockVal = Number(stockInput.value);
        if (stockInput.value.trim() === '' || !Number.isInteger(stockVal) || stockVal < 0) {
            errStock.textContent = 'Кількість на складі має бути цілим невід\'ємним числом.';
            hasError = true;
        }

        if (hasError) {
            event.preventDefault();
        }
    });
</script>
</body>
</html>