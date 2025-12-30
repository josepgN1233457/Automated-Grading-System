<?php

namespace App\Services;

class RubricFactory
{
    public static function get($subjectId): array
    {
        return [
            [
                'key'   => 'introduction',
                'title' => 'Introduction',
                'max'   => 10,
            ],
            [
                'key'   => 'methodology',
                'title' => 'Methodology',
                'max'   => 20,
            ],
            [
                'key'   => 'analysis',
                'title' => 'Analysis',
                'max'   => 30,
            ],
            [
                'key'   => 'conclusion',
                'title' => 'Conclusion',
                'max'   => 10,
            ],
        ];
    }
}


