<?php
$catalog = new Catalog($pdo);
if ($page === 'home' || $page === 'setup') {
    render('home', ['categories'=>$catalog->categories(), 'products'=>$catalog->arrivals()]);
}
if ($page === 'product') {
    $item = $catalog->find(positiveId(query('id')));
    if (!$item) {
        http_response_code(404);
    }
    render('product',compact('item'));
}

$selectedCategory = positiveId(query('category'));
$term = query('q');
if (strlen($term)>360) {
    throw new DomainException('Please shorten your search.');
}
$sort = query('sort');
$products = $catalog->products($selectedCategory,$term,$sort);
if ($page === 'catalog-search') {
    // Reuse the escaped PHP template for both AJAX and normal navigation.
    ob_start();
    try {
        require __DIR__.'/../view/cards.php';
        $html = ob_get_contents();
    } finally {
        ob_end_clean();
    }
    jsonResponse(['count'=>count($products),'html'=>$html]);
}
$categories = $catalog->categories();
render('catalog',compact('products','categories','selectedCategory','term','sort'));
