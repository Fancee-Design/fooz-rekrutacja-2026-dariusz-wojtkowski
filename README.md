# Fooz Rekrutacja 2026

## Zadania ukończone

### Task #1 - Custom CSS
CSS w child theme: `fooz-twentytwentyfive-child/assets/css/custom.css`
Enqueue w `functions.php` z dependency chain.

### Task #2 - JavaScript  
JS w `fooz-test-plugin/assets/js/scripts.js`
Footer enqueue z AJAX nonce i localize.

### Task #3 - Books CPT + Genre Taxonomy
Plugin: `fooz-test-plugin`
- CPT `books` → `/library/`  
- Taxonomy `book-genre` → `/book-genre/nazwa/`
- Translatable labels, Gutenberg ready (`show_in_rest`)

### Task #4 - Custom Templates
Plugin templates:
- `single-books.php` - title, thumbnail, meta, AJAX related books
- `taxonomy-book-genre.php` - 5 książek/stronę + pagination

### Task #5 - FAQ Accordion Block
Gutenberg blocks:
- `fooz/faq-accordion` - parent z heading
- `fooz/faq-item` - child z auto-numeracją
- InnerBlocks, editor/frontend CSS, SVG icons
- Accordion JS z smooth transitions

## Struktura projektu
fooz-rekrutacja-2026-dariusz-wojtkowski/
├── README.md
├── fooz-twentytwentyfive-child/     # Child theme
│   ├── style.css                    # Theme header
│   ├── functions.php                # Enqueue CSS/JS
│   ├── header.php
│   ├── footer.php
│   └── assets/
│       └── css/
│           └── custom.css           # Task #1
└── fooz-test-plugin/                # Plugin
    ├── fooz-test-plugin.php         # Main plugin
    ├── includes/
    │   ├── class-fooz-cpt.php       # Task #3 CPT
    │   ├── class-fooz-ajax.php      # Task #4 AJAX
    │   └── class-fooz-blocks.php    # Task #5 Blocks
    ├── blocks/
    │   └── faq-accordion/
    │       ├── block.json
    │       ├── index.js             # Task #5
    │       ├── style.css
    │       ├── editor.css
    │       └── item/               
    │           └── block.json
    ├── assets/
    │   └── js/
    │       └── scripts.js           # Task #2 + #4
    └── templates/
        ├── single-books.php         # Task #4.1
        └── taxonomy-book-genre.php  # Task #4.2

## Instalacja
1. Child theme → `/wp-content/themes/`
2. Plugin → `/wp-content/plugins/`  
3. Aktywuj oba
4. Dodaj Books + Genres w WP Admin
5. Użyj bloku "FAQ Accordion"

## Wymagania
- WordPress 6.4+
- PHP 8.0+
- TwentyTwentyFive theme