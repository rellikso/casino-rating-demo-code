<?php

namespace App\Http\Controllers;

use OpenApi\Attributes\Contact;
use OpenApi\Attributes\Info;
use OpenApi\Attributes\License;

#[Info(
    version: '1.0.0',
    title: 'Casino rating API Documentation',
    description: 'Casino rating API',
    contact: new Contact(
        email: 'maxopenstudio@gmail.com'
    ),
    license: new License(
        name: 'MIT',
        url: 'https://opensource.org/licenses/MIT'
    )
)]
abstract class Controller
{
    //
}
