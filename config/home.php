<?php
// Home page extras. Edit freely.
$l = fn ($hy, $ru, $en) => ['hy' => $hy, 'ru' => $ru, 'en' => $en];
return [
  // The three numbers under the hero button were copied from the old site. Keep only what is true, or set 'stats' => [] to hide the block.
  'stats' => [
    'hy' => [['500+', 'Մաքրված տարածքներ'], ['98%', 'Գոհ հաճախորդներ'], ['100%', 'Էկո միջոցներ']],
    'ru' => [['500+', 'Убранных помещений'], ['98%', 'Довольных клиентов'], ['100%', 'Эко-средства']],
    'en' => [['500+', 'Spaces cleaned'], ['98%', 'Happy customers'], ['100%', 'Eco products']],
  ],
  'call' => $l('Զանգահարել', 'Позвонить', 'Call us'),
  'cta_title' => $l('Պատվիրեք մաքրություն այսօր', 'Закажите уборку сегодня', 'Book your cleaning today'),
];
