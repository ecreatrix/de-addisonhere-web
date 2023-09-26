<?php

namespace App\Helpers;

class Misc
{
    public static $provinces = [
        'AB' => 'Alberta',
        'BC' => 'British Columbia',
        'MB' => 'Manitoba',
        'NB' => 'New Brunswick',
        'NL' => 'Newfoundland and Labrador',
        'NS' => 'Nova Scotia',
        'NT' => 'Northwest Territories',
        'NU' => 'Nunavut',
        'ON' => 'Ontario',
        'PE' => 'Prince Edward Island',
        'QC' => 'Quebec',
        'SK' => 'Saskatchewan',
        'YT' => 'Yukon',
    ];

    public static function formatPhone( $phone, $pretty = true )
    {
        $phone = intval( preg_replace( '/[^0-9]/', '', $phone ) );

        if ( $pretty ) {
            $phone = preg_replace( '/^(\(?\d{3}\)?)?[- .]?(\d{3})[- .]?(\d{4})$/', '(\\1) \\2-\\3', $phone );
        }

        return $phone;
    }

    public static function provinceKey( $value )
    {
        return array_search( $value, self::provinces() );
    }

    public static function provinceValue( $key )
    {
        $provinces = self::$provinces;
        return array_key_exists( $key, $provinces ) ? $provinces[$key] : $key;
    }

    public static function provinces()
    {
        return self::$provinces;
    }
}
