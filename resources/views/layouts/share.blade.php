{!!
 ShareButtons::page(url()->current(), $title, [
        'title' => 'Поделиться',
        'rel' => 'nofollow noopener noreferrer',
    ])
    ->telegram(['title' => 'Поделиться в telegram'])
    ->whatsapp(['title' => 'Поделиться в whatsapp'])
    ->facebook(['title' => 'Поделиться в facebook'])
    ->twitter(['title' => 'Поделиться в twitter'])
    ->viber(['title' => 'Поделиться в viber'])
    ->render()
 !!}
