<?php

namespace App\Exceptions;

use Exception;

class PostNotFoundException extends Exception
{
    public function __construct(int $id)
    {
        parent::__construct("Post with ID {$id} not found.", 404);
    }
}
