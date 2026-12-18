<?php
function icon(string $name): string
{
    $paths = [
        'arrow'=>'M4 12h16m-6-6 6 6-6 6',
        'admin'=>'M12 2 3 6v6c0 5 5 8 9 10 4-2 9-5 9-10V6z M8 12l3 3 5-6',
        'manager'=>'M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5M12 12v10M7.5 4.5l9 5',
        'seller'=>'M3 10v11h18V10M2 10l2-7h16l2 7Q20 14 17 10Q14 14 12 10Q9 14 7 10Q4 14 2 10ZM10 21v-6h4v6',
        'customer'=>'M3 7h18l-1 14H4z M8 10V6a4 4 0 0 1 8 0v4',
        'search'=>'M17 17l5 5 M18 10a8 8 0 1 1-16 0 8 8 0 1 1 16 0',
        'plus'=>'M4 12h16M12 4v16',
        'ruler'=>'M2 16L16 2l6 6L8 22z M6 12l3 3m1-7 3 3m1-7 3 3',
        'scissors'=>'M9 7a3 3 0 1 1-6 0 3 3 0 1 1 6 0M9 17a3 3 0 1 1-6 0 3 3 0 1 1 6 0M8 9l13 11M8 15 21 4',
        'delivery'=>'M2 6h12v11H8m-4 0H2V6m12 4h4l4 4v3h-2m-4 0h-2M8 17a2 2 0 1 1-4 0 2 2 0 1 1 4 0M20 17a2 2 0 1 1-4 0 2 2 0 1 1 4 0',
        'down'=>'M12 4v16m-6-6 6 6 6-6'
    ];
    return '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="'.$paths[$name].'"/></svg>';
}
