# MinimalRead — WordPress тема для блога

Минималистичная WordPress-тема для блогов длинного формата в духе Medium и Substack. Чистая типографика, тёмная и светлая темы, время чтения, поддержка Block Editor и ACF.

![MinimalRead — главная (светлая тема)](docs/screenshot-home-light.png)
![MinimalRead — главная (тёмная тема)](docs/screenshot-home-dark.png)
![MinimalRead — страница поста](docs/screenshot-single.png)
![MinimalRead — настройки в Customizer](docs/screenshot-customizer.png)

> Скриншоты появятся после первого запуска темы на локальном WordPress — см. раздел [Скриншоты](#скриншоты).

## Возможности

- 🌗 **Тёмная и светлая тема** через CSS-переменные и `data-theme` на `<html>`. Выбор сохраняется в `localStorage`, по-умолчанию читается `prefers-color-scheme`.
- 📖 **Время чтения** рассчитывается автоматически (200 слов / мин) и кешируется в `post_meta` при сохранении поста.
- 🎨 **Кастомизация в Customizer**: цвет акцента, шрифт заголовков (Merriweather / Playfair Display / Lora), показ/скрытие переключателя темы, текст футера.
- 🅰️ **Типографика**: Google Fonts — Merriweather для заголовков, Inter для текста.
- 🧱 **Block Editor**: поддерживает `wp-block-styles`, `align-wide`, `responsive-embeds`, имеет `editor-style.css`.
- 🧩 **ACF (опционально)**: поля «подзаголовок» и «скрыть обложку» для постов. Если ACF не установлен — тема использует обычные `post_meta` ключи и работает без него.
- 🖼 **Featured image** во всех типовых местах: карточки, single, related, OG-теги.
- 🔍 **Поиск** с собственной формой и шаблоном результатов.
- 📱 **Адаптивная вёрстка**, мобильное меню, доступность (skip-link, ARIA, focus-visible).
- 🔔 **Декоративная подписка** на рассылку под каждым постом (без бэкенда).
- 📊 **Reading progress bar** в верхней части страницы поста.
- 🗂 **Меню**: основное (в шапке) и в футере, поддержка вложенных уровней.
- 🧰 **Виджет-зоны**: сайдбар и футер.
- 🌐 **Готова к переводу** (`text-domain: minimal-read`, папка `languages/`).

## Технический стек

- WordPress 6.x+
- PHP 8.0+
- HTML, чистый CSS, минимум ванильного JS (без сборщиков)
- Google Fonts (Merriweather, Inter, опционально Playfair Display, Lora)
- ACF (опционально)

## Установка

### Способ 1. Через админку WordPress

1. Скачайте `minimal-read.zip` из этого репозитория.
2. В админке WP откройте **Внешний вид → Темы → Добавить новую → Загрузить тему**.
3. Выберите `minimal-read.zip`, нажмите **Установить → Активировать**.

### Способ 2. Вручную

1. Распакуйте архив в `wp-content/themes/minimal-read/`.
2. Активируйте тему в **Внешний вид → Темы**.

### После установки

1. Создайте два меню в **Внешний вид → Меню** и назначьте их в позиции `Основное меню` и `Меню в футере`.
2. Откройте **Внешний вид → Настроить → MinimalRead настройки**, чтобы выбрать цвет акцента, шрифт и текст футера.
3. Для лучшего вида создайте несколько постов с обложкой (Featured image).

## Структура темы

```
minimal-read/
├── style.css              — заголовок темы
├── functions.php          — регистрация всего, что нужно WP
├── index.php              — главная / лента постов
├── single.php             — страница поста
├── archive.php            — рубрики, теги, авторы, даты
├── search.php             — результаты поиска
├── page.php               — статические страницы
├── 404.php                — страница не найдено
├── header.php             — шапка
├── footer.php             — футер
├── sidebar.php            — сайдбар
├── searchform.php         — форма поиска
├── comments.php           — комментарии
├── template-parts/
│   └── card.php           — карточка поста в ленте
├── inc/
│   ├── enqueue.php        — подключение стилей и скриптов
│   ├── customizer.php     — настройки в Customizer
│   └── theme-options.php  — ACF / fallback meta
├── assets/
│   ├── css/main.css       — основной CSS
│   ├── css/editor-style.css — стили внутри редактора Gutenberg
│   └── js/app.js          — переключатель темы, мобильное меню, lazy load
└── screenshot.png         — обложка темы в админке (1200×900)
```

## Кастомизация

### Цвета

Главные цвета определены через CSS-переменные в `:root` и `[data-theme="dark"]` в `assets/css/main.css`. Цвет акцента (`--accent`) задаётся в Customizer и инжектится через `wp_add_inline_style`.

### Шрифты

Тема грузит четыре Google-шрифта в `inc/enqueue.php`. Для перехода на самохостинг — замените эту регистрацию на локальные `@font-face` декларации.

### Время чтения

Рассчитывается в `minimal_read_calculate_reading_time()` на `save_post` и сохраняется в `_minimal_read_reading_time`. Для пересчёта существующих постов — просто откройте пост и нажмите «Обновить» (или используйте WP-CLI: `wp post update <id> --post_status=publish`).

### Дополнительные шаблоны

Тема поддерживает иерархию шаблонов WP, так что можно добавить, например, `category-news.php` для конкретной рубрики или `single-post.php` для тонкой настройки страницы поста.

## Скриншоты

Чтобы пополнить README реальными скриншотами:

1. Запустите тему на локальном WordPress (см. ниже).
2. Сделайте скриншоты в обоих режимах и положите их в `docs/`:
   - `docs/screenshot-home-light.png`
   - `docs/screenshot-home-dark.png`
   - `docs/screenshot-single.png`
   - `docs/screenshot-customizer.png`

## Локальная проверка

### Через Local by Flywheel (проще)

1. Скачайте [Local](https://localwp.com/).
2. Создайте новый сайт (`Create a new site`), задайте имя `minimal-read-test`.
3. Откройте папку сайта (`Go to site folder`) и положите `minimal-read/` в `app/public/wp-content/themes/`.
4. В админке (`WP Admin`) активируйте тему.

### Через встроенный PHP-сервер (быстрее)

```bash
# (1) поднимите MySQL — например через XAMPP или Docker
# (2) скачайте WP
curl -O https://wordpress.org/latest.zip
unzip latest.zip
# (3) скопируйте тему в wp-content/themes
cp -r minimal-read wordpress/wp-content/themes/
# (4) запустите PHP-сервер
cd wordpress
php -S localhost:8080
# дальше пройдите визард установки на http://localhost:8080
```

## Лицензия

GPL v2 или новее.
