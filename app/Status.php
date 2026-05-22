<?php

namespace App;

enum Status: string
{
    case pending = 'pending';
    case completed  = 'completed';
}
