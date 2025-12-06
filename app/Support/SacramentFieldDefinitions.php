<?php

namespace App\Support;

/**
 * Defines form fields for each sacrament type.
 * This determines what additional fields are shown in the booking form
 * based on the selected sacrament.
 */
class SacramentFieldDefinitions
{
    /**
     * Get all field definitions for sacraments
     */
    public static function getDefinitions(): array
    {
        return [
            'binyag' => [
                'section_title' => 'Baptism Information',
                'section_color' => 'amber',
                'fields' => [
                    'child_name' => [
                        'type' => 'text',
                        'label' => "Child's Full Name",
                        'placeholder' => "Enter child's full name",
                        'required' => true,
                        'validation' => 'required|string',
                        'grid_cols' => 'md:col-span-1',
                    ],
                    'birth_date' => [
                        'type' => 'date',
                        'label' => 'Birth Date',
                        'placeholder' => '',
                        'required' => true,
                        'validation' => 'required|date|before:today',
                        'grid_cols' => 'md:col-span-1',
                        'attributes' => [
                            'max' => date('Y-m-d'),
                        ],
                    ],
                    'godparents' => [
                        'type' => 'textarea',
                        'label' => 'Godparents Information',
                        'placeholder' => 'List the godparents and their information',
                        'required' => true,
                        'validation' => 'required|string',
                        'rows' => 4,
                        'grid_cols' => 'col-span-full',
                    ],
                ],
            ],
            'wedding' => [
                'section_title' => 'Wedding Information',
                'section_color' => 'amber',
                'fields' => [
                    'bride_name' => [
                        'type' => 'text',
                        'label' => "Bride's Full Name",
                        'placeholder' => "Enter bride's full name",
                        'required' => true,
                        'validation' => 'required|string',
                        'grid_cols' => 'md:col-span-1',
                    ],
                    'bride_taga_langkaan' => [
                        'type' => 'checkbox',
                        'label' => 'Bride is taga Langkaan',
                        'required' => false,
                        'validation' => 'boolean',
                        'grid_cols' => 'md:col-span-1',
                    ],
                    'groom_name' => [
                        'type' => 'text',
                        'label' => "Groom's Full Name",
                        'placeholder' => "Enter groom's full name",
                        'required' => true,
                        'validation' => 'required|string',
                        'grid_cols' => 'md:col-span-1',
                    ],
                    'groom_taga_langkaan' => [
                        'type' => 'checkbox',
                        'label' => 'Groom is taga Langkaan',
                        'required' => false,
                        'validation' => 'boolean',
                        'grid_cols' => 'md:col-span-1',
                    ],
                    'sponsors' => [
                        'type' => 'textarea',
                        'label' => 'Wedding Sponsors',
                        'placeholder' => 'List the wedding sponsors',
                        'required' => true,
                        'validation' => 'required|string',
                        'rows' => 4,
                        'grid_cols' => 'col-span-full',
                    ],
                ],
            ],
        ];
    }

    /**
     * Get field definitions for a specific sacrament
     */
    public static function getFieldsForSacrament(string $sacramentType): ?array
    {
        $definitions = self::getDefinitions();

        return $definitions[$sacramentType] ?? null;
    }

    /**
     * Check if a sacrament has custom fields
     */
    public static function hasSacramentFields(string $sacramentType): bool
    {
        return isset(self::getDefinitions()[$sacramentType]);
    }
}
