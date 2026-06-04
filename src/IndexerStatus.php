<?php

namespace Flyokai\Indexer;

enum IndexerStatus: string
{
    case Working = 'working';
    case Valid = 'valid';
    case Invalid = 'invalid';
    case Suspended = 'suspended';
}
