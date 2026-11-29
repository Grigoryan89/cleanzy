<?php
// Home page texts, social links and options. Edit freely.
$l = fn ($hy, $ru, $en) => ['hy' => $hy, 'ru' => $ru, 'en' => $en];
return [
  'social' => [
    'Facebook' => 'https://www.facebook.com/profile.php?id=61572488293280',
    'Instagram' => 'https://www.instagram.com/cleanzy_cleaning',
    'TikTok' => 'https://www.tiktok.com/@cleanzy.cleaning?lang=ru',
  ],
  // true: the visitor's country is looked up through ipwho.is (the IP is sent there, never stored by us). false: country stays unknown.
  'geo_lookup' => env('GEO_LOOKUP', true),
  // The numbers were copied from the old site. Keep only what is true, or set 'stats' => [] to hide them.
  'stats' => [
    'hy' => [['500+', 'Մաքրված տարածքներ'], ['98%', 'Գոհ հաճախորդներ'], ['100%', 'Էկո միջոցներ']],
    'ru' => [['500+', 'Убранных помещений'], ['98%', 'Довольных клиентов'], ['100%', 'Эко-средства']],
    'en' => [['500+', 'Spaces cleaned'], ['98%', 'Happy customers'], ['100%', 'Eco products']],
  ],
  'kicker' => $l('Պրոֆեսիոնալ մաքրում Երևանում', 'Профессиональная уборка в Ереване', 'Professional cleaning in Yerevan'),
  'call' => $l('Զանգահարել', 'Позвонить', 'Call us'),
  'discover' => $l('Բացահայտեք ավելին', 'Узнайте больше', 'Discover more'),
  'cta_title' => $l('Պատվիրեք մաքրություն այսօր', 'Закажите уборку сегодня', 'Book your cleaning today'),
  'cta_text' => $l('Հաշվեք մոտավոր գինը և ընտրեք ձեզ հարմար օրը։', 'Рассчитайте примерную цену и выберите удобный день.', 'Calculate an approximate price and pick a convenient day.'),
  'work_title' => $l('Մեր աշխատանքները', 'Наши работы', 'Our work'),
  'team_title' => $l('Մեր թիմը', 'Наша команда', 'Our team'),
  'reviews_title' => $l('Հաճախորդների կարծիքները', 'Отзывы клиентов', 'Customer reviews'),
  'quote_btn' => $l('Ստանալ գին', 'Узнать цену', 'Get a quote'),
  'process_title' => $l('Ինչպես ենք աշխատում', 'Как мы работаем', 'How we work'),
];
