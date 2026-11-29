<?php
// Two more service pages (no calculator: the price is agreed after a call or photo). Drafts, please review the texts.
$l = fn ($hy, $ru, $en) => ['hy' => $hy, 'ru' => $ru, 'en' => $en];
return ['services' => [
  'windows' => [
    'quote' => true,
    'name' => $l('Վիտրաժների և պատուհանների մաքրում', 'Мытьё витражей и окон', 'Window and stained-glass cleaning'),
    'lead' => $l('Պատուհանների, վիտրաժների և ապակեպատ մակերեսների մաքրում՝ առանց հետքերի։', 'Мытьё окон, витражей и стеклянных поверхностей без разводов.', 'Cleaning of windows, stained glass and glass surfaces, streak-free.'),
    'from' => $l('Գինը՝ պայմանավորվածությամբ', 'Цена по договорённости', 'Price by agreement'),
    'price' => $l('Գինը՝ պայմանավորվածությամբ, կախված քանակից, բարձրությունից և աղտոտվածությունից։ Ուղարկեք նկար՝ գինը ճշգրտելու համար։', 'Цена по договорённости: зависит от количества, высоты и загрязнения. Пришлите фото, чтобы уточнить цену.', 'Price by agreement: it depends on the number of windows, height and dirt. Send a photo for an exact quote.'),
    'in' => $l(['Ապակի, շրջանակներ և պատուհանագոգեր', 'Վիտրաժներ և մեծ ապակեպատ մակերեսներ', 'Ապակու երկու կողմը՝ հասանելիության դեպքում'], ['Стекло, рамы и подоконники', 'Витражи и большие стеклянные поверхности', 'Стекло с двух сторон, если есть доступ'], ['Glass, frames and sills', 'Stained glass and large glass surfaces', 'Both sides of the glass where accessible']),
    'out' => $l([], [], []),
  ],
  'floors' => [
    'quote' => true,
    'name' => $l('Հատակի լվացում', 'Мытьё полов', 'Floor washing'),
    'lead' => $l('Հատակի մանրակրկիտ լվացում տներում և այլ տարածքներում։', 'Тщательное мытьё полов в домах и других помещениях.', 'Thorough floor washing in homes and other premises.'),
    'from' => $l('Գինը՝ պայմանավորվածությամբ', 'Цена по договорённости', 'Price by agreement'),
    'price' => $l('Գինը՝ պայմանավորվածությամբ, կախված մակերեսից և հատակի տեսակից։ Ուղարկեք նկար կամ գրեք մակերեսը։', 'Цена по договорённости: зависит от площади и типа пола. Пришлите фото или напишите площадь.', 'Price by agreement: it depends on the area and the floor type. Send a photo or tell us the area.'),
    'in' => $l(['Հատակի լվացում բոլոր սենյակներում', 'Պլինթուսների մաքրում', 'Միջոցներ՝ ըստ հատակի տեսակի'], ['Мытьё полов во всех комнатах', 'Чистка плинтусов', 'Средства по типу покрытия'], ['Floor washing in all rooms', 'Baseboard cleaning', 'Products chosen for the floor type']),
    'out' => $l([], [], []),
  ],
]];
